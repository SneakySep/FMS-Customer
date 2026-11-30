"""Customer authentication.

This mirrors the employee login in the Freight (CRM) backend, but authenticates
the *customer portal* accounts provisioned by the Super Admin:

    Supabase Auth user (user_metadata.role = "customer")
        + a row in `customer_profiles`

Both projects point at the same Supabase project, so the same Auth instance and
tables are used here. The flow is identical to Freight's:

    POST /login       -> verify email/password, email a 6-digit OTP
    POST /verify-otp  -> check the OTP, issue a signed JWT
    POST /resend-otp  -> regenerate + re-send the OTP (with a short cooldown)

Failed attempts are tracked in `login_restrictions` (5 attempts -> 15 minute
lockout), again shared with Freight.
"""

import random
from datetime import datetime, timedelta, timezone

import jwt
from fastapi import APIRouter, HTTPException, Request, status

from app.config.config import settings
from app.database.supabase import (
    get_auth_client_secondary,
    redis_client,
    supabase_secondary,
)
from app.middleware.email import send_otp_email
from app.schema.auth import (
    CustomerAuthResponse,
    CustomerLoginRequest,
    ResendOTPRequest,
    VerifyOTPRequest,
)

auth_router = APIRouter(
    prefix="/api/v1/auth",
    tags=["Authentication"],
)

MAX_FAILED_ATTEMPTS = 5
LOCKOUT_MINUTES = 15
ALGORITHM = "HS256"
TOKEN_HOURS = 8
OTP_TTL_SECONDS = 120
OTP_RESEND_COOLDOWN_SECONDS = 30
CUSTOMER_ROLE = "customer"


# ---------------------------------------------------------------------------
# Small helpers
# ---------------------------------------------------------------------------

def _client_ip(request: Request) -> str:
    return request.client.host if request.client else "unknown"


def _normalize_email(email: str) -> str:
    return (email or "").strip().lower()


def _as_text(value) -> str:
    if isinstance(value, bytes):
        return value.decode("utf-8")
    return str(value or "")


def _get_customer_profile(email: str):
    """Return the `customer_profiles` row for an email, or None."""
    res = (
        supabase_secondary.table("customer_profiles")
        .select("*")
        .ilike("email", email)
        .maybe_single()
        .execute()
    )
    return res.data if res and getattr(res, "data", None) else None


def _reset_login_restrictions(email: str) -> None:
    try:
        supabase_secondary.table("login_restrictions").upsert(
            {
                "email": email,
                "failed_attempts": 0,
                "is_locked": False,
                "lockout_until": None,
                "updated_at": datetime.now(timezone.utc).isoformat(),
            },
            on_conflict="email",
        ).execute()
    except Exception as db_err:
        print(f"Error resetting login restrictions: {str(db_err)}")


async def _handle_failed_login(email: str, error_detail: str = None) -> None:
    try:
        res = (
            supabase_secondary.table("login_restrictions")
            .select("*")
            .eq("email", email)
            .maybe_single()
            .execute()
        )

        current_attempts = 1
        if res and getattr(res, "data", None):
            current_attempts = (res.data.get("failed_attempts") or 0) + 1

        is_locked = current_attempts >= MAX_FAILED_ATTEMPTS
        lockout_until = (
            (datetime.now(timezone.utc) + timedelta(minutes=LOCKOUT_MINUTES)).isoformat()
            if is_locked else None
        )

        supabase_secondary.table("login_restrictions").upsert(
            {
                "email": email,
                "failed_attempts": current_attempts,
                "is_locked": is_locked,
                "lockout_until": lockout_until,
                "updated_at": datetime.now(timezone.utc).isoformat(),
            },
            on_conflict="email",
        ).execute()
    except Exception as db_err:
        print(f"Error updating login restrictions: {str(db_err)}")


def _is_locked_out(email: str) -> bool:
    """True while the email is inside an active lockout window.

    An expired lockout is cleared so the next failure starts from zero.
    """
    try:
        res = (
            supabase_secondary.table("login_restrictions")
            .select("*")
            .eq("email", email)
            .maybe_single()
            .execute()
        )
    except Exception as db_err:
        print(f"Error checking login restrictions: {str(db_err)}")
        return False

    if not res or not getattr(res, "data", None):
        return False

    data = res.data
    if not data.get("is_locked"):
        return False

    lockout_until_str = data.get("lockout_until")
    if not lockout_until_str:
        return False

    try:
        lockout_until = datetime.fromisoformat(lockout_until_str)
    except ValueError:
        return False

    if datetime.now(timezone.utc) >= lockout_until:
        _reset_login_restrictions(email)
        return False

    return True


def _issue_otp(email: str, channel: str = "login") -> str:
    otp_code = str(random.randint(100000, 999999))

    # Log the code before writing to Redis or sending the email, mirroring the
    # Freight backend. That way it is always visible in `docker compose logs
    # backend`, even when Redis or SMTP fails.
    print("========================================", flush=True)
    print(f"DEBUG OTP for {email} (customer/{channel}): {otp_code}", flush=True)
    print("========================================", flush=True)

    redis_client.setex(f"otp:{email}", OTP_TTL_SECONDS, otp_code)

    if not send_otp_email(email, otp_code):
        print(f"Warning: OTP email failed to send to {email}.", flush=True)

    return otp_code


# ---------------------------------------------------------------------------
# Endpoints
# ---------------------------------------------------------------------------

@auth_router.post("/login")
async def login(payload: CustomerLoginRequest, request: Request):
    client_ip = _client_ip(request)
    email = _normalize_email(payload.email)

    if not email or not payload.password:
        raise HTTPException(
            status_code=status.HTTP_422_UNPROCESSABLE_ENTITY,
            detail="Email and password are required.",
        )

    # 1. Lockout check.
    if _is_locked_out(email):
        print(f"DEBUG LOGIN: {email} is locked out ({client_ip}).")
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail=(
                "Account is temporarily locked due to multiple failed attempts. "
                f"Try again after {LOCKOUT_MINUTES} minutes."
            ),
        )

    # 2. The email must belong to a provisioned customer.
    customer = _get_customer_profile(email)
    if not customer:
        print(f"DEBUG LOGIN: No customer profile for {email}.")
        await _handle_failed_login(email, "Customer profile not found")
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Invalid email or password",
        )

    # 3. Verify the password against Supabase Auth.
    auth_client = get_auth_client_secondary()
    try:
        auth_response = auth_client.auth.sign_in_with_password(
            {"email": email, "password": payload.password}
        )
    except Exception as auth_err:
        print(f"SUPABASE AUTH ERROR for {email}: {str(auth_err)}")
        await _handle_failed_login(email, str(auth_err))
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Invalid email or password",
        )

    if not auth_response or not auth_response.user:
        await _handle_failed_login(email, "No user returned from auth")
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Invalid email or password",
        )

    # 4. Successful password check: clear any prior failures.
    _reset_login_restrictions(email)

    # 5. Send the OTP.
    _issue_otp(email, channel="login")

    return {
        "message": (
            "Login successful. Please check your email for the OTP verification "
            "code (valid for 2 minutes)."
        ),
        "requires_otp": True,
        "email": email,
    }


@auth_router.post("/verify-otp", response_model=CustomerAuthResponse)
async def verify_otp(payload: VerifyOTPRequest):
    email = _normalize_email(payload.email)
    otp = (payload.otp or "").strip()

    if not email or not otp:
        raise HTTPException(
            status_code=status.HTTP_422_UNPROCESSABLE_ENTITY,
            detail="Email and OTP are required.",
        )

    stored_otp = _as_text(redis_client.get(f"otp:{email}"))
    if not stored_otp or stored_otp != otp:
        raise HTTPException(
            status_code=status.HTTP_400_BAD_REQUEST,
            detail="Invalid or expired OTP code.",
        )

    redis_client.delete(f"otp:{email}")

    customer = _get_customer_profile(email)
    if not customer:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail=f"Customer profile with email '{email}' was not found.",
        )

    # The portal's middleware verifies this locally with SUPABASE_JWT_SECRET and
    # reads `sub` (email), `id` and `role`.
    token_data = {
        "sub": email,
        "id": customer.get("auth_user_id"),
        "role": CUSTOMER_ROLE,
        "customer_id": customer.get("customer_id"),
        "exp": datetime.now(timezone.utc) + timedelta(hours=TOKEN_HOURS),
    }
    access_token = jwt.encode(token_data, settings.SUPABASE_JWT_SECRET, algorithm=ALGORITHM)

    return {
        "message": "OTP verified successfully.",
        "access_token": access_token,
        "token_type": "bearer",
        "customer": customer,
    }


@auth_router.post("/resend-otp")
async def resend_otp(payload: ResendOTPRequest):
    email = _normalize_email(payload.email)

    if not email:
        raise HTTPException(
            status_code=status.HTTP_422_UNPROCESSABLE_ENTITY,
            detail="Email is required.",
        )

    # Do not reveal whether an account exists.
    customer = _get_customer_profile(email)
    if not customer:
        return {"message": "If the account exists, a new code has been sent."}

    if _as_text(redis_client.get(f"otp_resend:{email}")):
        raise HTTPException(
            status_code=status.HTTP_429_TOO_MANY_REQUESTS,
            detail="Please wait a few seconds before requesting another code.",
        )

    _issue_otp(email, channel="resend")
    redis_client.setex(f"otp_resend:{email}", OTP_RESEND_COOLDOWN_SECONDS, "1")

    return {
        "message": "A new verification code has been sent to your email.",
        "requires_otp": True,
        "email": email,
    }
from fastapi import Depends, HTTPException, status
from fastapi.security import HTTPBearer, HTTPAuthorizationCredentials
import jwt

from app.config.config import settings

ALGORITHM = "HS256"

security_scheme = HTTPBearer()

# The employees table stores the same job under more than one spelling.
# Normalise before any allow-list check so a role is never rejected over a
# naming variant. Keep the map small and explicit.
ROLE_ALIASES = {
    "sales": "sales_agent",
    "sales agent": "sales_agent",
}


def normalize_role(role) -> str:
    value = str(role or "").strip().lower()
    return ROLE_ALIASES.get(value, value)


class AuthUser:
    """Minimal authenticated principal shared by HTTP and WebSocket guards."""

    def __init__(self, email: str, user_id: str = None, role: str = None):
        self.email = email
        self.id = user_id
        self.role = role


def get_current_user(credentials: HTTPAuthorizationCredentials = Depends(security_scheme)) -> AuthUser:
    """Verify a Supabase-issued JWT locally with the project's signing secret."""
    token = credentials.credentials

    try:
        payload = jwt.decode(
            token,
            settings.SUPABASE_JWT_SECRET,
            algorithms=[ALGORITHM],
            # Supabase tokens carry aud="authenticated"; the signature is
            # verified locally and there is no single expected audience here.
            options={"verify_aud": False},
        )
    except jwt.ExpiredSignatureError:
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Token has expired",
        )
    except jwt.PyJWTError:
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Could not validate credentials",
        )

    email = payload.get("sub")
    if not email:
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Invalid authentication credentials (missing subject)",
        )

    return AuthUser(
        email=email,
        user_id=payload.get("id"),
        role=normalize_role(payload.get("role")),
    )


def decode_access_token(token: str) -> AuthUser | None:
    """Decode a JWT without raising, for WebSocket and background use."""
    if not token:
        return None
    try:
        payload = jwt.decode(
            token,
            settings.SUPABASE_JWT_SECRET,
            algorithms=[ALGORITHM],
            options={"verify_aud": False},
        )
    except jwt.PyJWTError:
        return None

    email = payload.get("sub")
    if not email:
        return None

    return AuthUser(
        email=email,
        user_id=payload.get("id"),
        role=normalize_role(payload.get("role")),
    )

from typing import Any, Optional

from pydantic import BaseModel, ConfigDict


# Request payloads -----------------------------------------------------------

class CustomerLoginRequest(BaseModel):
    email: str
    password: str


class VerifyOTPRequest(BaseModel):
    email: str
    otp: str


class ResendOTPRequest(BaseModel):
    email: str


# Response models ------------------------------------------------------------

class CustomerProfileResponse(BaseModel):
    """A row from `customer_profiles`, created by the Super Admin."""

    customer_id: Optional[Any] = None
    auth_user_id: Optional[str] = None
    company_name: Optional[str] = None
    contact_person: Optional[str] = None
    email: Optional[str] = None
    phone_number: Optional[str] = None

    model_config = ConfigDict(extra="ignore")


class CustomerAuthResponse(BaseModel):
    message: str
    access_token: str
    token_type: str = "bearer"
    customer: CustomerProfileResponse
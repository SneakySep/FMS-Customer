from datetime import datetime
from typing import Optional

from pydantic import BaseModel, ConfigDict


class InquiryResponse(BaseModel):
    """A customer inquiry, mapped from the live `inquiries` table."""

    id: str
    inquiry_code: Optional[str] = None
    company_name: Optional[str] = None
    contact_person: Optional[str] = None
    email: Optional[str] = None
    phone_number: Optional[str] = None
    service_type: Optional[str] = None
    origin: Optional[str] = None
    destination: Optional[str] = None
    cargo_details: Optional[str] = None
    status: Optional[str] = None
    estimated_amount: Optional[float] = None
    pickup_datetime: Optional[datetime] = None
    customer_id: Optional[str] = None
    assigned_agent_name: Optional[str] = None
    created_at: Optional[datetime] = None

    model_config = ConfigDict(extra="ignore")


class InquiryStats(BaseModel):
    total: int
    by_status: dict[str, int]


class InquiryStatsResponse(BaseModel):
    status: str
    data: InquiryStats


class InquiryListResponse(BaseModel):
    status: str
    data: list[InquiryResponse]


class CampaignResponse(BaseModel):
    """A promotional campaign, mapped from the live `campaigns` table."""

    id: str
    title: Optional[str] = None
    description: Optional[str] = None
    image_url: Optional[str] = None
    target_audience: Optional[str] = None
    status: Optional[str] = None
    is_permanent: Optional[bool] = None
    expires_at: Optional[datetime] = None
    created_at: Optional[datetime] = None
    updated_at: Optional[datetime] = None

    model_config = ConfigDict(extra="ignore")

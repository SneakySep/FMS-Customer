from datetime import datetime, timezone

from fastapi import APIRouter, Depends, HTTPException, status

from app.database.supabase import supabase_secondary
from app.middleware.security import get_current_user
from app.schema.customer import CampaignResponse

router = APIRouter(
    prefix="/api/v1/customer/dashboard",
    tags=["Customer Dashboard"],
    dependencies=[Depends(get_current_user)],
)


def _is_live(campaign: dict, now: datetime) -> bool:
    """Published campaigns that are permanent, have no expiry, or haven't expired."""
    if str(campaign.get("status") or "").strip().lower() != "published":
        return False

    if campaign.get("is_permanent"):
        return True

    expires_at = campaign.get("expires_at")
    if not expires_at:
        return True

    try:
        expires = datetime.fromisoformat(str(expires_at).replace("Z", "+00:00"))
    except ValueError:
        # Unknown date format: keep it rather than hide a live promo.
        return True

    if expires.tzinfo is None:
        expires = expires.replace(tzinfo=timezone.utc)

    return expires >= now


@router.get("/campaigns", response_model=list[CampaignResponse])
def get_active_campaigns():
    """Active promotional campaigns for the customer portal."""
    try:
        res = (
            supabase_secondary.table("campaigns")
            .select("*")
            .order("created_at", desc=True)
            .execute()
        )
    except Exception as e:
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"Failed to load campaigns: {e}",
        )

    now = datetime.now(timezone.utc)
    return [row for row in (res.data or []) if _is_live(row, now)]

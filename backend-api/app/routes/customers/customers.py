from typing import Optional
from uuid import UUID

from fastapi import APIRouter, Depends, HTTPException, Query, status

from app.database.supabase import supabase_secondary
from app.middleware.security import get_current_user
from app.schema.customer import (
    InquiryListResponse,
    InquiryResponse,
    InquiryStatsResponse,
)

router = APIRouter(
    prefix="/api/v1/customers",
    tags=["Customers"],
    dependencies=[Depends(get_current_user)],
)


@router.get("/stats", response_model=InquiryStatsResponse)
def get_customer_stats():
    """Totals and per-status counts for customer inquiries."""
    try:
        res = supabase_secondary.table("inquiries").select("status").execute()
        rows = res.data or []

        by_status: dict[str, int] = {}
        for row in rows:
            key = str(row.get("status") or "unknown").strip().lower()
            by_status[key] = by_status.get(key, 0) + 1

        return {
            "status": "success",
            "data": {"total": len(rows), "by_status": by_status},
        }
    except Exception as e:
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"Failed to load customer stats: {e}",
        )


@router.get("", response_model=InquiryListResponse)
def get_all_customers(
    status_filter: Optional[str] = Query(
        None, alias="status", description="Filter by inquiry status"
    ),
    search: Optional[str] = Query(
        None, description="Search company name, contact person, or email"
    ),
):
    """List customer inquiries, newest first."""
    try:
        query = supabase_secondary.table("inquiries").select("*")

        if status_filter:
            query = query.ilike("status", status_filter)

        if search:
            # Commas and parentheses would break PostgREST's or= expression.
            term = search.replace(",", " ").replace("(", " ").replace(")", " ").strip()
            if term:
                # Customers search by reference, lane or what is moving. Company
                # and contact stay because staff use the same endpoint.
                query = query.or_(
                    f"inquiry_code.ilike.%{term}%,"
                    f"origin.ilike.%{term}%,"
                    f"destination.ilike.%{term}%,"
                    f"cargo_details.ilike.%{term}%,"
                    f"company_name.ilike.%{term}%,"
                    f"contact_person.ilike.%{term}%,"
                    f"email.ilike.%{term}%"
                )

        res = query.order("created_at", desc=True).execute()

        return {"status": "success", "data": res.data or []}
    except Exception as e:
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"Failed to load customers: {e}",
        )


@router.get("/{customer_id}", response_model=InquiryResponse)
def get_customer_by_id(customer_id: UUID):
    """Fetch a single customer inquiry by id."""
    try:
        res = (
            supabase_secondary.table("inquiries")
            .select("*")
            .eq("id", str(customer_id))
            .execute()
        )
    except Exception as e:
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"Failed to load customer: {e}",
        )

    if not res.data:
        raise HTTPException(
            status_code=status.HTTP_404_NOT_FOUND,
            detail="Customer not found.",
        )

    return res.data[0]

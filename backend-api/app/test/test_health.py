"""Smoke tests for the customer portal API.

These exercise the two public, unauthenticated endpoints so CI fails fast when
the app can no longer be imported or its routers wired up. Authenticated routes
(customers, dashboard) need a Supabase back end and are covered separately.
"""

from fastapi.testclient import TestClient

from app.main import app

client = TestClient(app)


def test_root_banner():
    response = client.get("/")

    assert response.status_code == 200
    assert response.json()["status"] == "online"


def test_health_check():
    response = client.get("/health")

    assert response.status_code == 200
    assert response.json()["status"] == "ok"

"""Mint a local development JWT for the customer portal login shim.

The portal has no customer accounts yet, so `frontend/login.php` accepts a
token instead of an email + password. This script signs one with the same
secret the API verifies against, so the token is genuinely valid.

Usage (from backend-api/, with the venv active):

    python scripts/mint_dev_token.py
    python scripts/mint_dev_token.py --email juan@acme.test --days 1

The token is printed to stdout. Paste it into the portal login form.
"""

from __future__ import annotations

import argparse
import sys
import time
from pathlib import Path

# Running `python scripts/mint_dev_token.py` puts scripts/ on sys.path, not the
# backend root, so `app` would not import. Anchor the import path explicitly.
sys.path.insert(0, str(Path(__file__).resolve().parent.parent))

import jwt

from app.config.config import settings


def main() -> None:
    parser = argparse.ArgumentParser(description="Mint a dev JWT for the customer portal.")
    parser.add_argument("--email", default="dev@local.test", help="Token subject (email).")
    parser.add_argument("--role", default="customer", help="Role claim.")
    parser.add_argument("--days", type=int, default=7, help="Days until expiry.")
    args = parser.parse_args()

    now = int(time.time())
    payload = {
        "sub": args.email,
        "role": args.role,
        "aud": "authenticated",
        "iat": now,
        "exp": now + (args.days * 86400),
    }

    token = jwt.encode(payload, settings.SUPABASE_JWT_SECRET, algorithm="HS256")

    print(token)
    print()
    print(f"subject : {args.email}")
    print(f"role    : {args.role}")
    print(f"expires : {time.strftime('%Y-%m-%d %H:%M:%S', time.localtime(payload['exp']))}")


if __name__ == "__main__":
    main()

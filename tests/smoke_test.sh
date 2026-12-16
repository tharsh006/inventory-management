#!/usr/bin/env bash
set -e

BASE_URL="${1:-http://localhost/inventory-app}"

echo "1. Checking /api/health.php..."
HEALTH_STATUS=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/api/health.php")
[ "$HEALTH_STATUS" -eq 200 ] && echo "PASS: Health endpoint returned 200" || { echo "FAIL: Expected 200, got $HEALTH_STATUS"; exit 1; }

echo "2. Checking unauthorized block on /api/products.php..."
AUTH_STATUS=$(curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/api/products.php")
[ "$AUTH_STATUS" -eq 401 ] && echo "PASS: Unauthenticated access blocked with 401" || { echo "FAIL: Expected 401, got $AUTH_STATUS"; exit 1; }

echo "All smoke tests passed!"

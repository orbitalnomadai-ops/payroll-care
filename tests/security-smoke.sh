#!/usr/bin/env bash
set -euo pipefail
php tests/security-smoke.php
invalid_output="$(php tests/security-smoke.php invalid 2>&1 || true)"
case "$invalid_output" in
  *"Invalid or expired security token"*) echo "Invalid CSRF token rejection passed." ;;
  *) echo "Invalid CSRF token was not rejected as expected."; echo "$invalid_output"; exit 1 ;;
esac
forbidden_output="$(php tests/security-smoke.php forbidden 2>&1 || true)"
case "$forbidden_output" in
  *"Forbidden"*) echo "Role enforcement rejection passed." ;;
  *) echo "Insufficient role was not rejected as expected."; echo "$forbidden_output"; exit 1 ;;
esac

method_output="$(php tests/security-smoke.php get 2>&1 || true)"
case "$method_output" in
  *"Method not allowed"*) echo "POST-only method rejection passed." ;;
  *) echo "A GET request was not rejected by the POST-only guard."; echo "$method_output"; exit 1 ;;
esac

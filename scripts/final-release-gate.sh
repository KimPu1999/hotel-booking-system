#!/usr/bin/env bash
set -u
root="$(cd "$(dirname "$0")/.." && pwd)"
blocked=0
run_gate() {
  local name="$1"; shift
  if "$@" >/tmp/luxora-gate-output 2>&1; then
    echo "PASS  $name"
  else
    echo "FAIL  $name"
    sed -n '1,8p' /tmp/luxora-gate-output
    blocked=$((blocked + 1))
  fi
}
run_gate 'Phase 23 static checks' bash "$root/scripts/phase23-static-test.sh"
run_gate 'deployment preflight' bash "$root/scripts/deployment/preflight.sh"
for required in docs/phase-23-report.md docs/phase-24-deployment-report.md docs/phase-23-test-matrix.md infrastructure/compose/production.yml infrastructure/docker/backend.Dockerfile infrastructure/docker/admin.Dockerfile; do
  if [[ -f "$root/$required" ]]; then echo "PASS  evidence $required"; else echo "FAIL  evidence $required"; blocked=$((blocked + 1)); fi
done
if [[ "$blocked" -gt 0 ]]; then echo "FINAL NO-GO: $blocked release gate(s) blocked or failed."; exit 1; fi
echo 'FINAL GO: all local gates passed.'

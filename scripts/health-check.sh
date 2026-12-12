#!/usr/bin/env bash
set -u

root="$(cd "$(dirname "$0")/.." && pwd)"
status=0
check_url() {
  local name="$1" url="$2"
  if php -r '$u=$argv[1]; $c=stream_context_create(["http"=>["ignore_errors"=>true,"timeout"=>3]]); $b=@file_get_contents($u,false,$c); exit($b===false?1:0);' "$url"; then
    echo "PASS $name $url"
  else
    echo "FAIL $name $url"
    status=1
  fi
}

check_url 'api-health' 'http://127.0.0.1:8000/api/v1/health'
check_url 'admin-shell' 'http://127.0.0.1:5173/'
check_url 'public-web-shell' 'http://127.0.0.1:5174/'

if (cd "$root/backend" && php artisan migrate:status >/tmp/luxora-migrate-status 2>&1); then
  echo 'PASS database migration status'
else
  echo 'BLOCKED database migration status'
  sed -n '1,5p' /tmp/luxora-migrate-status
  status=1
fi

if php -r '$s=@fsockopen("127.0.0.1",6379,$e,$m,1); exit($s?0:1);'; then
  echo 'PASS redis'
else
  echo 'BLOCKED redis'
  status=1
fi
exit "$status"

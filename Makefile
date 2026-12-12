.PHONY: setup doctor migrate status backend admin website logs test build verify

setup:
	cd backend && composer install --no-interaction --prefer-dist
	cd admin && npm ci
	cd web && npm ci

doctor:
	bash scripts/health-check.sh || true
	cd backend && php artisan --version

migrate:
	cd backend && php artisan migrate

status:
	cd backend && php artisan migrate:status

backend:
	cd backend && php artisan serve --host=127.0.0.1 --port=8000

admin:
	cd admin && npm run dev -- --host 127.0.0.1 --port 5173

website:
	cd web && npm run dev -- --host 127.0.0.1 --port 3000

logs:
	tail -f backend/storage/logs/laravel.log

test:
	cd backend && vendor/bin/phpunit
	cd admin && npm test -- --run
	cd web && npm test -- --run

build:
	cd admin && npm run build
	cd web && npm run build

verify:
	bash scripts/phase23-static-test.sh
	$(MAKE) doctor

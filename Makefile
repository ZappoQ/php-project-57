setup:
	composer install
	test -f .env || cp .env.example .env
	php artisan key:generate
	touch database/database.sqlite
	npm ci
	npm run build
	php artisan migrate --force
	php artisan db:seed --force

start:
	php artisan serve

test:
	php artisan test

lint:
	vendor/bin/pint --test

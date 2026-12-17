setup:
	composer install
	pnpm install
	pnpm run build
	php artisan migrate --force
	php artisan db:seed --force

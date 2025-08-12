docker compose exec app php artisan migrate:fresh

docker compose exec app php artisan import:permissions

docker compose exec app php artisan import:roles

docker compose exec app php artisan import:admin
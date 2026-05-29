# Practical Task

## Run the project

First you need to generate the key for Laravel, and give permissions to the storage folder:

```bash
docker compose exec app php artisan key:generate
docker compose exec app chmod -R 775 storage bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

Then, when the container is started correctly, you need to run the migrations :

```bash
sudo docker compose exec app php artisan migrate
```

After that, you can access the project on http://localhost:8080
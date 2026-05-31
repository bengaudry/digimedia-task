# Practical Task

## Run the project

First you need to generate the key for Laravel, and give permissions to the storage folder:

```bash
docker compose exec app php artisan key:generate
docker compose exec app chmod -R 775 storage bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

Start the container with the following command:

```bash
docker compose up
```

Then, when the container has started correctly, you need to run the migrations :

```bash
docker compose exec app php artisan migrate --seed --force
```

After that, you can access the project on http://localhost:8080


## Testing

To run the tests, you can use the following command:

```bash
docker compose exec app php artisan test
```


## Database schemas

![Database schemas](./docs/database/database.svg)

### Relationnal schema

**PROJECT** (**id**, name, description, created_at, updated_at)

**ISSUE** (**id**, project_id, title, description, status, created_at, updated_at)

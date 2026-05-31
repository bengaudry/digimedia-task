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


## Screenshots

### Projects list
![Projects list](./docs/screenshots/projects-list.png)
![Projects pagination](./docs/screenshots/projects-pagination.png)

### Create project
![Create project](./docs/screenshots/project-create.png)
![Create project with errors](./docs/screenshots/project-create-error.png)

### Edit project
![Edit project](./docs/screenshots/project-edit.png)

### Project details with issues
![Project details with issues](./docs/screenshots/project-details.png)
![Pagination system for issues](./docs/screenshots/project-pagination.png)

### Create issue
![Create issue](./docs/screenshots/issue-create.png)

### Edit issue
![Edit issue](./docs/screenshots/issue-edit.png)
![Success message after editing issue](./docs/screenshots/issue-edit-success.png)

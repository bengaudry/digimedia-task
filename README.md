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


## Routes

### Projects

| Method | Route | Controller | Action | Name |
|--------|-------|-----------|--------|------|
| GET | `/` | ProjectController | index | project.index |
| GET | `/projects/create` | ProjectController | create | project.create |
| POST | `/projects` | ProjectController | store | project.store |
| GET | `/projects/{id}` | ProjectController | show | project.show |
| GET | `/projects/{id}/edit` | ProjectController | edit | project.edit |
| PUT | `/projects/{id}` | ProjectController | update | project.update |
| DELETE | `/projects/{id}` | ProjectController | destroy | project.destroy |

### Issues

| Method | Route | Controller | Action | Name |
|--------|-------|-----------|--------|------|
| GET | `/projects/{project_id}/issues/new` | IssueController | create | issue.create |
| POST | `/projects/{project_id}/issues` | IssueController | store | issues.store |
| GET | `/issues/{id}/edit` | IssueController | edit | issues.edit |
| PUT | `/issues/{id}` | IssueController | update | issues.update |
| DELETE | `/issues/{id}` | IssueController | destroy | issues.destroy |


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

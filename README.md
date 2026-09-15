# Belastingdienst-Style Web App (Laravel + Docker)

Group project: a website inspired by belastingdienst.nl, built with Laravel and containerized with Docker so every teammate runs the exact same environment.

## Tech Stack
- **Laravel** (PHP framework)
- **Docker & Docker Compose** (app, nginx, MySQL, phpMyAdmin)
- **MySQL 8** (database)
- **Nginx** (webserver)

## Project Structure

The Laravel app lives at the repo root — `docker-compose.yml`, `Dockerfile` and `default.conf` sit right next to `app/`, `artisan`, etc.

```
.
├── app/                 # Laravel application code
├── docker-compose.yml   # Defines app, webserver, db, phpmyadmin services
├── Dockerfile           # PHP-FPM image used by the "app" service
├── default.conf         # Nginx config used by the "webserver" service
├── .env.example         # Copy this to .env
└── README.md
```

## Prerequisites

Every teammate needs installed locally:
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (includes Docker Compose)
- [Git](https://git-scm.com/downloads)

You do **not** need PHP, Composer, or MySQL installed locally — everything runs inside Docker.

## Getting Started (every teammate, after cloning)

```bash
git clone <TEAM_REPO_URL>
cd <repo-folder>

# 1. Copy the example environment file
cp .env.example .env

# 2. Build and start the containers (app, nginx, mysql, phpmyadmin)
docker compose up -d --build

# 3. Install PHP dependencies inside the app container
docker compose exec app composer install

# 4. Generate the Laravel app key
docker compose exec app php artisan key:generate

# 5. Run database migrations
docker compose exec app php artisan migrate
```

Then open **http://localhost:8000** in your browser — you should see the Laravel welcome page.

## Services & Ports

| Service | URL | Purpose |
|---|---|---|
| App (Nginx) | http://localhost:8000 | The website |
| phpMyAdmin | http://localhost:8081 | Database GUI (login: `root` / `root`, or see `.env`) |
| MySQL | localhost:3306 | Direct DB connection (e.g. from TablePlus/DBeaver, user `laravel` / `secret`) |

The database is served entirely by the `db` container — no local MySQL install is needed or used. Laravel connects to it via `DB_HOST=db` (the Docker service name), which only resolves inside the Docker network; from your host machine (e.g. a GUI client) use `localhost:3306` instead.

## Daily Usage

| Action | Command |
|---|---|
| Start containers | `docker compose up -d` |
| Stop containers | `docker compose down` |
| View logs | `docker compose logs -f` |
| Run artisan commands | `docker compose exec app php artisan <command>` |
| Run composer commands | `docker compose exec app composer <command>` |
| Enter app container shell | `docker compose exec app bash` |
| Rebuild after Dockerfile changes | `docker compose up -d --build` |

## Git Workflow for the Team
1. Create a branch per feature: `git checkout -b feature/short-description`
2. Commit with clear messages: `git commit -m "Add login page layout"`
3. Push your branch: `git push origin feature/short-description`
4. Open a Pull Request on GitHub for review before merging.

## Troubleshooting

- **Port already in use** (8000, 8081, or 3306): another program on your machine is using it. Change the left-hand side of the port mapping in `docker-compose.yml` (e.g. `"8001:80"`) and restart with `docker compose up -d`.
- **`vendor/autoload.php` not found**: dependencies haven't been installed yet — run `docker compose exec app composer install`.
- **Database connection errors**: make sure the `db` container is healthy (`docker compose ps`) and that `.env` has `DB_HOST=db` (not `127.0.0.1` — that only works from your host machine, not from inside the `app` container).

## Notes
- Never commit the real `.env` file (it's git-ignored) — only `.env.example`.
- Never commit `vendor/` or `node_modules/` — they're git-ignored, install them with `composer install` / `npm install`.

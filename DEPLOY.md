Deploying this project to Fly.io + PlanetScale (quick guide)

Overview
- Fly.io will host the containerized Laravel app.
- PlanetScale will provide a MySQL-compatible managed database (free tier available).

Prerequisites
- flyctl installed and a Fly account (https://fly.io)
- PlanetScale account (https://planetscale.com)
- GitHub repo (optional) if you want CI deploy via GitHub Actions

Steps

1) Prepare Fly app
- Install and login: `flyctl auth login`
- Create app (in repo root):
  `flyctl launch --name your-app-name --region <region> --dockerfile Dockerfile --no-deploy`
  This creates a `fly.toml` configured for your app. You can replace the provided template.

2) Configure environment variables
- Get your `APP_KEY` from local or generate one (`php artisan key:generate --show`).
- Set required env/secrets on Fly (use `flyctl secrets set`):
  ```bash
  flyctl secrets set APP_KEY=base64:... APP_ENV=production APP_DEBUG=false \
    DB_HOST=<PLANETSCALE_HOST> DB_PORT=<PORT> DB_DATABASE=<DB> DB_USERNAME=<USER> DB_PASSWORD=<PASSWORD>
  ```
- For PlanetScale you may need SSL options; supply `MYSQL_ATTR_SSL_CA` or use their recommended connect method.

3) Create PlanetScale database
- Create a database on PlanetScale, then create a password/role for your app and note the connection string.
- PlanetScale may require you to use `pscale connect` for local connections; for Fly you'll use their provided connection string.

4) Deploy to Fly
- Deploy once to test:
  ```bash
  flyctl deploy
  ```
- After the app is running, run migrations:
  ```bash
  flyctl ssh console -C "php artisan migrate --force"
  ```

5) Frontend build
- Build assets locally or in CI and ensure `public` contains built CSS/JS. Example:
  ```bash
  npm ci
  npm run build
  ```
- Commit built assets (or build during image build/CI).

Notes & recommendations
- For production scale consider using php-fpm + nginx rather than `php artisan serve`.
- PlanetScale uses Vitess; some MySQL features (e.g., foreign key checks in certain contexts) can behave differently.
- Keep secrets out of repo; use Fly secrets or GitHub Secrets.

If you want, I can:
- (A) Walk you through creating PlanetScale and Fly accounts and perform the deployment interactively.
- (B) Prepare a production-ready Dockerfile (php-fpm + nginx) and CI build that compiles assets and deploys.
- (C) Configure the GitHub repo secrets and trigger a test deploy (you must provide `FLY_API_TOKEN` and PlanetScale credentials or run the protected commands locally).

Tell me which of (A/B/C) you want me to do next.
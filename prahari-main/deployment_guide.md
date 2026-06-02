# Prahari - Production Deployment & Multi-Environment Guide

This document defines the deployment architecture, branch strategy, environment configuration, and rollback procedures for the Prahari application. It is designed to work out-of-the-box on platforms like **Railway** (using Nixpacks) or other containerized hosting services.

---

## 1. Multi-Environment Architecture

We run three isolated environments to maintain development stability and release quality:

| Environment | Purpose | Access URL | Git Source Branch | Database Instance |
| :--- | :--- | :--- | :--- | :--- |
| **Development** (Dev) | Active feature development & integration. | `prahari-dev.up.railway.app` | `develop` | Dev Database (mock data) |
| **Testing/UAT** (Staging) | QA verification and stakeholder review. | `prahari-test.up.railway.app` | `staging/test` | Staging Database (seeded) |
| **Production** (Prod) | Public user environment. | `prahari.org` | `main` | Production Database (secure) |

---

## 2. GitHub Branch-based Deployment Strategy

Deployments are triggered automatically whenever code changes are pushed to specific branches:

```mermaid
graph TD
    A[Local Developer Branch] -->|Pull Request| B(develop branch)
    B -->|Automatic Deploy| C[Development Environment]
    B -->|Pull Request| D(staging/test branch)
    D -->|Automatic Deploy| E[Testing / QA Environment]
    D -->|Pull Request| F(main branch)
    F -->|Automatic Deploy| G[Production Environment]
```

### Flow Checklist:
1. **Developers** work on feature branches (e.g. `feature/add-logs`) and merge into the `develop` branch. This triggers a build to the Development environment.
2. **QA Testers** review the features on the Development environment.
3. When ready for release candidate testing, the `develop` branch is merged into `staging/test`. This triggers a build to the Testing environment.
4. Once UAT testing passes, `staging/test` is merged into `main` to trigger the Production release.

---

## 3. Environment Variable Management

All sensitive secrets and environment-specific values are managed through Railway/PaaS variables (never checked into Git). 

### Required Variables:
| Variable Name | Description | Example / Recommended Value |
| :--- | :--- | :--- |
| `APP_NAME` | Name of the environment | `Prahari (Production)` |
| `APP_ENV` | Environment Type | `production` (or `testing` / `development`) |
| `APP_KEY` | Laravel App Cipher Key | Generate with `php artisan key:generate --show` |
| `APP_DEBUG` | Debug Mode status | `false` on Prod/Testing, `true` on Dev |
| `APP_URL` | Root URL of deployment | `https://prahari.org` |
| `DB_CONNECTION` | Database type | `mysql` (or `pgsql`) |
| `DB_HOST` | Database host | `mysql.railway.internal` (or external IP) |
| `DB_PORT` | Database port | `3306` |
| `DB_DATABASE` | Database name | `prahari` |
| `DB_USERNAME` | Database username | `prahari_admin` |
| `DB_PASSWORD` | Database password | ******* |
| `SESSION_DRIVER` | Session storage engine | `database` (or `cookie` / `redis`) |
| `QUEUE_CONNECTION`| Job runner driver | `database` (or `sync` / `redis`) |
| `SMS_API_URL` | OTP SMS endpoint URL | `https://api.simpel.ai/api/send-otp` |
| `PRAHARI_API_KEY` | API request validator key | Custom header validation string |
| `NIXPACKS_PHP_ROOT_DIR` | Railway Root directory | `/app/public` (Required for Nixpacks) |

---

## 4. Platform Deployment Settings (Railway / Nixpacks)

When setting up your service in Railway:
1. Link your GitHub repository.
2. Set the **Root Directory** to `/` (default).
3. Set the **Custom Build Command** to: `npm install && npm run build` (Nixpacks will also automatically run `composer install`).
4. Set the **Start Command** to default (Nixpacks will run its own Nginx/PHP-FPM processes).
5. Add the `NIXPACKS_PHP_ROOT_DIR` variable set to `/app/public`.
6. Add all other environment variables under the **Variables** tab.

### Database Migrations
Migrations are executed automatically during the container's build/prestart. To run migrations manually or verify they run successfully, run:
```bash
php artisan migrate --force
```

---

## 5. Build Verification, Domains, & Rollback

### Build Verification (Pre-release check)
Before pushing to GitHub:
1. Run local PHPUnit tests:
   ```bash
   php artisan test
   ```
2. Build assets locally to check for JavaScript compilation errors:
   ```bash
   npm run build
   ```

### Custom Domains
In your PaaS dashboard:
1. Go to **Settings > Domains**.
2. Add your custom domain (e.g. `prahari.org` for Production or `test.prahari.org` for Testing).
3. Configure your DNS provider to add the generated `CNAME` record.

### Rollback Strategy
If a deployment contains breaking bugs:
1. **PaaS Rollback**: In the Railway dashboard under **Deployments**, select the previous successful build and click **Redeploy**. This is instantaneous and takes less than 30 seconds.
2. **Git Rollback**: Revert the commit on the branch (`git revert <commit-id>`) and push. This will automatically build a safe version.

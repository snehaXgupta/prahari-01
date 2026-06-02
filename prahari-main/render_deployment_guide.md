# Prahari - Production Deployment & Multi-Environment Guide for Render

This document defines the deployment architecture, branch strategy, environment configuration, and rollback procedures for the Prahari application on **Render** (using Docker).

---

## 1. Multi-Environment Architecture

We run separate isolated environments to maintain development stability and release quality:

| Environment | Purpose | Access URL | Git Source Branch | Database Instance |
| :--- | :--- | :--- | :--- | :--- |
| **Development** (Dev) | Active feature development & integration. | `prahari-dev.onrender.com` | `develop` | Dev Database (mock data) |
| **Testing/UAT** (Staging) | QA verification and release testing. | `prahari-staging.onrender.com` | `staging/test` | Staging Database (seeded) |
| **Production** (Prod) | Public user environment. | `prahari.org` | `main` | Production Database (secure) |

---

## 2. GitHub Branch-based Deployment Strategy

Deployments are triggered automatically on Render whenever code is pushed to specific branches:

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

All sensitive secrets and environment-specific values are managed through Render's project dashboard settings (never checked into Git). 

### Required Variables for Render Web Service:
| Variable Name | Description | Example / Recommended Value |
| :--- | :--- | :--- |
| `APP_NAME` | Name of the environment | `Prahari` |
| `APP_ENV` | Environment Type | `production` (or `testing` / `development`) |
| `APP_KEY` | Laravel App Cipher Key | Generate with `php artisan key:generate --show` |
| `APP_DEBUG` | Debug Mode status | `false` on Prod/Testing, `true` on Dev |
| `APP_URL` | Root URL of deployment | `https://your-app.onrender.com` |
| `DB_CONNECTION` | Database type | `mysql` (or `pgsql`) |
| `DB_HOST` | Database host | Remote database hostname (e.g. `aws.connect.mysql`) |
| `DB_PORT` | Database port | `3306` |
| `DB_DATABASE` | Database name | `prahari` |
| `DB_USERNAME` | Database username | `prahari_admin` |
| `DB_PASSWORD` | Database password | ******* |
| `SESSION_DRIVER` | Session storage engine | `cookie` |
| `CACHE_STORE` | Cache engine | `array` |
| `QUEUE_CONNECTION`| Job runner driver | `sync` |
| `SMS_API_URL` | OTP SMS endpoint URL | `http://api.simpel.ai/api/send-otp` |
| `PRAHARI_API_KEY` | API request validator key | `1234567890` |
| `RUN_MIGRATIONS` | Auto run migrations on start | `true` |

---

## 4. Render Service Configuration

When setting up your service in Render:
1. Click **New +** $\rightarrow$ **Web Service**.
2. Link your GitHub repository.
3. In the **Runtime** dropdown, select **Docker**.
4. Set the **Branch** to your target environment branch (`main`, `staging/test`, or `develop`).
5. Choose your plan (Free, Starter, etc.).
6. Go to the **Environment** tab, click **Add Environment Variable**, and insert the variables table from Section 3.
7. Click **Create Web Service**.

---

## 5. Build Verification, Domains, & Rollback

### Build Verification (Pre-release check)
Before pushing to GitHub:
1. Run local PHPUnit tests:
   ```bash
   php artisan test
   ```

### Custom Domains
In your Render dashboard:
1. Go to your service **Settings**.
2. Scroll to the **Custom Domains** section and click **Add Custom Domain**.
3. Add your custom domain (e.g. `prahari.org`).
4. Configure your DNS provider to add the generated `CNAME` or `A` record as shown by Render.

### Rollback Strategy
If a deployment contains bugs:
1. **Render Rollback**: Go to your service's **Events** or **Deployments** page. Locate the last working deployment and click **Rollback to this deploy**.
2. **Git Rollback**: Revert the commit on the branch (`git revert <commit-id>`) and push. Render will automatically build the safe version.

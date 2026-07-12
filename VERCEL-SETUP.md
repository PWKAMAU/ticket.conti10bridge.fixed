# Vercel registration setup

The frontend now submits to the included Vercel Function:

```text
/api/register-vercel
```

The function needs a hosted PostgreSQL database. The existing PHP and MySQL files remain unchanged for later use on PHP hosting.

## 1. Connect a database

In Vercel, open the project and go to **Storage** or **Marketplace**. Install a PostgreSQL provider such as Neon and connect it to this project.

The integration should create one of these environment variables automatically:

```text
DATABASE_URL
POSTGRES_URL
NEON_DATABASE_URL
```

## 2. Create the registrations table

Open the connected database SQL editor and run:

```text
database/vercel-postgres-schema.sql
```

## 3. Redeploy

Environment variables only apply to new deployments. Open **Deployments**, choose the latest deployment and click **Redeploy**.

## 4. Test

Open:

```text
https://YOUR-VERCEL-DOMAIN/api/health
```

A working setup returns:

```json
{"success":true,"databaseConfigured":true}
```

Then submit a test registration from the public page. It should display a booking reference beginning with `NBC-`.

## Where the data appears

Open the database integration from the Vercel project and inspect the `registrations` table. The PHP admin dashboard is not converted to Vercel in this frontend-only version.

## Custom domain

The same function works automatically after connecting `ticket.conti10bridge.com` to this Vercel project because the frontend uses the same-origin path `/api/register-vercel`.

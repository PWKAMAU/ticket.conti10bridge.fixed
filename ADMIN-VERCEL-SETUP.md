# Vercel Admin Dashboard

Routes:
- `/AdminLogin`
- `/AdminDashboard`

Required Vercel environment variables:
- `DATABASE_URL` — Neon connection string (already configured)
- `ADMIN_SESSION_SECRET` — a long random value, ideally 40+ characters
- `SUPERADMIN_EMAILS` — comma-separated admin emails
- `SUPERADMIN_PASSWORD` — the production admin password

Recommended values for the emails:
`conti10bridgegroup@gmail.com,pitakamau18@gmail.com`

For compatibility, the code falls back to the two approved emails and the temporary password `Approx22` if the variables are missing. Set the environment variables before production use, then redeploy.

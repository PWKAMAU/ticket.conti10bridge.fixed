# Neon + Vercel setup

1. In Vercel, open the project and install/connect Neon from Storage or Marketplace.
2. Confirm the project has a server-only environment variable named `DATABASE_URL`.
3. Enable it for Production and Preview.
4. Redeploy the project after the variable is added.
5. Open `/api/health`. It should report `databaseConnected: true`.
6. Submit a test registration. The API creates the `registrations` table automatically on first use.
7. You may also run `database/neon-schema.sql` manually in Neon's SQL Editor.

Do not place the Neon connection string in `index.html`, `frontend-config.js`, or any browser JavaScript file.

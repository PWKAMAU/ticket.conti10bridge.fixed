# Vercel route fix

The UI pages use explicit directory index files so Vercel serves them as HTML documents:

- `/` → `/index.html`
- `/AdminLogin` → `/AdminLogin/index.html`
- `/AdminDashboard` → `/AdminDashboard/index.html`
- `/GatePass` → `/GatePass/index.html`

`cleanUrls` was removed because combining it with rewrites whose destinations ended in `.html` could cause incorrect static routing. Explicit HTML content-type headers were also added.

After pushing these files, redeploy without the previous build cache. Then clear the site's service worker/cache once in the browser.

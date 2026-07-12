# Nakuru Business Connect Registration System

A structured PHP and MySQL event-booking system for **iStores in conjunction with Conti10 Bridge Events**.

## Features

- Professional white, black and gold public website
- Three-step booking and manual M-Pesa confirmation flow
- Secure administrator login with password hashing and session timeout
- Dashboard totals, registration chart and recent activity
- Searchable, filterable and paginated bookings table
- Manual approve, reject and return-to-pending controls
- Unique ticket access code generated after approval
- Public booking-status lookup
- Entrance check-in desk for approved attendees
- CSV export
- Superadmin-controlled administrator accounts
- Prepared SQL statements, CSRF protection and escaped output

## Project structure

```text
nakuru-business-connect-professional/
├── index.php
├── status.php
├── .htaccess
├── assets/
│   ├── css/site.css
│   ├── css/admin.css
│   ├── js/site.js
│   ├── js/admin.js
│   └── images/istores-logo.png
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── bookings.php
│   ├── booking.php
│   ├── check-in.php
│   ├── users.php
│   └── export.php
├── api/register.php
├── includes/
│   ├── config.php
│   ├── database.php
│   ├── functions.php
│   ├── auth.php
│   ├── admin-header.php
│   └── admin-footer.php
└── database/schema.sql
```

## Local installation with XAMPP

1. Install XAMPP and start **Apache** and **MySQL**.
2. Extract this folder into:

   ```text
   C:\xampp\htdocs\nakuru-business-connect-professional
   ```

3. Open phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

4. Select **Import** and import `database/schema.sql`.
5. Check `includes/config.php`. XAMPP normally uses:

   ```php
   const DB_HOST = 'localhost';
   const DB_NAME = 'nakuru_connect';
   const DB_USER = 'root';
   const DB_PASS = '';
   ```

6. Open the public website:

   ```text
   http://localhost/nakuru-business-connect-professional/
   ```

7. Open the admin dashboard:

   ```text
   http://localhost/nakuru-business-connect-professional/admin/login.php
   ```

## Initial superadmin accounts

- `conti10bridgegroup@gmail.com`
- `pitakamau18@gmail.com`
- Password for both accounts: `Approx22`

For security, sign in and create separate administrator accounts for team members. Before publishing the site, change the initial superadmin passwords directly in the database or through a future password-management page.

## Manual verification flow

1. The attendee pays KES 1,000 using PayBill `522533`, Account `076479`.
2. The attendee submits the final six characters of the M-Pesa transaction ID.
3. The booking is saved as **Pending**.
4. An administrator compares the details with the M-Pesa statement.
5. On approval, the system generates an 8-character event access code.
6. The attendee checks their status using their booking reference and phone number.
7. At the venue, an administrator enters the access code on the check-in page.

## Production deployment notes

- Change `APP_URL` in `includes/config.php` to the live domain.
- Use a database user with a strong password instead of the MySQL root user.
- Use HTTPS on the live website.
- Keep PHP error display disabled in production and log errors privately.
- Back up the database before and during the event.
- The final six transaction characters are only a manual matching aid. Automatic payment confirmation requires authorized Safaricom Daraja API credentials.

## Cross-device and remote access update

This package is responsive for phones, tablets, laptops and desktop screens. It includes:

- Mobile navigation and touch-friendly controls
- Mobile card layouts for admin tables
- Responsive registration, booking and check-in screens
- Installable Progressive Web App (PWA) support
- Offline fallback for previously loaded public pages
- Network-status warning
- Local registration-draft saving on the user's device
- Secure session cookies when HTTPS is active

For local use, open `http://localhost/Ticket.NakuruBusinessConnect/` while Apache and MySQL are running.
For access from anywhere, deploy to hosting and set `APP_URL` in `includes/config.php` to the final HTTPS domain, for example `https://ticket.conti10bridge.com`.

Important: offline mode does not submit registrations or update booking status. Those actions require an internet connection and the live database.


## Vercel frontend deployment

The project now includes a static `index.html` and `vercel.json`. Vercel serves `index.html`; the original PHP/admin files remain untouched for PHP hosting.

1. Deploy the project root to Vercel using Framework Preset **Other** and leave the Build Command empty.
2. Host the PHP backend separately on a PHP/MySQL host.
3. Edit `assets/js/frontend-config.js` and enter the live `registrationEndpoint`, `statusPageUrl`, and optional `adminLoginUrl`.
4. On the PHP host, set the environment variable `ALLOWED_FRONTEND_ORIGINS` to the exact Vercel/custom frontend origin, for example `https://ticket.conti10bridge.com`. Multiple origins can be comma-separated.
5. Redeploy Vercel and clear the previous service worker once by opening DevTools → Application → Service Workers → Unregister, then refresh.

A static Vercel deployment can display and validate the form, but permanent registration storage still requires the separate PHP API and MySQL database.

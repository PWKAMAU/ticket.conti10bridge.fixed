<?php
require_once __DIR__ . '/includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Reserve your seat for Nakuru Business Connect, hosted by iStores in conjunction with Conti10 Bridge Events.">
  <meta name="theme-color" content="#0a0a0a">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <link rel="manifest" href="manifest.webmanifest">
  <link rel="icon" href="assets/images/istores-logo.png">
  <link rel="apple-touch-icon" href="assets/images/istores-logo.png">
  <title>Nakuru Business Connect | iStores × Conti10 Bridge Events</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/site.css">
</head>
<body>
<div id="networkBanner" class="network-banner" role="status" aria-live="polite" hidden></div>
<header class="site-header">
  <a class="brand" href="#top">
    <img src="assets/images/istores-logo.png" alt="iStores Nakuru logo">
    <span><strong>iStores</strong><small>with Conti10 Bridge Events</small></span>
  </a>
  <button id="siteMenuButton" class="site-menu-button" type="button" aria-label="Open navigation" aria-controls="siteNav" aria-expanded="false"><span></span><span></span><span></span></button>
  <nav id="siteNav"><a href="#about">About</a><a href="#details">Event details</a><a href="status.php">Check status</a><button id="installAppButton" class="install-app" type="button" hidden>Install app</button><a class="nav-cta" href="#register">Register</a></nav>
</header>
<main id="top">
  <section class="hero">
    <div class="hero-content">
      <p class="eyebrow">Hosted by iStores · In conjunction with Conti10 Bridge Events</p>
      <h1>Nakuru Business Connect</h1>
      <p class="hero-copy">Where Nakuru’s businesses meet, connect and grow across every industry.</p>
      <div class="hero-actions"><a class="button button-gold" href="#register">Reserve your seat</a><a class="button button-outline" href="#about">Learn more</a></div>
      <div class="hero-note">VIP Ticket · <?= e(money(TICKET_PRICE)) ?></div>
    </div>
  </section>
  <section id="details" class="details-strip">
    <article><span>Date</span><strong>August 8, 2026</strong></article>
    <article><span>Time</span><strong><?= e(EVENT_TIME) ?></strong></article>
    <article><span>Venue</span><strong><?= e(EVENT_VENUE) ?></strong></article>
    <article><span>Ticket</span><strong><?= e(money(TICKET_PRICE)) ?></strong></article>
  </section>
  <section id="about" class="section about-grid">
    <div><p class="section-label">About the event</p><h2>Nakuru’s business community, in one room.</h2></div>
    <div class="about-copy"><p>Nakuru Business Connect brings together entrepreneurs, professionals, startups, SMEs and established businesses for meaningful conversations, practical learning and new opportunities.</p>
      <div class="feature-grid"><div><strong>Real connections</strong><span>Meet potential clients, partners and collaborators.</span></div><div><strong>Every industry</strong><span>A diverse room for business owners and professionals.</span></div><div><strong>VIP experience</strong><span>Event sessions, business networking and lunch.</span></div></div>
    </div>
  </section>
  <section id="register" class="registration-section">
    <div class="registration-intro">
      <p class="section-label">Reserve your VIP seat</p><h2>Register in three simple steps.</h2>
      <p>Enter your details, pay through M-Pesa PayBill and submit the last six characters of your transaction ID for verification.</p>
      <div class="payment-card"><span>M-Pesa PayBill</span><dl>
        <div><dt>Business Number</dt><dd><?= e(MPESA_PAYBILL) ?></dd></div><div><dt>Account Number</dt><dd><?= e(MPESA_ACCOUNT) ?></dd></div><div><dt>Account Name</dt><dd><?= e(MPESA_ACCOUNT_NAME) ?></dd></div><div><dt>Amount</dt><dd><?= e(money(TICKET_PRICE)) ?></dd></div>
      </dl></div>
    </div>
    <div class="form-shell">
      <div class="stepper"><div class="step active" data-step-indicator="1"><span>1</span><small>Your details</small></div><div class="step" data-step-indicator="2"><span>2</span><small>PayBill payment</small></div><div class="step" data-step-indicator="3"><span>3</span><small>Confirm</small></div></div>
      <form id="registrationForm" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <section class="form-step active" data-step="1"><h3>Your information</h3><p class="form-help">Use details that can be matched with your payment.</p>
          <div class="form-grid">
            <label class="full">Full name<input type="text" name="full_name" autocomplete="name" required minlength="3"></label>
            <label>WhatsApp number<input type="tel" name="whatsapp" placeholder="e.g. 0712 345 678" autocomplete="tel" required></label>
            <label>Email address<input type="email" name="email" autocomplete="email" required></label>
            <label>Business name<input type="text" name="business_name" required></label>
            <label>Business location<input type="text" name="business_location" placeholder="e.g. Nakuru CBD" required></label>
            <label>Gender<select name="gender" required><option value="">Select one</option><option>Female</option><option>Male</option><option>Prefer not to say</option></select></label>
            <label>Promo code <span>(optional)</span><input type="text" name="promo_code"></label>
          </div><div class="form-actions right"><button class="button button-gold" type="button" data-next>Continue to payment</button></div>
        </section>
        <section class="form-step" data-step="2"><h3>Make your M-Pesa payment</h3><p class="form-help">Open M-Pesa and follow these instructions.</p>
          <ol class="payment-steps"><li>Select <strong>Lipa na M-Pesa</strong>, then <strong>PayBill</strong>.</li><li>Enter Business Number <strong><?= e(MPESA_PAYBILL) ?></strong>.</li><li>Enter Account Number <strong><?= e(MPESA_ACCOUNT) ?></strong>.</li><li>Enter <strong><?= e(money(TICKET_PRICE)) ?></strong>.</li><li>Complete payment and keep the confirmation message.</li></ol>
          <div class="notice"><strong>Important:</strong> Your booking remains pending until an administrator confirms the payment.</div>
          <div class="form-actions split"><button class="button button-muted" type="button" data-back>Back</button><button class="button button-gold" type="button" data-next>I have paid</button></div>
        </section>
        <section class="form-step" data-step="3"><h3>Confirm your payment</h3><p class="form-help">Enter the final six characters of your M-Pesa transaction ID.</p>
          <label class="transaction-field">Last 6 characters<input type="text" name="transaction_last6" maxlength="6" minlength="6" pattern="[A-Za-z0-9]{6}" placeholder="e.g. AB12CD" autocomplete="off" required><small>Letters and numbers only. Never enter your M-Pesa PIN.</small></label>
          <label class="checkbox-row"><input type="checkbox" name="payment_confirmed" value="1" required><span>I confirm that I paid <?= e(money(TICKET_PRICE)) ?> to PayBill <?= e(MPESA_PAYBILL) ?>, Account <?= e(MPESA_ACCOUNT) ?>.</span></label>
          <label class="checkbox-row"><input type="checkbox" name="consent" value="1" required><span>I agree to receive ticket status and event information by email or WhatsApp.</span></label>
          <div id="formMessage" class="form-message" role="status" aria-live="polite"></div>
          <div class="form-actions split"><button class="button button-muted" type="button" data-back>Back</button><button id="submitButton" class="button button-gold" type="submit">Complete registration</button></div>
        </section>
      </form>
      <section id="successPanel" class="success-panel" hidden><div class="success-icon">✓</div><p class="section-label">Registration received</p><h3>Thank you for registering.</h3><p>Your payment details are awaiting manual verification.</p><div class="reference-box">Registration reference: <strong id="registrationReference"></strong></div><a id="statusLink" class="button button-outline-dark" href="status.php">Check booking status</a></section>
    </div>
  </section>
</main>
<footer><div class="footer-brand"><img src="assets/images/istores-logo.png" alt="iStores Nakuru"><div><strong>iStores</strong><span>In conjunction with Conti10 Bridge Events</span></div></div><div><strong><?= e(EVENT_NAME) ?></strong><span>August 8, 2026 · <?= e(EVENT_VENUE) ?></span></div><div><strong>Administration</strong><a href="admin/login.php">Admin sign in</a></div><p class="copyright">© 2026 iStores Nakuru and Conti10 Bridge Events.</p></footer>
<script src="assets/js/site.js"></script>
</body></html>

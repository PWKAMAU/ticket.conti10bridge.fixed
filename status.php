<?php
require_once __DIR__ . '/includes/functions.php';
$booking = null;
$error = '';
$reference = strtoupper(trim((string) ($_GET['reference'] ?? $_POST['reference'] ?? '')));
$phone = normalizePhone(trim((string) ($_POST['phone'] ?? '')));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Your session expired. Please refresh and try again.';
    } elseif ($reference === '' || $phone === '') {
        $error = 'Enter your booking reference and phone number.';
    } else {
        $stmt = db()->prepare('SELECT full_name, booking_reference, status, ticket_code, created_at, verified_at, checked_in_at FROM registrations WHERE booking_reference = ? AND whatsapp = ? LIMIT 1');
        $stmt->execute([$reference, $phone]);
        $booking = $stmt->fetch();
        if (!$booking) $error = 'We could not find a booking matching those details.';
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Check Booking Status | <?= e(APP_NAME) ?></title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/css/site.css"></head>
<body class="status-page"><main class="status-wrap"><a class="status-brand" href="index.php"><img src="assets/images/istores-logo.png" alt="iStores"><span>Nakuru Business Connect</span></a><section class="status-card"><p class="section-label">Booking lookup</p><h1>Check your ticket status</h1><p>Use your registration reference and the same phone number used during booking.</p>
<form method="post" class="status-form"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><label>Registration reference<input name="reference" value="<?= e($reference) ?>" placeholder="NBC-260808-ABC123" required></label><label>WhatsApp number<input name="phone" placeholder="0712 345 678" required></label><button class="button button-gold" type="submit">Check status</button></form>
<?php if ($error): ?><div class="form-message error"><?= e($error) ?></div><?php endif; ?>
<?php if ($booking): ?><div class="ticket-status <?= e($booking['status']) ?>"><span><?= e(statusLabel($booking['status'])) ?></span><h2><?= e($booking['full_name']) ?></h2><p>Reference: <strong><?= e($booking['booking_reference']) ?></strong></p><?php if (in_array($booking['status'], ['approved','checked_in'], true)): ?><div class="ticket-code"><small>EVENT ACCESS CODE</small><strong><?= e($booking['ticket_code']) ?></strong></div><p>Present this code and a matching ID at the entrance.</p><?php elseif ($booking['status'] === 'pending'): ?><p>Your payment is still being checked by the event team.</p><?php else: ?><p>Your payment could not be confirmed. Contact the event team with your M-Pesa message.</p><?php endif; ?></div><?php endif; ?>
</section></main></body></html>

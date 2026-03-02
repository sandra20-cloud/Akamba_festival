<?php
session_start();
require 'includes/db.php';
require 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$booking_id = (int)($_GET['booking_id'] ?? 0);

if ($booking_id <= 0) {
    die("Invalid booking.");
}

// Fetch booking + event + user details
$stmt = $pdo->prepare("
    SELECT b.id, b.ticket_code, e.id AS event_id, e.title, e.price, u.phone, u.email, u.name
    FROM bookings b
    JOIN events e ON b.event_id = e.id
    JOIN users u ON b.user_id = u.id
    WHERE b.id = ? AND b.user_id = ?
");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Booking not found or access denied.");
}

$phone = '254' . ltrim($booking['phone'], '0'); // Format: 2547XXXXXXXX
$amount = (int)$booking['price']; // Or multiply by quantity if you added that

// Step 1: Get OAuth Access Token
$credentials = base64_encode(MPESA_CONSUMER_KEY . ':' . MPESA_CONSUMER_SECRET);
$auth_url = (MPESA_ENV === 'live')
    ? 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials'
    : 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

$ch = curl_init($auth_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$auth_response = json_decode(curl_exec($ch), true);
curl_close($ch);

if (!isset($auth_response['access_token'])) {
    die("Failed to get access token: " . ($auth_response['errorMessage'] ?? 'Unknown error'));
}

$token = $auth_response['access_token'];

// Step 2: Prepare STK Push
$timestamp = date('YmdHis');
$password = base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $timestamp);

$stk_url = (MPESA_ENV === 'live')
    ? 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest'
    : 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

$data = [
    'BusinessShortCode' => MPESA_SHORTCODE,
    'Password'          => $password,
    'Timestamp'         => $timestamp,
    'TransactionType'   => 'CustomerPayBillOnline',
    'Amount'            => $amount,
    'PartyA'            => $phone,
    'PartyB'            => MPESA_SHORTCODE,
    'PhoneNumber'       => $phone,
    'CallBackURL'       => MPESA_CALLBACK_URL,
    'AccountReference'  => 'KambaFest-' . $booking_id,
    'TransactionDesc'   => 'Ticket for ' . $booking['title']
];

$ch = curl_init($stk_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token,
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = json_decode(curl_exec($ch), true);
curl_close($ch);

// Step 3: Handle Response
require 'includes/header.php';
?>

<div class="container mx-auto px-4 py-16 text-center">
    <h2 class="text-3xl font-bold mb-6 text-green-800">Processing Payment</h2>

    <?php if (isset($response['ResponseCode']) && $response['ResponseCode'] === '0'): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-8 py-6 rounded-lg max-w-lg mx-auto">
            <h3 class="text-2xl font-bold mb-4">Payment Prompt Sent!</h3>
            <p class="text-lg mb-4">Check your phone (<?= htmlspecialchars($phone) ?>) for M-PESA prompt.</p>
            <p class="text-gray-700">Enter PIN to pay <strong>KSh <?= number_format($amount) ?></strong> for<br>
            <strong><?= htmlspecialchars($booking['title']) ?></strong></p>
            <p class="mt-6 text-sm text-gray-600">After payment, your ticket will appear in <a href="my-tickets.php" class="text-green-600 underline">My Tickets</a>.</p>
        </div>
    <?php else: ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-8 py-6 rounded-lg max-w-lg mx-auto">
            <h3 class="text-2xl font-bold mb-4">Payment Failed</h3>
            <p class="text-lg"><?= htmlspecialchars($response['errorMessage'] ?? 'Unknown error. Please try again.') ?></p>
            <a href="book.php?id=<?= $booking['event_id'] ?>" class="mt-6 inline-block bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700">
                Try Again
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
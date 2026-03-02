<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AKamba Festival</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gradient-to-b from-amber-800 via-orange-600 to-amber-900 text-white min-h-screen">

<nav class="bg-amber-900/80 backdrop-blur-md py-4 shadow-lg">
  <div class="container mx-auto px-6 flex justify-between items-center">
    <a href="index.php" class="text-3xl font-bold text-orange-400">AKAMBA</a>
    <div class="space-x-6">
      <a href="index.php" class="hover:text-orange-300">Home</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="booking.php" class="hover:text-orange-300">Book Now</a>
        <a href="logout.php" class="hover:text-orange-300">Logout</a>
      <?php else: ?>
        <a href="login.php" class="hover:text-orange-300">Login</a>
        <a href="register.php" class="hover:text-orange-300">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
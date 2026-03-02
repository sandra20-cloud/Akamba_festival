<?php
session_start();
require 'includes/db1.php';     // your PDO connection

// Fetch upcoming events
$stmt = $pdo->prepare("
    SELECT id, title, price, event_date, location, description 
    FROM events 
    WHERE event_date >= CURDATE() 
    ORDER BY event_date ASC 
    LIMIT 6
");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kambamba Festival – Celebrate Kamba Heritage</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(to bottom, #8B4513, #D2691E, #FF8C00);
      background-attachment: fixed;
      color: white;
      font-family: 'Segoe UI', system-ui, sans-serif;
    }
    .hero-overlay {
      background: linear-gradient(rgba(0,0,0,0.45), rgba(139,69,19,0.65));
    }
    .card {
      background: rgba(139,69,19,0.75);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255,165,0,0.3);
      transition: all 0.3s;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 30px rgba(0,0,0,0.4);
    }
    .btn-primary {
      background: linear-gradient(to right, #ff6200, #e55a00);
    }
    .btn-primary:hover {
      background: linear-gradient(to right, #e55a00, #cc4f00);
      transform: translateY(-2px);
    }
  </style>
</head>
<body class="min-h-screen">

  <!-- Navigation -->
  <nav class="bg-amber-900/80 backdrop-blur-md py-5 shadow-lg fixed w-full top-0 z-50">
    <div class="container mx-auto px-6 flex justify-between items-center">
      <a href="index.php" class="text-4xl font-extrabold text-orange-400 tracking-wide">KAMBAMBA</a>
      <div class="space-x-8 text-lg">
        <a href="index.php" class="hover:text-orange-300 transition">Home</a>
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="booking.php" class="hover:text-orange-300 transition">Book Now</a>
          <a href="my-bookings.php" class="hover:text-orange-300 transition">My Tickets</a>
          <a href="logout.php" class="hover:text-orange-300 transition">Logout</a>
        <?php else: ?>
          <a href="login.php" class="hover:text-orange-300 transition">Login</a>
          <a href="register.php" class="hover:text-orange-300 transition">Sign Up</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="relative min-h-screen flex items-center justify-center pt-24">
    <div class="absolute inset-0">
      <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
           alt="Savanna sunset" class="w-full h-full object-cover opacity-70"/>
      <div class="hero-overlay absolute inset-0"></div>
    </div>

    <div class="relative z-10 text-center px-6 max-w-5xl">
      <h1 class="text-6xl md:text-7xl font-extrabold mb-6 tracking-tight drop-shadow-2xl text-orange-300">
        KAMBAMBA FESTIVAL
      </h1>
      <p class="text-2xl md:text-3xl mb-10 text-amber-100 drop-shadow-lg">
        Celebrate Kamba Culture • Music • Dance • Food • Heritage
      </p>

      <div class="flex flex-col sm:flex-row gap-6 justify-center">
        <a href="booking.php" 
           class="btn-primary text-white font-bold text-xl px-12 py-6 rounded-full shadow-2xl transform hover:scale-105 transition-all duration-300">
          <i class="fas fa-ticket-alt mr-3"></i> Book Your Ticket Now
        </a>
        <?php if (!isset($_SESSION['user_id'])): ?>
          <a href="register.php" 
             class="bg-amber-800/70 hover:bg-amber-700/70 text-white font-bold text-xl px-12 py-6 rounded-full shadow-xl transition-all duration-300">
            Join Us Today
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Upcoming Events -->
  <section class="py-20 bg-black/30">
    <div class="container mx-auto px-6">
      <h2 class="text-5xl font-bold text-center mb-16 text-orange-400 drop-shadow-lg">
        Upcoming Events
      </h2>

      <?php if (empty($events)): ?>
        <p class="text-center text-xl text-amber-200">No upcoming events at the moment. Check back soon!</p>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
          <?php foreach ($events as $event): ?>
            <div class="card rounded-2xl overflow-hidden shadow-2xl">
              <div class="p-8">
                <h3 class="text-2xl font-bold mb-4 text-orange-300">
                  <?= htmlspecialchars($event['title']) ?>
                </h3>
                <div class="space-y-3 text-amber-100 mb-6">
                  <p><i class="fas fa-calendar-alt mr-2 text-orange-400"></i> 
                    <?= date('d M Y', strtotime($event['event_date'])) ?>
                  </p>
                  <p><i class="fas fa-map-marker-alt mr-2 text-orange-400"></i> 
                    <?= htmlspecialchars($event['location']) ?>
                  </p>
                  <p class="text-xl font-bold text-orange-400 mt-4">
                    KSh <?= number_format($event['price']) ?>
                  </p>
                </div>
                <a href="booking.php?event=<?= $event['id'] ?>" 
                   class="block w-full bg-gradient-to-r from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 text-white font-bold py-4 rounded-xl text-center transition-all">
                  Book Now
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-amber-950 py-12 text-center text-amber-300">
    <div class="container mx-auto px-6">
      <p class="text-lg">&copy; <?= date('Y') ?> Kambamba Festival. All rights reserved.</p>
      <div class="mt-4 space-x-6">
        <a href="#" class="hover:text-orange-300"><i class="fab fa-facebook-f text-2xl"></i></a>
        <a href="#" class="hover:text-orange-300"><i class="fab fa-instagram text-2xl"></i></a>
        <a href="#" class="hover:text-orange-300"><i class="fab fa-twitter text-2xl"></i></a>
      </div>
    </div>
  </footer>

</body>
</html>
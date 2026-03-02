<?php
// ... after successful DB insert ...

$successMessage = "Booking Confirmed! Your ticket for the selected event is now reserved. Complete payment via M-PESA if required.";

?>

<!-- In HTML part -->
<div class="container mx-auto px-6 py-20 text-center">
  <div class="max-w-2xl mx-auto bg-amber-900/40 backdrop-blur-lg p-12 rounded-3xl border border-amber-600/30 shadow-2xl">
    <i class="fas fa-check-circle text-8xl text-orange-400 mb-6 animate-bounce"></i>
    <h2 class="text-4xl font-bold text-orange-300 mb-4">Success!</h2>
    <p class="text-xl text-amber-100 mb-10"><?= htmlspecialchars($successMessage) ?></p>

    <!-- Success button -->
    <a href="my-bookings.php" 
       class="inline-flex items-center px-10 py-5 text-xl font-bold text-white uppercase tracking-wider 
              bg-gradient-to-r from-orange-500 to-amber-600 
              hover:from-orange-600 hover:to-amber-700 
              focus:outline-none focus:ring-4 focus:ring-orange-400/50 
              shadow-xl shadow-orange-600/50 
              rounded-full transition-all duration-300 transform hover:scale-105 active:scale-95">
      <i class="fas fa-ticket-alt mr-3"></i>
      View My Tickets
    </a>
  </div>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Akamba Festival - Booking</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(to bottom, #8B4513, #D2691E, #FF8C00);
      background-attachment: fixed;
      color: #fff;
      font-family: 'Segoe UI', system-ui, sans-serif;
    }
    .card {
      background: rgba(139, 69, 19, 0.75);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255, 165, 0, 0.3);
    }
    .btn-orange {
      background: #FF6200;
      transition: all 0.3s;
    }
    .btn-orange:hover {
      background: #E55A00;
      transform: translateY(-2px);
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

  <div class="card rounded-3xl shadow-2xl p-10 max-w-lg w-full relative overflow-hidden">

    <!-- Background overlay image/silhouette effect -->
    <div class="absolute inset-0 opacity-20 pointer-events-none">
      <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
           alt="Sunset savanna" class="w-full h-full object-cover opacity-40"/>
    </div>

    <div class="relative z-10 text-center">
      <!-- Header with silhouettes -->
      <div class="mb-8">
        <div class="text-5xl font-extrabold tracking-wide text-orange-400 drop-shadow-lg">
          AKAMBA
        </div>
        <div class="text-3xl font-bold text-amber-200 tracking-wider mt-1">
          FESTIVAL
        </div>
        <p class="text-amber-100 mt-2 text-lg">BOOKING FORM</p>
      </div>

      <form class="space-y-5">
        <div>
          <label class="block text-left text-amber-100 mb-1 font-medium">Attendees Name</label>
          <div class="relative">
            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-amber-300"></i>
            <input type="text" required class="w-full pl-12 pr-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white placeholder-amber-300 focus:outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-400/30"/>
          </div>
        </div>

        <div>
          <label class="block text-left text-amber-100 mb-1 font-medium">Event Type</label>
          <select required class="w-full px-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white focus:outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-400/30">
            <option value="" disabled selected>Select Event Type</option>
            <option>Main Festival Day</option>
            <option>Cultural Night</option>
            <option>VIP Experience</option>
            <option>Family Package</option>
          </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-left text-amber-100 mb-1 font-medium">Check-In Date</label>
            <input type="date" required class="w-full px-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white focus:outline-none focus:border-orange-400"/>
          </div>
          <div>
            <label class="block text-left text-amber-100 mb-1 font-medium">Check-Out Date</label>
            <input type="date" required class="w-full px-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white focus:outline-none focus:border-orange-400"/>
          </div>
        </div>

        <div>
          <label class="block text-left text-amber-100 mb-1 font-medium">Number of Tickets</label>
          <select required class="w-full px-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white focus:outline-none focus:border-orange-400">
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
            <option>5+</option>
          </select>
        </div>

        <div>
          <label class="block text-left text-amber-100 mb-1 font-medium">Contact Number</label>
          <div class="relative">
            <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-amber-300"></i>
            <input type="tel" placeholder="e.g. 2547XXXXXXXX" required class="w-full pl-12 pr-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white placeholder-amber-300 focus:outline-none focus:border-orange-400"/>
          </div>
        </div>

        <div>
          <label class="block text-left text-amber-100 mb-1 font-medium">Email Address</label>
          <div class="relative">
            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-amber-300"></i>
            <input type="email" required class="w-full pl-12 pr-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white placeholder-amber-300 focus:outline-none focus:border-orange-400"/>
          </div>
        </div>

        <div>
          <label class="block text-left text-amber-100 mb-1 font-medium">Special Requests</label>
          <textarea rows="3" class="w-full px-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white placeholder-amber-300 focus:outline-none focus:border-orange-400"></textarea>
        </div>

        <div class="flex gap-4 mt-8">
          <button type="submit" class="flex-1 btn-orange text-white font-bold py-4 rounded-xl shadow-lg">
            Book Now
          </button>
          <button type="button" class="flex-1 bg-amber-800/60 text-amber-100 font-bold py-4 rounded-xl hover:bg-amber-700/60 transition">
            Back
          </button>
        </div>
		<!-- Add this in <head> if not already using animate.css or Tailwind animate -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<!-- Button -->
<div class="text-center py-12">
  <button 
    class="inline-flex items-center gap-3 px-10 py-5 text-xl font-extrabold text-white uppercase tracking-wider 
           bg-gradient-to-br from-orange-500 via-amber-500 to-orange-600 
           hover:from-orange-600 hover:via-amber-600 hover:to-orange-700 
           focus:outline-none focus:ring-4 focus:ring-orange-400/60 focus:ring-offset-2 
           shadow-2xl shadow-orange-700/50 
           rounded-2xl transition-all duration-500 transform hover:scale-110 active:scale-95 
           animate__animated animate__pulse animate__infinite animate__slow"
  >
 
  
</div>
      </form>
    </div>
  </div>

</body>
</html>
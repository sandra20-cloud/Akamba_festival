<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Akamba Festival - Sign Up</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <style>
    /* Same style block as booking form above – copy it here or make a shared CSS file */
    body { background: linear-gradient(to bottom, #8B4513, #D2691E, #FF8C00); background-attachment: fixed; color: #fff; }
    .card { background: rgba(139, 69, 19, 0.75); backdrop-filter: blur(8px); border: 1px solid rgba(255,165,0,0.3); }
    .btn-orange { background: #FF6200; }
    .btn-orange:hover { background: #E55A00; transform: translateY(-2px); }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

  <div class="card rounded-3xl shadow-2xl p-10 max-w-md w-full relative">

    <div class="relative z-10 text-center">
      <div class="mb-8">
        <div class="text-5xl font-extrabold text-orange-400 drop-shadow-lg">AKAMBA</div>
        <div class="text-3xl font-bold text-amber-200 mt-1">FESTIVAL</div>
        <p class="text-amber-100 mt-3 text-xl">Create Your Account</p>
      </div>

      <form class="space-y-5">
        <div class="relative">
          <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-amber-300"></i>
          <input type="text" placeholder="Full Name" required class="w-full pl-12 pr-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white placeholder-amber-300 focus:outline-none focus:border-orange-400"/>
        </div>

        <div class="relative">
          <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-amber-300"></i>
          <input type="email" placeholder="Email Address" required class="w-full pl-12 pr-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white placeholder-amber-300 focus:outline-none focus:border-orange-400"/>
        </div>

        <div class="relative">
          <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-amber-300"></i>
          <input type="password" placeholder="Password" required class="w-full pl-12 pr-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white placeholder-amber-300 focus:outline-none focus:border-orange-400"/>
          <i class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-amber-300 cursor-pointer"></i>
        </div>

        <div class="relative">
          <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-amber-300"></i>
          <input type="password" placeholder="Confirm Password" required class="w-full pl-12 pr-4 py-3 bg-amber-900/40 border border-amber-600/50 rounded-xl text-white placeholder-amber-300 focus:outline-none focus:border-orange-400"/>
          <i class="fas fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-amber-300 cursor-pointer"></i>
        </div>

        <div class="flex items-center text-sm text-amber-200">
          <input type="checkbox" class="mr-2 accent-orange-500" required/>
          I agree to the <a href="#" class="text-orange-300 hover:underline">Terms</a> and <a href="#" class="text-orange-300 hover:underline">Privacy Policy</a>
        </div>

        <button type="submit" class="w-full btn-orange text-white font-bold py-4 rounded-xl shadow-lg mt-4">
          Sign Up
        </button>

      </form>
    </div>
  </div>

</body>
</html>


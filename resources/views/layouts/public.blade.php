<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gateway Coding Academy — Cheerful Spring Day in the Coding Lab</title>
  <meta name="description" content="Gateway Coding Academy: joyful, kid‑friendly coding lessons for beginners and junior developers. Learn Python, Web, Robotics, Game Dev, and more!" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- TailwindCSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            display: ['Baloo 2', 'system-ui', 'sans-serif'],
            sans: ['Inter', 'ui-sans-serif', 'system-ui']
          },
          colors: {
            skyBlue: '#4FC3F7',
            sunYellow: '#FFEB3B',
            freshGreen: '#81C784',
            coralPink: '#FF7043',
            brightPurple: '#BA68C8',
            deepNavy: '#1A237E'
          },
          boxShadow: {
            bubble: '0 8px 24px rgba(0,0,0,0.08)'
          },
          backgroundImage: {
            'hero-spring': 'linear-gradient(135deg, #a5e3ff 0%, #fff6a3 50%, #ffd1c2 100%)',
            'stripe-fun': 'repeating-linear-gradient(45deg, rgba(255,235,59,.15) 0 16px, rgba(79,195,247,.12) 16px 32px)'
          }
        }
      }
    }
  </script>

  <style>
    /* Fun floating bubbles in hero */
    .bubble { position:absolute; border-radius:9999px; opacity:.25; filter: blur(1px); }
    .bubble:nth-child(1){ width:120px;height:120px; left:6%; top:20%; background:#BA68C8; animation: float 10s ease-in-out infinite;}
    .bubble:nth-child(2){ width:80px;height:80px; left:14%; top:55%; background:#4FC3F7; animation: float 12s ease-in-out infinite 1s;}
    .bubble:nth-child(3){ width:140px;height:140px; right:8%; top:18%; background:#81C784; animation: float 11s ease-in-out infinite .5s;}
    .bubble:nth-child(4){ width:70px;height:70px; right:16%; top:60%; background:#FF7043; animation: float 13s ease-in-out infinite 1.2s;}
    @keyframes float { 0%,100%{ transform: translateY(0) } 50%{ transform: translateY(-18px) } }
  </style>
</head>
<body class="font-sans text-slate-800 bg-white">
   <header class="sticky top-0 z-40 backdrop-blur bg-white/80 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <!-- Brand -->
        <a href="/" class="flex items-center gap-3 group" aria-label="Gateway Coding Academy Home">
          <img src="https://gatewaycodingacademy.com/wp-content/uploads/2023/04/GCA-183x182.png" class="w-10 h-10 rounded-full ring-2 ring-sunYellow/70 group-hover:scale-105 transition" alt="Gateway Coding Academy logo" />
          <span class="font-display text-2xl leading-none tracking-tight text-deepNavy">Gateway <span class="text-brightPurple">Coding</span> <span class="text-freshGreen">Academy</span></span>
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-1" aria-label="Primary">
          <a href="/#programs" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Programs</a>
          <a href="/#why" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Why Us</a>
          <a href="/#resources" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Resources</a>
          <a href="/#blog" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Blog</a>
          <a href="/#about" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">About</a>
          <a href="/#contact" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Contact</a>
        </nav>

        <!-- Actions -->
        <div class="hidden md:flex items-center gap-3">
          <a href="/login" class="text-deepNavy/80 hover:text-deepNavy">Log in</a>
          <a href="/register" class="inline-flex items-center gap-2 bg-sunYellow text-slate-900 font-semibold px-4 py-2 rounded-2xl shadow-bubble hover:brightness-105 active:brightness-95">
            <span>✨ Join Now</span>
          </a>
        </div>

        <!-- Mobile menu button -->
        <button id="menuBtn" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-300 hover:bg-slate-50" aria-expanded="false" aria-controls="mobileNav" aria-label="Toggle navigation">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
      </div>
    </div>

    <!-- Mobile Nav -->
    <nav id="mobileNav" class="md:hidden max-h-0 overflow-hidden transition-[max-height] duration-300" aria-label="Mobile">
      <div class="px-4 pb-4 space-y-2">
        <a href="#programs" class="block px-4 py-3 rounded-xl hover:bg-skyBlue/10">Programs</a>
        <a href="#why" class="block px-4 py-3 rounded-xl hover:bg-skyBlue/10">Why Us</a>
        <a href="#resources" class="block px-4 py-3 rounded-xl hover:bg-skyBlue/10">Resources</a>
        <a href="#blog" class="block px-4 py-3 rounded-xl hover:bg-skyBlue/10">Blog</a>
        <a href="#about" class="block px-4 py-3 rounded-xl hover:bg-skyBlue/10">About</a>
        <a href="#contact" class="block px-4 py-3 rounded-xl hover:bg-skyBlue/10">Contact</a>
        <a href="#join" class="block text-center bg-sunYellow text-slate-900 font-semibold px-4 py-3 rounded-xl shadow-bubble">✨ Join Now</a>
      </div>
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer class="bg-slate-900 text-white text-center py-6">
    © {{ date('Y') }} Gateway Coding Academy. All rights reserved.
  </footer>
</body>
</html>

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
  <!-- Skip to content -->
  <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 bg-deepNavy text-white px-3 py-2 rounded-lg">Skip to content</a>

  <!-- Top Bar / Navigation -->
  <header class="sticky top-0 z-40 backdrop-blur bg-white/80 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <!-- Brand -->
        <a href="#" class="flex items-center gap-3 group" aria-label="Gateway Coding Academy Home">
          <img src="https://gatewaycodingacademy.com/wp-content/uploads/2023/04/GCA-183x182.png" class="w-10 h-10 rounded-full ring-2 ring-sunYellow/70 group-hover:scale-105 transition" alt="Gateway Coding Academy logo" />
          <span class="font-display text-2xl leading-none tracking-tight text-deepNavy">Gateway <span class="text-brightPurple">Coding</span> <span class="text-freshGreen">Academy</span></span>
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-1" aria-label="Primary">
          <a href="#programs" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Programs</a>
          <a href="#why" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Why Us</a>
          <a href="#resources" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Resources</a>
          <a href="#blog" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Blog</a>
          <a href="#about" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">About</a>
          <a href="#contact" class="px-4 py-2 rounded-xl hover:bg-skyBlue/15">Contact</a>
        </nav>

        <!-- Actions -->
        <div class="hidden md:flex items-center gap-3">
          <a href="#login" class="text-deepNavy/80 hover:text-deepNavy">Log in</a>
          <a href="#join" class="inline-flex items-center gap-2 bg-sunYellow text-slate-900 font-semibold px-4 py-2 rounded-2xl shadow-bubble hover:brightness-105 active:brightness-95">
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

  <!-- Hero -->
  <section class="relative bg-hero-spring pt-16 lg:pt-24 pb-16">
    <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 items-center gap-10">
      <div>
        <h1 class="font-display text-4xl sm:text-5xl leading-tight text-deepNavy drop-shadow-sm">
          Coding Made <span class="text-brightPurple">Fun</span> & <span class="text-freshGreen">Easy</span> for Kids & Beginners
        </h1>
        <p class="mt-4 text-lg text-slate-700 max-w-xl">
          Explore, build, and play with code in a joyful learning space. Our project‑based courses help kids and junior developers grow confidence while creating real apps, games, and robots.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
          <a href="#join" class="inline-flex items-center gap-2 bg-deepNavy text-white px-5 py-3 rounded-2xl shadow-bubble hover:brightness-110">
            <span>🌟 Get Started</span>
          </a>
          <a href="#programs" class="inline-flex items-center gap-2 ring-2 ring-deepNavy/15 text-deepNavy px-5 py-3 rounded-2xl hover:bg-white/60">
            <span>📚 View Programs</span>
          </a>
        </div>
        <div class="mt-6 flex items-center gap-4 text-sm text-slate-700">
          <div class="flex -space-x-2">
            <img class="w-8 h-8 rounded-full ring-2 ring-white" src="https://i.pravatar.cc/40?img=12" alt="Student avatar 1"/>
            <img class="w-8 h-8 rounded-full ring-2 ring-white" src="https://i.pravatar.cc/40?img=31" alt="Student avatar 2"/>
            <img class="w-8 h-8 rounded-full ring-2 ring-white" src="https://i.pravatar.cc/40?img=7" alt="Student avatar 3"/>
          </div>
          <span>Trusted by <strong>2,000+ learners</strong> & families</span>
        </div>
      </div>

      <div class="relative">
        <div class="bg-white/80 backdrop-blur rounded-3xl p-6 shadow-bubble border border-white/60">
          <div class="grid grid-cols-2 gap-4">
            <div class="rounded-2xl p-5 bg-skyBlue/20 border border-skyBlue/30">
              <div class="text-4xl">🤖</div>
              <p class="mt-2 font-semibold">Robotics</p>
              <p class="text-sm text-slate-700">Wire sensors, code motion, build bots.</p>
            </div>
            <div class="rounded-2xl p-5 bg-sunYellow/30 border border-sunYellow/40">
              <div class="text-4xl">🎮</div>
              <p class="mt-2 font-semibold">Game Dev</p>
              <p class="text-sm text-slate-700">Make 2D games & challenges.</p>
            </div>
            <div class="rounded-2xl p-5 bg-freshGreen/20 border border-freshGreen/30">
              <div class="text-4xl">🐍</div>
              <p class="mt-2 font-semibold">Python</p>
              <p class="text-sm text-slate-700">Beginner‑friendly projects.</p>
            </div>
            <div class="rounded-2xl p-5 bg-coralPink/20 border border-coralPink/30">
              <div class="text-4xl">🌐</div>
              <p class="mt-2 font-semibold">Web Dev</p>
              <p class="text-sm text-slate-700">HTML • CSS • JavaScript.</p>
            </div>
          </div>
        </div>
        <div class="absolute -bottom-6 -left-6 rotate-2 bg-white rounded-2xl shadow-bubble px-4 py-3 border border-slate-100">
          <p class="text-sm"><span class="font-semibold">Next cohort:</span> Oct 7 • Spots filling fast 🌱</p>
        </div>
      </div>
    </div>
  </section>

  <main id="main">
    <!-- Programs -->
    <!-- Programs -->


    {{-- <section id="programs" class="py-16 sm:py-20 bg-stripe-fun">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-6 flex-wrap">
          <div>
            <h2 class="font-display text-3xl sm:text-4xl text-deepNavy">Programs</h2>
            <p class="mt-2 text-slate-700 max-w-2xl">Hands‑on, project‑based learning for different ages and stages. Each path builds creativity, problem‑solving, and confidence.</p>
          </div>
          <a href="#join" class="inline-flex items-center gap-2 bg-brightPurple text-white px-4 py-2 rounded-2xl shadow-bubble hover:brightness-110">See Schedules →</a>
        </div>

        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Card -->
          <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition transform">
            <div class="text-4xl">🐍</div>
            <h3 class="mt-3 font-semibold text-xl">Python for Beginners</h3>
            <p class="mt-2 text-slate-700">Write your first programs, master variables, loops, and functions with playful mini‑projects.</p>
            <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
              <li>Age 9–14</li>
              <li>8 weeks • 2 hrs/week</li>
              <li>Capstone: Quiz Game</li>
            </ul>
            <a href="{{ url('/programs/python-for-beginners') }}" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
          </article>

          <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition transform">
            <div class="text-4xl">🌐</div>
            <h3 class="mt-3 font-semibold text-xl">Web Development Basics</h3>
            <p class="mt-2 text-slate-700">Design colorful pages and add interactivity using HTML, CSS, and JavaScript.</p>
            <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
              <li>Age 10–16</li>
              <li>8 weeks • 2 hrs/week</li>
              <li>Capstone: Personal Website</li>
            </ul>
            <a href="#join" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
          </article>

          <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition transform">
            <div class="text-4xl">🤖</div>
            <h3 class="mt-3 font-semibold text-xl">Robotics & Sensors</h3>
            <p class="mt-2 text-slate-700">Code motion, read sensors, and bring friendly robots to life.</p>
            <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
              <li>Age 9–15</li>
              <li>6 weeks • 2 hrs/week</li>
              <li>Capstone: Line‑Follower Bot</li>
            </ul>
            <a href="#join" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
          </article>

          <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition transform">
            <div class="text-4xl">🎮</div>
            <h3 class="mt-3 font-semibold text-xl">Game Development</h3>
            <p class="mt-2 text-slate-700">Build 2D arcade games and learn game loops, sprites, and scoring.</p>
            <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
              <li>Age 10–16</li>
              <li>8 weeks • 2 hrs/week</li>
              <li>Capstone: Platformer</li>
            </ul>
            <a href="#join" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
          </article>

          <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition transform">
            <div class="text-4xl">☁️</div>
            <h3 class="mt-3 font-semibold text-xl">Cloud & AI for Kids</h3>
            <p class="mt-2 text-slate-700">Explore AI basics, safe prompts, and deploy mini‑apps to the cloud.</p>
            <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
              <li>Age 11–16</li>
              <li>6 weeks • 2 hrs/week</li>
              <li>Capstone: Chatbot Helper</li>
            </ul>
            <a href="#join" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
          </article>

          <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition transform">
            <div class="text-4xl">🧩</div>
            <h3 class="mt-3 font-semibold text-xl">Coding Camps & Clubs</h3>
            <p class="mt-2 text-slate-700">Weekend sprints and after‑school clubs packed with puzzles and fun.</p>
            <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
              <li>Age 8–16</li>
              <li>1–2 day sprints</li>
              <li>Capstone: Team Challenge</li>
            </ul>
            <a href="#join" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
          </article>
        </div>
      </div>
    </section> --}}
<section id="programs" class="py-16 sm:py-20 bg-stripe-fun">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-6 flex-wrap">
      <div>
        <h2 class="font-display text-3xl sm:text-4xl text-deepNavy">Programs</h2>
        <p class="mt-2 text-slate-700 max-w-2xl">Hands-on, project-based learning for different ages and stages. Each path builds creativity, problem-solving, and confidence.</p>
      </div>
    </div>

    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      
      <!-- Python -->
      <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition">
        <div class="text-4xl">🐍</div>
        <h3 class="mt-3 font-semibold text-xl">Python for Beginners</h3>
        <p class="mt-2 text-slate-700">Write your first programs, master variables, loops, and functions with playful mini-projects.</p>
        <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
          <li>Age 9–14</li>
          <li>8 weeks • 2 hrs/week</li>
          <li>Capstone: Quiz Game</li>
        </ul>
        <a href="{{ url('/programs/python-for-beginners') }}" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
      </article>

      <!-- Web Dev -->
      <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition">
        <div class="text-4xl">🌐</div>
        <h3 class="mt-3 font-semibold text-xl">Web Development Basics</h3>
        <p class="mt-2 text-slate-700">Design colorful pages and add interactivity using HTML, CSS, and JavaScript.</p>
        <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
          <li>Age 10–16</li>
          <li>8 weeks • 2 hrs/week</li>
          <li>Capstone: Personal Website</li>
        </ul>
        <a href="{{ url('/programs/web-development-basics') }}" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
      </article>

      <!-- Robotics -->
      <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition">
        <div class="text-4xl">🤖</div>
        <h3 class="mt-3 font-semibold text-xl">Robotics & Sensors</h3>
        <p class="mt-2 text-slate-700">Code motion, read sensors, and bring friendly robots to life.</p>
        <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
          <li>Age 9–15</li>
          <li>6 weeks • 2 hrs/week</li>
          <li>Capstone: Line-Follower Bot</li>
        </ul>
        <a href="{{ url('/programs/robotics-and-sensors') }}" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
      </article>

      <!-- Game Dev -->
      <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition">
        <div class="text-4xl">🎮</div>
        <h3 class="mt-3 font-semibold text-xl">Game Development</h3>
        <p class="mt-2 text-slate-700">Build 2D arcade games and learn game loops, sprites, and scoring.</p>
        <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
          <li>Age 10–16</li>
          <li>8 weeks • 2 hrs/week</li>
          <li>Capstone: Platformer</li>
        </ul>
        <a href="{{ url('/programs/game-development') }}" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
      </article>

      <!-- Cloud & AI -->
      <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition">
        <div class="text-4xl">☁️</div>
        <h3 class="mt-3 font-semibold text-xl">Cloud & AI for Kids</h3>
        <p class="mt-2 text-slate-700">Explore AI basics, safe prompts, and deploy mini-apps to the cloud.</p>
        <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
          <li>Age 11–16</li>
          <li>6 weeks • 2 hrs/week</li>
          <li>Capstone: Chatbot Helper</li>
        </ul>
        <a href="{{ url('/programs/cloud-and-ai-for-kids') }}" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
      </article>

      <!-- Camps & Clubs -->
      <article class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-bubble hover:-translate-y-1 transition">
        <div class="text-4xl">🧩</div>
        <h3 class="mt-3 font-semibold text-xl">Coding Camps & Clubs</h3>
        <p class="mt-2 text-slate-700">Weekend sprints and after-school clubs packed with puzzles and fun.</p>
        <ul class="mt-3 text-sm text-slate-600 list-disc pl-5 space-y-1">
          <li>Age 8–16</li>
          <li>1–2 day sprints</li>
          <li>Capstone: Team Challenge</li>
        </ul>
        <a href="{{ url('/programs/coding-camps-and-clubs') }}" class="mt-4 inline-flex items-center gap-2 text-deepNavy font-semibold">Enroll →</a>
      </article>

    </div>
  </div>
</section>

    <!-- Why Us -->
    <section id="why" class="py-16 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-3xl sm:text-4xl text-deepNavy">Why Gateway?</h2>
        <p class="mt-2 text-slate-700 max-w-2xl">Friendly experts. Project‑first learning. A colorful path from curiosity to confidence.</p>

        <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-5 gap-6">
          <div class="rounded-3xl border border-slate-100 p-6 bg-white shadow-bubble">
            <div class="text-3xl">✅</div>
            <p class="mt-3 font-semibold">Friendly Experts</p>
            <p class="text-sm text-slate-700">Coaches who make coding feel welcoming and exciting.</p>
          </div>
          <div class="rounded-3xl border border-slate-100 p-6 bg-white shadow-bubble">
            <div class="text-3xl">🎉</div>
            <p class="mt-3 font-semibold">Joyful & Hands‑On</p>
            <p class="text-sm text-slate-700">Every session includes mini builds and playful wins.</p>
          </div>
          <div class="rounded-3xl border border-slate-100 p-6 bg-white shadow-bubble">
            <div class="text-3xl">🏆</div>
            <p class="mt-3 font-semibold">Project‑Based</p>
            <p class="text-sm text-slate-700">Ship portfolio pieces kids are proud to share.</p>
          </div>
          <div class="rounded-3xl border border-slate-100 p-6 bg-white shadow-bubble">
            <div class="text-3xl">🧠</div>
            <p class="mt-3 font-semibold">Real Skills</p>
            <p class="text-sm text-slate-700">Problem‑solving, collaboration, and creativity.</p>
          </div>
          <div class="rounded-3xl border border-slate-100 p-6 bg-white shadow-bubble">
            <div class="text-3xl">🌍</div>
            <p class="mt-3 font-semibold">Community</p>
            <p class="text-sm text-slate-700">Supportive peers and family‑friendly events.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Resources / Quick Links -->
    <section id="resources" class="py-16 sm:py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-6 flex-wrap">
          <div>
            <h2 class="font-display text-3xl sm:text-4xl text-deepNavy">Resources</h2>
            <p class="mt-2 text-slate-700 max-w-2xl">Cheat sheets, starter projects, and parent guides—bright, simple, and ready to use.</p>
          </div>
          <a href="#" class="inline-flex items-center gap-2 bg-freshGreen text-white px-4 py-2 rounded-2xl shadow-bubble hover:brightness-110">Browse All →</a>
        </div>
        <div class="mt-8 grid md:grid-cols-3 gap-6">
          <a href="#" class="block rounded-3xl p-6 bg-skyBlue/20 border border-skyBlue/30 shadow-bubble hover:-translate-y-1 transition">
            <h3 class="font-semibold">HTML/CSS Starter Pack</h3>
            <p class="text-sm text-slate-700 mt-1">Ready‑to‑edit templates & tips.</p>
          </a>
          <a href="#" class="block rounded-3xl p-6 bg-sunYellow/30 border border-sunYellow/40 shadow-bubble hover:-translate-y-1 transition">
            <h3 class="font-semibold">Python Mini‑Projects</h3>
            <p class="text-sm text-slate-700 mt-1">10 fun builds for absolute beginners.</p>
          </a>
          <a href="#" class="block rounded-3xl p-6 bg-coralPink/20 border border-coralPink/30 shadow-bubble hover:-translate-y-1 transition">
            <h3 class="font-semibold">Parent Guide: Getting Started</h3>
            <p class="text-sm text-slate-700 mt-1">How to support your child’s coding journey.</p>
          </a>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 sm:py-20 bg-stripe-fun">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-3xl sm:text-4xl text-deepNavy">High‑Fives from Families</h2>
        <div class="mt-8 grid md:grid-cols-3 gap-6">
          <figure class="rounded-3xl bg-white p-6 border border-slate-100 shadow-bubble">
            <blockquote class="text-slate-800">“My daughter built her first website in two weeks. She’s so proud!”</blockquote>
            <figcaption class="mt-3 text-sm text-slate-600">— Parent of 11‑year‑old</figcaption>
          </figure>
          <figure class="rounded-3xl bg-white p-6 border border-slate-100 shadow-bubble">
            <blockquote class="text-slate-800">“The coaches are kind and patient. Coding finally clicked.”</blockquote>
            <figcaption class="mt-3 text-sm text-slate-600">— Parent of 9‑year‑old</figcaption>
          </figure>
          <figure class="rounded-3xl bg-white p-6 border border-slate-100 shadow-bubble">
            <blockquote class="text-slate-800">“I made a game my friends love! Next up: robots.”</blockquote>
            <figcaption class="mt-3 text-sm text-slate-600">— Student, age 13</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- Blog Preview -->
    <section id="blog" class="py-16 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-6 flex-wrap">
          <div>
            <h2 class="font-display text-3xl sm:text-4xl text-deepNavy">From the Blog</h2>
            <p class="mt-2 text-slate-700 max-w-2xl">Tips for beginners, fun challenges, and behind‑the‑scenes from our lab.</p>
          </div>
          <a href="#" class="inline-flex items-center gap-2 bg-deepNavy text-white px-4 py-2 rounded-2xl shadow-bubble hover:brightness-110">Read More →</a>
        </div>
        <div class="mt-8 grid md:grid-cols-3 gap-6">
          <article class="rounded-3xl border border-slate-100 bg-white overflow-hidden shadow-bubble">
            <div class="h-40 bg-gradient-to-br from-skyBlue/60 to-brightPurple/60"></div>
            <div class="p-6">
              <h3 class="font-semibold">5 Games that Teach Logic</h3>
              <p class="text-sm text-slate-700 mt-1">Playful activities that build real problem‑solving skills.</p>
              <a href="#" class="inline-block mt-3 font-semibold text-deepNavy">Read more…</a>
            </div>
          </article>
          <article class="rounded-3xl border border-slate-100 bg-white overflow-hidden shadow-bubble">
            <div class="h-40 bg-gradient-to-br from-sunYellow/60 to-freshGreen/60"></div>
            <div class="p-6">
              <h3 class="font-semibold">Beginner’s Guide to Python</h3>
              <p class="text-sm text-slate-700 mt-1">Our favorite first steps and mini‑projects.</p>
              <a href="#" class="inline-block mt-3 font-semibold text-deepNavy">Read more…</a>
            </div>
          </article>
          <article class="rounded-3xl border border-slate-100 bg-white overflow-hidden shadow-bubble">
            <div class="h-40 bg-gradient-to-br from-coralPink/60 to-skyBlue/60"></div>
            <div class="p-6">
              <h3 class="font-semibold">How We Teach Robotics Kindly</h3>
              <p class="text-sm text-slate-700 mt-1">Encouragement first, complexity next—our approach.</p>
              <a href="#" class="inline-block mt-3 font-semibold text-deepNavy">Read more…</a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Call to Action -->
    <section id="join" class="py-16 sm:py-20">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl p-8 sm:p-12 bg-gradient-to-r from-brightPurple to-skyBlue text-white shadow-bubble relative overflow-hidden">
          <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-white/10"></div>
          <h2 class="font-display text-3xl sm:text-4xl">Ready to start your coding adventure?</h2>
          <p class="mt-3 text-white/90">Join a friendly community where kids and beginners build real projects and confidence.</p>
          <div class="mt-6 flex flex-wrap gap-3">
            <a href="#contact" class="inline-flex items-center gap-2 bg-white text-deepNavy font-semibold px-5 py-3 rounded-2xl shadow-bubble">Talk to a Coach</a>
            <a href="#" class="inline-flex items-center gap-2 ring-2 ring-white/70 text-white px-5 py-3 rounded-2xl">See Class Calendar</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer id="contact" class="bg-deepNavy text-white pt-14 pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-4 gap-10">
      <div>
        <div class="flex items-center gap-3">
          <img src="https://gatewaycodingacademy.com/wp-content/uploads/2023/04/GCA-183x182.png" class="w-10 h-10 rounded-full ring-2 ring-sunYellow/70" alt="Gateway Coding Academy logo" />
          <span class="font-display text-2xl">Gateway Coding Academy</span>
        </div>
        <p class="mt-3 text-white/80">A cheerful spring day in the coding lab—every day. Learn by building with friendly experts.</p>
      </div>
      <nav aria-label="Footer" class="grid grid-cols-2 md:grid-cols-3 gap-6 md:col-span-2">
        <div>
          <p class="font-semibold">Explore</p>
          <ul class="mt-3 space-y-2 text-white/85">
            <li><a href="#programs" class="hover:underline">Programs</a></li>
            <li><a href="#resources" class="hover:underline">Resources</a></li>
            <li><a href="#blog" class="hover:underline">Blog</a></li>
          </ul>
        </div>
        <div>
          <p class="font-semibold">About</p>
          <ul class="mt-3 space-y-2 text-white/85">
            <li><a href="#about" class="hover:underline">Our Story</a></li>
            <li><a href="#" class="hover:underline">Coaches</a></li>
            <li><a href="#" class="hover:underline">Careers</a></li>
          </ul>
        </div>
        <div>
          <p class="font-semibold">Help</p>
          <ul class="mt-3 space-y-2 text-white/85">
            <li><a href="#contact" class="hover:underline">Contact</a></li>
            <li><a href="#" class="hover:underline">FAQs</a></li>
            <li><a href="#" class="hover:underline">Policies</a></li>
          </ul>
        </div>
      </nav>
      <div>
        <p class="font-semibold">Newsletter</p>
        <form class="mt-3 flex gap-2" onsubmit="event.preventDefault(); alert('🎉 Thanks for joining!');">
          <label class="sr-only" for="email">Email</label>
          <input id="email" type="email" required placeholder="you@example.com" class="flex-1 px-4 py-3 rounded-2xl text-slate-900 placeholder:text-slate-500" />
          <button class="bg-sunYellow text-slate-900 font-semibold px-4 py-3 rounded-2xl">Subscribe</button>
        </form>
        <div class="mt-4 flex items-center gap-3 text-white/85">
          <a href="#" aria-label="Instagram" class="hover:opacity-80">📸</a>
          <a href="#" aria-label="YouTube" class="hover:opacity-80">▶️</a>
          <a href="#" aria-label="X" class="hover:opacity-80">𝕏</a>
        </div>
      </div>
    </div>
    <div class="mt-10 border-t border-white/10 pt-4 text-center text-white/70 text-sm">© <span id="year"></span> Gateway Coding Academy. All rights reserved.</div>
  </footer>

  <!-- Tiny JS for mobile nav & year -->
  <script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileNav = document.getElementById('mobileNav');
    menuBtn?.addEventListener('click', () => {
      const open = mobileNav.style.maxHeight && mobileNav.style.maxHeight !== '0px';
      mobileNav.style.maxHeight = open ? '0px' : mobileNav.scrollHeight + 'px';
      menuBtn.setAttribute('aria-expanded', String(!open));
    });
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>

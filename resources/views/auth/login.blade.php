<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kirish</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
  <!-- background -->
  <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute -top-32 left-1/2 h-[560px] w-[560px] -translate-x-1/2 rounded-full bg-indigo-500/20 blur-3xl"></div>
    <div class="absolute -bottom-40 right-0 h-[520px] w-[520px] rounded-full bg-cyan-500/15 blur-3xl"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(255,255,255,0.07),transparent_45%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(99,102,241,0.06),transparent_55%)]"></div>
  </div>

  <main class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md">
      <!-- brand -->
        <div class="mb-7 text-center">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs text-slate-300 ring-1 ring-white/10">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
            Kirish
        </div>
        <h1 class="mt-3 text-2xl font-bold tracking-tight">MyPlatform</h1>
        <p class="mt-2 text-sm text-slate-300">Davom etish uchun platformani tanlang</p>
        </div>


      <!-- card -->
      <div class="relative overflow-hidden rounded-3xl bg-white/[0.055] p-8 ring-1 ring-white/10 shadow-2xl shadow-black/40 backdrop-blur">
        <!-- subtle border glow -->
        <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-white/10"></div>
        <div class="pointer-events-none absolute -top-24 -left-24 h-56 w-56 rounded-full bg-indigo-500/10 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -right-28 h-72 w-72 rounded-full bg-cyan-500/10 blur-2xl"></div>

        <div class="relative text-center">
          <h1 class="text-2xl font-bold tracking-tight">Tizimga kirish</h1>
          <p class="mt-2 text-sm text-slate-300">
            Davom etish uchun platformani tanlang
          </p>
        </div>

        <div class="relative mt-8 space-y-3">
          <!-- GOOGLE -->
          <form action="{{  route('google-redirect') }}" method="get" class="provider-form">
            <button type="submit"
              class="provider-btn group w-full inline-flex items-center justify-center gap-3 rounded-2xl bg-white px-5 py-3.5 text-sm font-semibold text-slate-950 ring-1 ring-white/10
                     transition duration-200 hover:-translate-y-0.5 hover:bg-slate-200 hover:shadow-lg hover:shadow-black/20
                     focus:outline-none focus:ring-2 focus:ring-white/30 active:translate-y-0">
              <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#FFC107"
                  d="M43.611 20.083H42V20H24v8h11.303C33.781 32.657 29.245 36 24 36c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.957 3.043l5.657-5.657C34.671 6.053 29.575 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z" />
                <path fill="#FF3D00"
                  d="M6.306 14.691l6.571 4.819C14.655 16.108 18.961 12 24 12c3.059 0 5.842 1.154 7.957 3.043l5.657-5.657C34.671 6.053 29.575 4 24 4 16.318 4 9.656 8.337 6.306 14.691z" />
                <path fill="#4CAF50"
                  d="M24 44c5.467 0 10.463-2.003 14.195-5.273l-6.554-5.539C29.56 34.73 26.876 36 24 36c-5.223 0-9.744-3.326-11.266-7.972l-6.521 5.025C9.505 39.556 16.227 44 24 44z" />
                <path fill="#1976D2"
                  d="M43.611 20.083H42V20H24v8h11.303c-.721 2.037-2.13 3.753-3.962 5.188l.003-.002 6.554 5.539C36.535 40.027 44 35 44 24c0-1.341-.138-2.65-.389-3.917z" />
              </svg>
              <span class="inline-flex items-center gap-2">
                Google orqali kirish
                <span class="text-xs font-semibold text-slate-600/80 group-hover:text-slate-700">→</span>
              </span>
            </button>
          </form>

          <!-- GITHUB -->
          <form action="{{  route('github-redirect') }}" method="get" class="provider-form">
            <button type="submit"
              class="provider-btn group w-full inline-flex items-center justify-center gap-3 rounded-2xl bg-slate-900/70 px-5 py-3.5 text-sm font-semibold text-white ring-1 ring-white/10
                     transition duration-200 hover:-translate-y-0.5 hover:bg-slate-900 hover:shadow-lg hover:shadow-black/25
                     focus:outline-none focus:ring-2 focus:ring-white/25 active:translate-y-0">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path
                  d="M12 .5C5.73.5.5 5.74.5 12.02c0 5.11 3.29 9.44 7.86 10.97.57.1.78-.25.78-.55
                  0-.27-.01-1-.02-1.97-3.2.7-3.88-1.55-3.88-1.55-.52-1.33-1.27-1.68-1.27-1.68
                  -1.04-.71.08-.7.08-.7 1.15.08 1.75 1.18 1.75 1.18
                  1.02 1.75 2.67 1.25 3.32.96.1-.74.4-1.25.72-1.54
                  -2.55-.29-5.23-1.28-5.23-5.7
                  0-1.26.45-2.29 1.18-3.1
                  -.12-.29-.51-1.46.11-3.05
                  0 0 .97-.31 3.18 1.18
                  .92-.26 1.9-.39 2.88-.39
                  .98 0 1.97.13 2.88.39
                  2.2-1.49 3.17-1.18 3.17-1.18
                  .62 1.59.23 2.76.11 3.05
                  .73.81 1.18 1.84 1.18 3.1
                  0 4.43-2.69 5.4-5.25 5.68
                  .41.36.77 1.08.77 2.18
                  0 1.57-.01 2.83-.01 3.22
                  0 .3.2.66.79.55
                  4.56-1.53 7.84-5.86 7.84-10.97
                  C23.5 5.74 18.27.5 12 .5z" />
              </svg>
              <span class="inline-flex items-center gap-2">
                GitHub orqali kirish
                <span class="text-xs font-semibold text-slate-300/80 group-hover:text-slate-200">→</span>
              </span>
            </button>
          </form>

        <div class="relative mt-7 flex items-center gap-3">
          <div class="h-px flex-1 bg-white/10"></div>
          <div class="text-[11px] tracking-wide text-slate-400">yoki</div>
          <div class="h-px flex-1 bg-white/10"></div>
        </div>

        <div class="relative mt-6 flex justify-center">
        <a href="{{  route('home') }}"
            class="group inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm text-slate-300
                    ring-1 ring-white/10 hover:text-white hover:bg-white/5
                    focus:outline-none focus:ring-2 focus:ring-white/25 transition">
            <span class="text-lg leading-none">←</span>
            <span>Asosiy sahifa</span>
        </a>
        </div>

        <p class="relative mt-6 text-center text-xs text-slate-400">
          Kirish orqali foydalanish shartlariga rozilik bildirasiz.
        </p>
      </div>
    </div>
  </main>

  <!-- Loading / prevent double submit -->
  <script>
    (function () {
      const forms = document.querySelectorAll(".provider-form");
      forms.forEach((form) => {
        form.addEventListener("submit", () => {
          const btn = form.querySelector("button[type='submit']");
          if (!btn) return;
          btn.disabled = true;
          btn.classList.add("opacity-80", "cursor-not-allowed");
          const label = btn.querySelector("span:not(.sr-only)");
          if (label) label.textContent = "Kutilmoqda...";
        });
      });
    })();
  </script>
</body>
</html>

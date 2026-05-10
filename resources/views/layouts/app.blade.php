<!DOCTYPE html>
<html>
<head>
    <title>Extracurricular SD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
         extend: {
            fontFamily: { sans: ['Instrument Sans', 'system-ui', 'sans-serif'] },
            colors: {
                brand: { emerald: '#277ccc', sky: '#0ea5e9' }
            }
            }
        }
        }
    </script>




</head>
<body class="bg-[#0a0f14] text-[#EDEDEC] min-h-screen">

<nav class="bg-[#0a0f14]/80 backdrop-blur border-b border-white/10">
    <div class="mx-auto max-w-6xl px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-[#22c55e] to-[#0ea5e9] opacity-90 shadow-[0px_0px_0px_1px_rgba(255,255,255,0.08)] flex items-center justify-center">
                <span class="text-white font-bold">ES</span>
            </div>
            <div>
                <div class="text-sm text-white/70">Extracurricular SD</div>
                <div class="text-base font-semibold">Kelola Peserta Ekskul</div>
            </div>
        </div>

        <a href="{{ route('students.index') }}"
            class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold bg-white/5 border border-white/10 hover:bg-white/10 transition">
            Kelola
        </a>
    </div>
</nav>

<div class="mx-auto max-w-6xl px-6 py-6">
    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-emerald-200 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
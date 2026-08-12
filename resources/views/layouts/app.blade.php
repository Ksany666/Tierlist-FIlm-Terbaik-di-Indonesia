<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Tierlist Film</title>
    <!-- Tailwind CSS & FontAwesome CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #141414;
            background-image: radial-gradient(#262626 1px, transparent 1px);
            background-size: 20px 20px;
            color: #ffffff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }
        .brutal-card {
            background-color: #1f1f1f;
            border: 3px solid #000000;
            box-shadow: 5px 5px 0px #E50914;
        }
        .brutal-btn {
            border: 2px solid #000000;
            box-shadow: 3px 3px 0px #000000;
        }
        .brutal-btn:hover {
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0px #000000;
        }
    </style>
</head>
<body class="min-h-screen">

    <!-- Header Navbar -->
    <nav class="bg-zinc-950 border-b-2 border-black px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-4 sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#E50914] text-white border-2 border-black rounded-xl flex items-center justify-center font-black shadow-[2px_2px_0px_#000]">
                <i class="fa-solid fa-film"></i>
            </div>
            <div>
                <h2 class="font-black text-white text-lg leading-tight uppercase tracking-wider">NETFLIX TIERLIST</h2>
                <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest">Dashboard Panel</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.links.index') }}" class="px-4 py-2 bg-zinc-800 text-white font-bold text-xs rounded-xl border-2 border-black hover:bg-zinc-700 transition">
                <i class="fa-solid fa-list mr-1"></i> Kelola Film
            </a>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-zinc-800 text-white font-bold text-xs rounded-xl border-2 border-black hover:bg-zinc-700 transition">
                <i class="fa-solid fa-chart-pie mr-1"></i> Dashboard
            </a>
            <a href="{{ url('/') }}" target="_blank" class="px-4 py-2 bg-[#E50914] text-white font-bold text-xs rounded-xl border-2 border-black shadow-[2px_2px_0px_#000] hover:bg-red-700 transition">
                Preview Tierlist <i class="fa-solid fa-external-link text-[10px] ml-1"></i>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-rose-200 text-rose-950 font-bold text-xs rounded-xl border-2 border-black hover:bg-rose-300 transition">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </nav>

    <main class="py-8">
        @yield('content')
    </main>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tierlist Film di Indonesia Terbaik Menurut Netflix</title>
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
            transition: all 0.2s ease-in-out;
        }
        .brutal-card:hover {
            transform: translate(-3px, -3px);
            box-shadow: 8px 8px 0px #E50914;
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
<body class="min-h-screen pb-16">

    <!-- Header Section -->
    <header class="w-full py-10 px-4 text-center">
        <div class="max-w-3xl mx-auto">
            <div class="w-20 h-20 bg-[#E50914] text-white border-4 border-black rounded-2xl mx-auto flex items-center justify-center mb-4 shadow-[4px_4px_0px_#000]">
                <i class="fa-solid fa-film text-3xl"></i>
            </div>
            <h1 class="text-3xl md:text-5xl font-black uppercase tracking-wider text-white mb-2">
                TOP 10 FILM INDONESIA
            </h1>
            <p class="text-zinc-400 font-semibold text-sm md:text-base">
                Rekomendasi Film Terbaik Menurut Netflix
            </p>
        </div>
    </header>

    <!-- Main Tierlist Grid -->
    <main class="max-w-3xl mx-auto px-4">
        <div class="space-y-4">
            @if(isset($links) && count($links) > 0)
                @foreach($links as $index => $item)
                    <div class="brutal-card rounded-2xl p-4 md:p-5 flex flex-col md:flex-row items-center justify-between gap-4">
                        
                        <!-- Left Info: Rank, Image/Icon, & Title -->
                        <div class="flex items-center gap-4 w-full md:w-auto">
                            <!-- Rank Badge -->
                            <div class="w-12 h-12 bg-[#E50914] text-white font-black text-xl rounded-xl border-2 border-black flex items-center justify-center shrink-0 shadow-[2px_2px_0px_#000]">
                                #{{ $index + 1 }}
                            </div>

                            <!-- Thumbnail Image / Default Icon -->
                            <div class="w-16 h-20 bg-zinc-800 border-2 border-black rounded-lg overflow-hidden shrink-0 flex items-center justify-center">
                                @if(!empty($item->image))
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fa-solid fa-clapperboard text-zinc-500 text-2xl"></i>
                                @endif
                            </div>

                            <!-- Movie Title & Info -->
                            <div class="overflow-hidden">
                                <h3 class="text-lg md:text-xl font-extrabold text-white truncate">
                                    {{ $item->title }}
                                </h3>
                                <p class="text-xs text-zinc-400 mt-1 flex items-center gap-2">
                                    <span class="text-amber-400"><i class="fa-solid fa-star"></i> Must Watch</span>
                                    <span>•</span>
                                    <span>{{ $item->clicks ?? 0 }}x ditonton</span>
                                </p>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="w-full md:w-auto shrink-0">
                            <a href="{{ route('public.click', $item->id ?? 1) }}" target="_blank" rel="noopener noreferrer" 
                               class="brutal-btn w-full md:w-auto bg-[#E50914] text-white font-bold py-2.5 px-6 rounded-xl flex items-center justify-center gap-2 transition-all">
                                <span>Tonton Sekarang</span>
                                <i class="fa-solid fa-play text-xs"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="brutal-card rounded-2xl p-8 text-center text-zinc-400">
                    <i class="fa-solid fa-video-slash text-4xl mb-3 text-[#E50914]"></i>
                    <p class="font-bold">Belum ada daftar film. Silakan isi melalui Admin Dashboard.</p>
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-16 text-center text-xs text-zinc-600">
        <p>&copy; {{ date('Y') }} Tierlist Film Indonesia Menurut Netflix.</p>
    </footer>

</body>
</html>
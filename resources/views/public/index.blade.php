<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Tierlist Film di Indonesia Terbaik Menurut Netflix</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #141414;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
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

<body class="bg-grid-pattern min-h-screen font-sans antialiased text-white pb-20">

    <main class="max-w-xl mx-auto pt-10 px-4 flex flex-col items-center relative">

        <!-- HEADER TIERLIST -->
        <div class="relative mb-4">
            <div class="w-20 h-20 rounded-2xl border-4 border-black shadow-[4px_4px_0px_0px_#E50914] bg-[#E50914] flex items-center justify-center">
                <i data-lucide="film" class="w-10 h-10 text-white stroke-[2.5]"></i>
            </div>
        </div>

        <h1 class="text-2xl md:text-3xl font-black mb-1 text-center tracking-wider uppercase text-white">
            FILM TERBAIK DI INDONESIA
        </h1>

        <p class="text-center text-xs font-bold mb-6 text-zinc-400">
            Rekomendasi Film Terbaik Pilihan <span class="text-[#E50914] font-black uppercase">Netflix</span>
        </p>

        <!-- INFO TIERLIST BUTTON -->
        <button onclick="openModal()" class="w-full relative group mb-6">
            <div class="absolute inset-0 bg-black rounded-2xl translate-y-1.5 translate-x-1.5"></div>
            <div class="relative w-full bg-[#E50914] border-2 border-black rounded-2xl py-3 px-4 flex items-center justify-center gap-2 transition-transform group-active:translate-y-1.5 group-active:translate-x-1.5 shadow-[2px_2px_0px_0px_#000]">
                <i data-lucide="clapperboard" class="w-5 h-5 text-white"></i>
                <span class="font-black text-white text-base uppercase tracking-wider">Info & Kriteria Rekomendasi</span>
            </div>
        </button>

        <!-- LIST CONTAINER (LANDSCAPE / PERSEGI PANJANG CARD) -->
        <div class="w-full space-y-6">

            @foreach ($links as $index => $link)
                <div class="brutal-card rounded-2xl overflow-hidden flex flex-col">
                    
                    <!-- LANDSCAPE IMAGE BANNER / POSTER FILM -->
                    <div class="relative w-full aspect-video bg-zinc-800 border-b-3 border-black overflow-hidden flex items-center justify-center">
                        @if ($link->image)
                            <img src="{{ asset('storage/' . $link->image) }}" alt="{{ $link->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="flex flex-col items-center gap-2 text-zinc-500">
                                <i data-lucide="image" class="w-12 h-12 stroke-[1.5]"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Poster Film</span>
                            </div>
                        @endif

                        <!-- RANK BADGE (Pojok Kiri Atas) -->
                        <div class="absolute top-3 left-3 bg-[#E50914] text-white border-2 border-black font-black text-sm px-3 py-1 rounded-xl shadow-[2px_2px_0px_0px_#000] flex items-center gap-1">
                            <span>RANK</span> #{{ $index + 1 }}
                        </div>
                    </div>

                    <!-- CARD BODY / DETAILS -->
                    <div class="p-4 md:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-zinc-900">
                        <div>
                            <h3 class="font-black text-white text-lg md:text-xl leading-snug">
                                {{ $link->title }}
                            </h3>
                            <div class="flex items-center gap-2 mt-1 text-xs text-zinc-400 font-bold">
                                <span class="text-amber-400 flex items-center gap-1">
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i> Must Watch
                                </span>
                                <span>•</span>
                                <span>{{ $link->clicks ?? 0 }}x Diklik</span>
                            </div>
                        </div>

                        <!-- ACTION BUTTON -->
                        <a href="{{ route('public.click', $link->id) }}" target="_blank" rel="noopener noreferrer"
                           class="brutal-btn w-full sm:w-auto bg-[#E50914] hover:bg-red-700 text-white font-black py-2.5 px-5 rounded-xl flex items-center justify-center gap-2 text-sm transition-all shrink-0">
                            <span>Tonton Trailer / Netflix</span>
                            <i data-lucide="play" class="w-4 h-4 fill-white"></i>
                        </a>
                    </div>

                </div>
            @endforeach

        </div>

        <!-- PAGINASI -->
        <div class="mt-8 w-full">
            {{ $links->links('vendor.pagination.custom-public') }}
        </div>

    </main>

    <!-- MODAL POPUP INFO -->
    <div id="contact-modal" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeModal()"></div>

        <div id="modal-content"
            class="absolute bottom-0 left-0 right-0 bg-zinc-900 border-t-4 border-black rounded-t-[2rem] p-6 max-w-md mx-auto h-auto max-h-[85vh] overflow-y-auto pb-10 flex flex-col shadow-[0px_-8px_0px_0px_#E50914] translate-y-full transition-transform duration-300 text-white">

            <div class="w-12 h-1.5 bg-zinc-700 rounded-full mx-auto mb-6 shrink-0"></div>

            <div class="text-center mb-6">
                <h2 class="text-xs font-extrabold text-[#E50914] uppercase tracking-widest">Tentang Tierlist</h2>
                <h3 class="text-2xl font-black text-white mt-1">10 Film Indonesia Netflix</h3>
                <p class="text-xs font-bold text-zinc-400 mt-1">Dikurasi Berdasarkan Rating & Popularitas</p>
            </div>

            <div class="bg-zinc-800 border-2 border-black rounded-2xl p-5 mb-6 space-y-4 shadow-[4px_4px_0px_0px_#E50914]">
                <div class="flex items-center gap-3 border-b-2 border-dashed border-zinc-700 pb-4">
                    <div class="p-2 bg-[#E50914] border-2 border-black rounded-lg text-white">
                        <i data-lucide="film" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <p class="font-extrabold text-xs text-zinc-400 uppercase">Platform Streaming</p>
                        <p class="font-black text-sm text-white">Netflix</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-b-2 border-dashed border-zinc-700 pb-4">
                    <div class="p-2 bg-amber-400 border-2 border-black rounded-lg text-black">
                        <i data-lucide="star" class="w-4 h-4 fill-black"></i>
                    </div>
                    <div>
                        <p class="font-extrabold text-xs text-zinc-400 uppercase">Kategori</p>
                        <p class="font-black text-sm text-white">Top Rated & Trending</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="p-2 bg-emerald-400 border-2 border-black rounded-lg text-black mt-1">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <p class="font-extrabold text-sm text-white">Pembaruan Data</p>
                        <p class="font-extrabold text-xs text-zinc-400 mt-0.5">Dikelola langsung secara dinamis melalui Admin Panel</p>
                    </div>
                </div>
            </div>

            <div class="bg-zinc-800 border-2 border-black p-4 rounded-xl flex gap-3 mb-6 shadow-[2px_2px_0px_0px_#000]">
                <i data-lucide="info" class="w-5 h-5 shrink-0 mt-0.5 text-[#E50914]"></i>
                <p class="text-[11px] font-bold text-zinc-300 leading-relaxed">
                    Setiap tombol tonton akan menghitung statistik klik secara otomatis sebelum mengarahkan ke link Netflix.
                </p>
            </div>

            <div class="mt-auto flex gap-3">
                <button onclick="closeModal()"
                    class="flex-1 bg-[#E50914] text-white font-black py-3.5 rounded-xl hover:bg-red-700 transition-colors border-2 border-black shadow-[3px_3px_0px_0px_#000]">
                    Tutup Info
                </button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const modal = document.getElementById('contact-modal');
        const modalContent = document.getElementById('modal-content');

        function openModal() {
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modalContent.classList.remove('translate-y-full');
            });
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('opacity-0');
            modalContent.classList.add('translate-y-full');

            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }
    </script>
</body>

</html>
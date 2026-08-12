@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4">

    <!-- Header Box -->
    <div class="brutal-card rounded-2xl p-6 mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-white uppercase tracking-wider">Dashboard Analytics</h1>
            <p class="text-xs text-zinc-400 font-semibold mt-1">Ringkasan performa dan statistik tayangan Tierlist Film Anda.</p>
        </div>
        <a href="{{ route('admin.links.index') }}" class="brutal-btn bg-[#E50914] text-white font-bold px-5 py-2.5 rounded-xl transition shrink-0 flex items-center gap-2">
            <i class="fa-solid fa-list"></i>
            <span>Kelola Daftar Film</span>
        </a>
    </div>

    <!-- 3 Stat Cards Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        
        <!-- Total Film -->
        <div class="bg-[#bfdbfe] border-3 border-black rounded-2xl p-5 shadow-[5px_5px_0px_#000] text-black relative overflow-hidden">
            <p class="text-xs font-black uppercase tracking-wider text-black/70 mb-1">Total Film</p>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black">{{ $totalLinks ?? \App\Models\Link::count() }}</span>
                <span class="text-xs font-bold text-black/80">({{ $activeLinks ?? \App\Models\Link::where('is_active', true)->count() }} Aktif)</span>
            </div>
            <i class="fa-solid fa-film absolute -right-3 -bottom-3 text-6xl text-black/10"></i>
        </div>

        <!-- Total Klik Film -->
        <div class="bg-[#bbf7d0] border-3 border-black rounded-2xl p-5 shadow-[5px_5px_0px_#000] text-black relative overflow-hidden">
            <p class="text-xs font-black uppercase tracking-wider text-black/70 mb-1">Total Klik Film</p>
            <span class="text-3xl font-black">{{ $totalClicks ?? \App\Models\Link::sum('clicks') }}</span>
            <i class="fa-solid fa-arrow-pointer absolute -right-3 -bottom-3 text-6xl text-black/10"></i>
        </div>

        <!-- Film Terpopuler (Penanganan Otomatis Berdasarkan Klik Terbanyak) -->
        @php
            $popular = $mostPopularLink ?? \App\Models\Link::orderBy('clicks', 'desc')->first();
        @endphp

        <div class="bg-[#fef08a] border-3 border-black rounded-2xl p-5 shadow-[5px_5px_0px_#000] text-black relative overflow-hidden">
            <p class="text-xs font-black uppercase tracking-wider text-black/70 mb-1">Film Terpopuler</p>
            <h3 class="text-lg font-black truncate mb-2">
                {{ $popular ? $popular->title : '-' }}
            </h3>
            <span class="bg-black/10 border border-black/20 text-xs font-bold px-2.5 py-0.5 rounded-lg">
                {{ $popular ? $popular->clicks : 0 }} Klik
            </span>
            <i class="fa-solid fa-trophy absolute -right-3 -bottom-3 text-6xl text-black/10"></i>
        </div>

    </div>

    <!-- Charts Container -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Bar Chart -->
        <div class="bg-zinc-900 border-3 border-black rounded-2xl p-6 shadow-[5px_5px_0px_#000]">
            <h3 class="text-sm font-black text-white uppercase tracking-wider border-b-2 border-black pb-3 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-chart-column text-[#E50914]"></i>
                Perbandingan Klik (Top 5 Film)
            </h3>
            <div class="relative h-64">
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart -->
        <div class="bg-zinc-900 border-3 border-black rounded-2xl p-6 shadow-[5px_5px_0px_#000]">
            <h3 class="text-sm font-black text-white uppercase tracking-wider border-b-2 border-black pb-3 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-[#E50914]"></i>
                Distribusi Minat Audiens
            </h3>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="pieChart"></canvas>
            </div>
        </div>

    </div>

</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctxBar = document.getElementById('barChart');
        const ctxPie = document.getElementById('pieChart');

        @php
            $chartItems = isset($topLinks) ? $topLinks : \App\Models\Link::orderBy('clicks', 'desc')->take(5)->get();
            $titles = $chartItems->pluck('title')->toArray();
            $clicks = $chartItems->pluck('clicks')->toArray();
        @endphp

        const labels = {!! json_encode(!empty($titles) ? $titles : ['Belum Ada Data']) !!};
        const data = {!! json_encode(!empty($clicks) ? $clicks : [0]) !!};
        const colors = ['#bfdbfe', '#bbf7d0', '#fef08a', '#fecdd3', '#e9d5ff'];

        if (ctxBar) {
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Klik',
                        data: data,
                        backgroundColor: colors,
                        borderColor: '#000000',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#a1a1aa', font: { weight: 'bold', size: 10 } }, grid: { display: false } },
                        y: { ticks: { color: '#a1a1aa' }, grid: { color: '#27272a' }, beginAtZero: true }
                    }
                }
            });
        }

        if (ctxPie) {
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors,
                        borderColor: '#000000',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#ffffff', font: { weight: 'bold', size: 11 }, padding: 15 }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
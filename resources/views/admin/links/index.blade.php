@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <!-- Header Box -->
    <div class="brutal-card rounded-2xl p-6 mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-white uppercase">Kelola Daftar Film Tierlist</h1>
            <p class="text-xs text-zinc-400 font-semibold mt-1">Atur urutan dan tautan film rekomendasi Netflix pilihanmu.</p>
        </div>
        <a href="{{ route('admin.links.create') }}" class="brutal-btn bg-[#E50914] text-white font-bold px-5 py-2.5 rounded-xl transition shrink-0 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Film Baru
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-zinc-900 border-3 border-black rounded-2xl overflow-hidden shadow-[5px_5px_0px_#000]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-zinc-950 border-b-2 border-black text-zinc-300 uppercase text-xs">
                        <th class="p-4">Judul & Link Trailer/Netflix</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Total Klik</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-black text-sm text-white">
                    @forelse($links as $link)
                    <tr class="hover:bg-zinc-800/50">
                        <td class="p-4">
                            <div class="font-bold text-base text-white mb-0.5">{{ $link->title }}</div>
                            <a href="{{ $link->url }}" target="_blank" class="text-xs text-zinc-400 hover:text-[#E50914] truncate block max-w-md">{{ $link->url }}</a>
                        </td>
                        <td class="p-4">
                            @if($link->is_active)
                                <span class="bg-emerald-500/20 text-emerald-400 border border-emerald-500 font-bold text-xs px-3 py-1 rounded-full">Aktif</span>
                            @else
                                <span class="bg-rose-500/20 text-rose-400 border border-rose-500 font-bold text-xs px-3 py-1 rounded-full">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="p-4 font-bold">
                            <span class="bg-zinc-800 px-3 py-1 rounded-lg border border-zinc-700 text-xs">{{ $link->clicks }} Klik</span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.links.edit', $link->id) }}" class="brutal-btn bg-sky-400 text-black font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-sky-300 transition">Edit</a>
                                <form action="{{ route('admin.links.destroy', $link->id) }}" method="POST" onsubmit="return confirm('Hapus film ini dari tierlist?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="brutal-btn bg-rose-400 text-black font-bold px-3 py-1.5 rounded-lg text-xs hover:bg-rose-300 transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-zinc-500">
                            Belum ada film yang ditambahkan. Silakan klik tombol "Tambah Film Baru".
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
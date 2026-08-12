@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4">

    <!-- Header Box -->
    <div class="brutal-card rounded-2xl p-6 mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-white uppercase">Edit Film Tierlist</h1>
            <p class="text-xs text-zinc-400 font-semibold mt-1">Perbarui data film Indonesia dalam daftar Tierlist Netflix Anda.</p>
        </div>
        <a href="{{ route('admin.links.index') }}" class="brutal-btn bg-zinc-800 text-white font-bold px-4 py-2 rounded-xl transition text-xs shrink-0 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Form Card Container -->
    <div class="bg-zinc-900 border-3 border-black rounded-2xl p-6 md:p-8 shadow-[5px_5px_0px_#000]">
        <form action="{{ route('admin.links.update', $link->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Judul Film -->
            <div>
                <label class="block text-xs font-black text-zinc-300 uppercase tracking-wider mb-2">
                    Judul Film <span class="text-[#E50914]">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title', $link->title) }}" required placeholder="Contoh: The Last House / Agak Laen"
                    class="w-full bg-zinc-800 text-white font-bold placeholder-zinc-500 border-2 border-black rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#E50914]">
                @error('title')
                    <p class="text-rose-500 text-xs font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL Netflix / Trailer -->
            <div>
                <label class="block text-xs font-black text-zinc-300 uppercase tracking-wider mb-2">
                    URL Netflix / Trailer <span class="text-[#E50914]">*</span>
                </label>
                <input type="url" name="url" value="{{ old('url', $link->url) }}" required placeholder="https://www.netflix.com/title/..."
                    class="w-full bg-zinc-800 text-white font-bold placeholder-zinc-500 border-2 border-black rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#E50914]">
                @error('url')
                    <p class="text-rose-500 text-xs font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Poster Film Upload & Existing Preview -->
            <div>
                <label class="block text-xs font-black text-zinc-300 uppercase tracking-wider mb-2">
                    Poster Film <span class="text-zinc-500 font-normal">(Opsional)</span>
                </label>

                <!-- Gambar Saat Ini -->
                @if($link->image)
                    <div class="mb-3 p-3 bg-zinc-800 border-2 border-black rounded-xl inline-block">
                        <p class="text-[10px] font-black text-zinc-400 uppercase tracking-wider mb-2">Poster Saat Ini:</p>
                        <img src="{{ asset('storage/' . $link->image) }}" alt="Poster Saat Ini" class="w-24 h-32 object-cover rounded-lg border-2 border-black">
                    </div>
                @endif

                <!-- Upload Gambar Baru -->
                <div class="relative border-2 border-dashed border-zinc-700 rounded-xl p-6 bg-zinc-800/50 hover:bg-zinc-800 text-center transition cursor-pointer">
                    <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewImage(event)">
                    <div class="flex flex-col items-center justify-center gap-2">
                        <div class="w-12 h-12 bg-[#E50914] text-white border-2 border-black rounded-xl flex items-center justify-center shadow-[2px_2px_0px_#000]">
                            <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                        </div>
                        <p class="text-sm font-bold text-white mt-1">Ganti Poster (Klik atau seret gambar baru)</p>
                        <p class="text-xs text-zinc-400">Biarkan kosong jika tidak ingin mengubah poster</p>
                    </div>
                </div>

                <!-- Preview Gambar Baru -->
                <div id="image-preview-container" class="hidden mt-3">
                    <p class="text-xs font-bold text-zinc-400 mb-1">Preview Poster Baru:</p>
                    <img id="image-preview" src="#" alt="Preview Poster Baru" class="w-24 h-32 object-cover rounded-lg border-2 border-black">
                </div>
                @error('image')
                    <p class="text-rose-500 text-xs font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Aktif / Non-Aktif -->
            <div class="pt-2">
                <label class="block text-xs font-black text-zinc-300 uppercase tracking-wider mb-2">
                    Status Tampilan
                </label>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="is_active" value="1" {{ old('is_active', $link->is_active) == 1 ? 'checked' : '' }} class="w-4 h-4 accent-[#E50914]">
                        <span class="text-sm font-bold text-white">Aktif</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="is_active" value="0" {{ old('is_active', $link->is_active) == 0 ? 'checked' : '' }} class="w-4 h-4 accent-[#E50914]">
                        <span class="text-sm font-bold text-zinc-400">Non-Aktif</span>
                    </label>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="brutal-btn bg-[#E50914] hover:bg-red-700 text-white font-black px-6 py-3 rounded-xl transition flex items-center gap-2 text-sm">
                    <i class="fa-solid fa-arrows-rotate"></i> Update Film
                </button>
                <a href="{{ route('admin.links.index') }}" class="brutal-btn bg-zinc-800 text-zinc-300 hover:bg-zinc-700 font-bold px-6 py-3 rounded-xl transition text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>

<script>
    function previewImage(event) {
        const container = document.getElementById('image-preview-container');
        const image = document.getElementById('image-preview');
        const file = event.target.files[0];
        
        if (file) {
            image.src = URL.createObjectURL(file);
            container.classList.remove('hidden');
        }
    }
</script>
@endsection
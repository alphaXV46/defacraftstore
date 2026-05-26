@extends('layouts.admin')

@section('title', 'Edit Produk - Admin')

@section('content')
<div class="min-h-screen py-8 bg-slate-50/50 font-sans">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('admin.produk.index') }}" class="p-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-500 transition shadow-soft-sm">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 font-display flex items-center gap-2">
                    ✏️ Edit Produk
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">Ubah data produk yang sudah ada</p>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
            <div class="flex items-center gap-3 px-6 py-4 border-b border-amber-100 bg-amber-50/50">
                <x-heroicon-o-pencil-square class="w-5 h-5 text-amber-600" />
                <h2 class="font-display font-extrabold text-amber-800 text-sm tracking-tight">Update Data Produk</h2>
            </div>

            <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf
                @method('PATCH')

                {{-- Nama Produk --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama"
                           value="{{ old('nama', $produk->nama) }}"
                           required
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('nama') ? 'border-red-400 focus:border-red-500 focus:ring-red-500' : 'border-slate-200 focus:border-amber-500 focus:ring-amber-500' }} focus:outline-none focus:ring-1 transition-all text-slate-700 text-sm bg-slate-50/30">
                    @error('nama')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori_id" required
                            class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('kategori_id') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $produk->kategori_id) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga + Diskon (side by side) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Harga (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="harga"
                               value="{{ old('harga', $produk->harga) }}"
                               min="0" required
                               class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('harga') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30">
                        @error('harga')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stok"
                               value="{{ old('stok', $produk->stok) }}"
                               min="0" required
                               class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('stok') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30">
                        @error('stok')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi" rows="4" required
                              class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('deskripsi') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30 resize-none">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar Saat Ini --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Gambar Saat Ini</label>
                    <div class="flex items-center gap-3">
                        @if($produk->gambar && file_exists(public_path('images/produk/' . $produk->gambar)))
                            <img src="{{ asset('images/produk/' . $produk->gambar) }}"
                                 class="w-24 h-24 rounded-xl object-cover border border-slate-200 shadow-soft-sm" alt="{{ $produk->nama }}">
                        @else
                            <div class="w-24 h-24 rounded-xl bg-slate-100 flex flex-col items-center justify-center text-slate-400 gap-1">
                                <x-heroicon-o-cube class="w-8 h-8" />
                                <span class="text-[10px] font-medium">Belum ada</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Upload Gambar Baru --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Upload Gambar Baru <span class="font-normal text-slate-400">(Opsional)</span></label>
                    <input type="file" name="gambar" accept="image/*" onchange="previewImage(event)"
                           class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 transition">
                    <p class="text-[11px] text-slate-400 mt-1">Kosongkan jika tidak ingin mengubah. Format: JPG, PNG. Maks 2MB.</p>
                    @error('gambar')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                    {{-- Preview --}}
                    <div id="imagePreview" class="mt-3 hidden">
                        <p class="text-xs font-bold text-slate-500 mb-1.5">Preview Gambar Baru:</p>
                        <img id="preview" src="" class="w-32 h-32 rounded-xl object-cover border border-slate-200 shadow-soft-sm">
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-soft-sm border-0 cursor-pointer">
                        <x-heroicon-o-check class="w-4 h-4" /> Update Produk
                    </button>
                    <a href="{{ route('admin.produk.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-sm transition no-underline">
                        <x-heroicon-o-x-mark class="w-4 h-4" /> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const preview = document.getElementById('preview');
        const previewDiv = document.getElementById('imagePreview');
        preview.src = reader.result;
        previewDiv.classList.remove('hidden');
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endpush
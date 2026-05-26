@extends('layouts.admin')

@section('title', 'Tambah Produk - Admin')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
@endpush

@section('content')
<div class="min-h-screen py-8 bg-slate-50/50 font-sans" x-data="imageCropper()">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('admin.produk.index') }}" class="p-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-500 transition shadow-soft-sm">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 font-display flex items-center gap-2">
                    <x-heroicon-o-plus-circle class="w-7 h-7 text-amber-500" /> Tambah Produk Baru
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">Isi form di bawah ini untuk menambahkan produk</p>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
            <div class="flex items-center gap-3 px-6 py-4 border-b border-amber-100 bg-amber-50/50">
                <x-heroicon-o-cube class="w-5 h-5 text-amber-600" />
                <h2 class="font-display font-extrabold text-amber-800 text-sm tracking-tight">Data Produk Baru</h2>
            </div>

            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf

                {{-- Nama Produk --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama"
                           value="{{ old('nama') }}"
                           placeholder="Contoh: Boneka Beruang Lucu"
                           required
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('nama') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30">
                    @error('nama')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Kategori Produk <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori_id" required
                            class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('kategori_id') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30">
                        <option value="" selected disabled>-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-slate-400 mt-1">Kategori tidak ada? <a href="{{ route('admin.kategori.index') }}" target="_blank" class="text-amber-600 font-semibold hover:underline">Tambah di sini</a></p>
                </div>

                {{-- Harga + Harga Diskon (side by side) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Harga (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="harga"
                               value="{{ old('harga') }}"
                               placeholder="150000" min="0" required
                               class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('harga') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30">
                        @error('harga')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-slate-400 mt-1">Tanpa titik atau koma</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Harga Diskon (Rp) <span class="text-[10px] font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input type="number" name="harga_diskon"
                               value="{{ old('harga_diskon') }}"
                               placeholder="125000"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30">
                        <p class="text-[11px] text-slate-400 mt-1">Isi jika ingin tampilkan harga coret</p>
                    </div>
                </div>

                {{-- Stok + Status (side by side) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stok"
                               value="{{ old('stok', 0) }}"
                               placeholder="50" min="0" required
                               class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('stok') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30">
                        @error('stok')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status Publikasi</label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex-shrink-0">
                                <input type="checkbox" name="status" value="published" id="statusSwitch" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 rounded-full peer-checked:bg-amber-500 transition-colors duration-200"></div>
                                <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-200 peer-checked:translate-x-5"></div>
                            </div>
                            <span class="text-sm text-slate-600 font-medium">Langsung Terbitkan</span>
                        </label>
                        <p class="text-[11px] text-slate-400 mt-1">Jika dimatikan, masuk Draf</p>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi" rows="4" required
                              placeholder="Deskripsikan produk Anda..."
                              class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('deskripsi') ? 'border-red-400' : 'border-slate-200' }} focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 text-sm bg-slate-50/30 resize-none">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar + Cropper --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Gambar Produk</label>
                    <input type="file" name="gambar" id="gambarInput" accept="image/*" @change="handleFileSelect($event)"
                           class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 transition">
                    @error('gambar')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG. Maksimal 2MB</p>

                    <input type="hidden" name="cropped_image" id="cropped_image">

                    {{-- Preview --}}
                    <div id="imagePreview" class="mt-3 hidden">
                        <img id="preview" src="" class="w-32 h-32 rounded-xl object-cover border border-slate-200 shadow-soft-sm">
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-soft-sm border-0 cursor-pointer">
                        <x-heroicon-o-check class="w-4 h-4" /> Simpan Produk
                    </button>
                    <a href="{{ route('admin.produk.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-sm transition no-underline">
                        <x-heroicon-o-x-mark class="w-4 h-4" /> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Alpine.js Cropper Modal --}}
    <div x-show="cropperOpen" x-cloak
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-modal flex items-center justify-center p-4"
         @keydown.escape.window="closeCropper()"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="bg-white rounded-2xl shadow-soft-2xl w-full max-w-2xl overflow-hidden"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h5 class="font-display font-extrabold text-slate-800 text-base flex items-center gap-2">
                    <x-heroicon-o-scissors class="w-5 h-5 text-amber-500" /> Potong Gambar
                </h5>
                <button @click="closeCropper()" class="text-slate-400 hover:text-slate-600 transition border-0 bg-transparent text-xl cursor-pointer">✕</button>
            </div>
            <div class="p-4 bg-slate-50/30" style="max-height: 420px; overflow: hidden;">
                <img id="image-to-crop" style="display: block; max-width: 100%;">
            </div>
            <div class="flex items-center justify-end gap-2 px-6 py-4 border-t border-slate-100">
                <button type="button" @click="closeCropper()"
                        class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-sm transition border-0 cursor-pointer">
                    Batal
                </button>
                <button type="button" @click="cropAndSave()"
                        class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition border-0 cursor-pointer">
                    <x-heroicon-o-check class="w-4 h-4" /> Potong & Simpan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
function imageCropper() {
    return {
        cropperOpen: false,
        cropper: null,

        handleFileSelect(event) {
            const files = event.target.files;
            if (!files || files.length === 0) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.getElementById('image-to-crop');
                img.src = e.target.result;
                this.cropperOpen = true;

                this.$nextTick(() => {
                    if (this.cropper) {
                        this.cropper.destroy();
                        this.cropper = null;
                    }
                    this.cropper = new Cropper(img, {
                        aspectRatio: 1,
                        viewMode: 2,
                        autoCropArea: 1,
                    });
                });
            };
            reader.readAsDataURL(files[0]);
        },

        cropAndSave() {
            if (!this.cropper) return;
            const canvas = this.cropper.getCroppedCanvas({ width: 600, height: 600 });
            const base64 = canvas.toDataURL('image/jpeg');

            document.getElementById('cropped_image').value = base64;
            document.getElementById('preview').src = base64;
            document.getElementById('imagePreview').classList.remove('hidden');

            this.closeCropper();
        },

        closeCropper() {
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }
            if (!document.getElementById('cropped_image').value) {
                document.getElementById('gambarInput').value = '';
            }
            this.cropperOpen = false;
        }
    }
}
</script>
@endpush
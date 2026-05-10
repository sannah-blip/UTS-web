@extends('layouts.app')

@section('content')

<div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between mb-5">
    <h3 class="text-xl font-semibold">➕ Tambah Peserta</h3>

    <a href="{{ route('students.index') }}"
        class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold border border-white/10 bg-white/5 hover:bg-white/10 transition">
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-white/10 bg-white/5 shadow-sm">
    <div class="p-4 md:p-6">
        <form method="POST" action="{{ route('students.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <div>
                <label class="block text-sm text-white/70 mb-1">Nama</label>
                <input type="text" name="nama"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60"
                        placeholder="Nama" value="{{ old('nama') }}">
                @error('nama')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Kelas</label>
                <input type="text" name="kelas"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60"
                        placeholder="Kelas" value="{{ old('kelas') }}">
                @error('kelas')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Ekskul</label>
                <select name="ekskul"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60">
                    <option value="" selected disabled>Pilih Ekskul</option>
                    <option value="Pramuka" {{ old('ekskul') === 'Pramuka' ? 'selected' : '' }}>Pramuka</option>
                    <option value="Kesenian" {{ old('ekskul') === 'Kesenian' ? 'selected' : '' }}>Kesenian</option>
                    <option value="Olahraga" {{ old('ekskul') === 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                </select>
                @error('ekskul')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Hari Latihan</label>
                <input type="text" name="hari_latihan"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60"
                        placeholder="Contoh: Senin" value="{{ old('hari_latihan') }}">
                @error('hari_latihan')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Status Keaktifan</label>
                <select name="status_keaktifan"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60">
                    <option value="1" {{ old('status_keaktifan') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_keaktifan') === '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                @error('status_keaktifan')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row gap-2 sm:justify-end sm:items-end md:col-span-1">
                <a href="{{ route('students.index') }}"
                    class="rounded-xl px-4 py-2 text-sm font-semibold border border-white/10 bg-white/5 hover:bg-white/10 transition text-center">
                    Batal
                </a>

                <button class="rounded-xl px-4 py-2 text-sm font-semibold bg-gradient-to-r from-[#22c55e] to-[#0ea5e9] text-white hover:opacity-95 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
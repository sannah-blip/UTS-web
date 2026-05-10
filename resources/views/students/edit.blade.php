@extends('layouts.app')

@section('content')

<div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between mb-5">
    <h3 class="text-xl font-semibold">✏️ Edit Data</h3>

    <a href="{{ route('students.index') }}"
       class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold border border-white/10 bg-white/5 hover:bg-white/10 transition">
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-white/10 bg-white/5 shadow-sm">
    <div class="p-4 md:p-6">
        <form method="POST" action="{{ route('students.update', $student->id) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm text-white/70 mb-1">Nama</label>
                <input type="text" name="nama"
                       class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60"
                       value="{{ $student->nama }}">
                @error('nama')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Kelas</label>
                <input type="text" name="kelas"
                       class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60"
                       value="{{ $student->kelas }}">
                @error('kelas')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Ekskul</label>
                <select name="ekskul"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60">
                    <option value="Pramuka" {{ $student->ekskul === 'Pramuka' ? 'selected' : '' }}>Pramuka</option>
                    <option value="Kesenian" {{ $student->ekskul === 'Kesenian' ? 'selected' : '' }}>Kesenian</option>
                    <option value="Olahraga" {{ $student->ekskul === 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                </select>
                @error('ekskul')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Hari Latihan</label>
                <input type="text" name="hari_latihan"
                       class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60"
                       value="{{ $student->hari_latihan }}">
                @error('hari_latihan')
                    <div class="mt-1 text-xs text-rose-200">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Status Keaktifan</label>
                <select name="status_keaktifan"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60">
                    <option value="1" {{ $student->status_keaktifan ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$student->status_keaktifan ? 'selected' : '' }}>Tidak Aktif</option>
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
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

@endsection



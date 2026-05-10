@extends('layouts.app')

@section('content')

<div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between mb-5">
    <h3 class="m-0 text-xl font-semibold">
        Data Ekskul
    </h3>

    <a href="{{ route('students.create') }}"
        class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold bg-gradient-to-r from-[#22c55e] to-[#0ea5e9] text-white shadow-[0px_0px_30px_rgba(14,165,233,0.2)] hover:opacity-95 transition">
        + Tambah Peserta
    </a>
</div>

<div class="rounded-2xl border border-white/10 bg-white/5 shadow-sm mb-4">
    <div class="p-4 md:p-5">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-3 md:items-end">
            <div>
                <label class="block text-sm text-white/70 mb-1">Cari Nama</label>
                <input type="text" name="search"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60"
                        placeholder="Cari nama..." value="{{ request('search') }}">
            </div>

            <div>
                <label class="block text-sm text-white/70 mb-1">Ekskul</label>
                <select name="ekskul"
                        class="w-full rounded-xl border border-white/10 bg-[#0a0f14] text-[#EDEDEC] px-3 py-2 outline-none focus:border-[#0ea5e9]/60">
                    <option value="">Semua Ekskul</option>
                    <option value="Pramuka" {{ request('ekskul') === 'Pramuka' ? 'selected' : '' }}>Pramuka</option>
                    <option value="Kesenian" {{ request('ekskul') === 'Kesenian' ? 'selected' : '' }}>Kesenian</option>
                    <option value="Olahraga" {{ request('ekskul') === 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                </select>
            </div>

            <div class="flex flex-col md:flex-row gap-2 md:justify-end">
                <button class="rounded-xl px-4 py-2 text-sm font-semibold bg-[#2563eb] text-white hover:opacity-95 transition w-full md:w-auto">
                    Filter
                </button>
                <a href="{{ route('students.index') }}"
                    class="rounded-xl px-4 py-2 text-sm font-semibold border border-white/10 bg-white/5 hover:bg-white/10 transition w-full md:w-auto text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="rounded-2xl border border-white/10 bg-white/5 shadow-sm overflow-hidden">
    <div class="p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-white/5">
                    <tr class="text-left text-sm text-white/70">
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Ekskul</th>
                        <th class="px-4 py-3">Hari</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($students as $s)
                        <tr class="hover:bg-white/5">
                            <td class="px-4 py-3 font-semibold">{{ $s->nama }}</td>
                            <td class="px-4 py-3">{{ $s->kelas }}</td>
                            <td class="px-4 py-3">{{ $s->ekskul }}</td>
                            <td class="px-4 py-3">{{ $s->hari_latihan }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold border {{ $s->status_keaktifan ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-200' : 'border-white/15 bg-white/5 text-white/70' }}">
                                    {{ $s->status_keaktifan ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('students.edit', $s->id) }}"
                                        class="rounded-xl px-3 py-2 text-xs font-semibold border border-yellow-400/30 bg-yellow-400/10 text-yellow-200 hover:opacity-95 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('students.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-xl px-3 py-2 text-xs font-semibold border border-rose-500/30 bg-rose-500/10 text-rose-200 hover:opacity-95 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-white/60 py-10">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 md:p-5 border-t border-white/10">
            {{ $students->withQueryString()->links() }}
        </div>
    </div>
</div>

@endsection



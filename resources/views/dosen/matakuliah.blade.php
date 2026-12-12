@extends('layouts.app')

@section('title', 'Mata Kuliah | SIPERTA')
@section('heading', 'Mata Kuliah yang Diampu')

@section('content')
    <div class="grid lg:grid-cols-2 gap-5">
        @forelse ($items as $x)
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-[#1E56A0]">{{ $x->kode }}</p>
                        <h2 class="font-extrabold text-[#163172] text-lg mt-1">{{ $x->nama }}</h2>
                    </div>
                    <span class="rounded-full bg-[#D6E4F0] text-[#163172] px-3 py-1 text-xs font-bold">
                        {{ $x->asisten->count() }} asisten
                    </span>
                </div>

                <div class="border-t mt-5 pt-4">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-bold mb-3">
                        Asisten Praktikum Terlibat
                    </p>

                    @forelse ($x->asisten as $a)
                        <div class="flex items-center gap-3 py-2">
                            <div class="w-9 h-9 rounded-full bg-[#D6E4F0] text-[#163172] grid place-items-center font-bold">
                                {{ strtoupper(substr($a->nama, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold">{{ $a->nama }}</p>
                                <p class="text-xs text-slate-400">{{ $a->nim }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">
                            Belum ada asisten dengan pengajuan berstatus selesai.
                        </p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="lg:col-span-2 bg-white rounded-2xl border p-12 text-center text-slate-400">
                Belum ada mata kuliah yang ditautkan ke akun dosen ini.
            </div>
        @endforelse
    </div>
@endsection
@php
    $statusVal = $status ?? 'Belum diproses';
    $percent = match ($statusVal) {
        'Selesai' => 100,
        'Proses' => 55,
        'Dibatalkan' => 0,
        default => 15,
    };
    $barColor = match ($statusVal) {
        'Selesai' => 'bg-emerald-600',
        'Proses' => 'bg-[#1E56A0]',
        'Dibatalkan' => 'bg-red-500',
        default => 'bg-amber-500',
    };
    $trackColor = match ($statusVal) {
        'Selesai' => 'bg-emerald-100',
        'Proses' => 'bg-blue-100',
        'Dibatalkan' => 'bg-red-100',
        default => 'bg-amber-100',
    };
    $textColor = match ($statusVal) {
        'Selesai' => 'text-emerald-700',
        'Proses' => 'text-[#1E56A0]',
        'Dibatalkan' => 'text-red-600',
        default => 'text-amber-700',
    };
    $compact = $compact ?? false;
@endphp

@if($compact)
    <div class="flex items-center gap-2">
        <div class="w-24 {{ $trackColor }} rounded-full h-2 overflow-hidden">
            <div class="{{ $barColor }} h-2 rounded-full transition-all" @style="width: {{ $percent }}%"></div>
        </div>
        <span class="text-xs font-semibold {{ $textColor }}">{{ $percent }}%</span>
    </div>
@else
    <div>
        <div class="flex justify-between text-xs text-slate-500 mb-2">
            <span>Progress pengajuan</span>
            <b class="{{ $textColor }}">{{ $percent }}%</b>
        </div>
        <div class="h-2.5 rounded-full {{ $trackColor }} overflow-hidden">
            <div class="h-full {{ $barColor }} rounded-full transition-all" @style="width: {{ $percent }}%"></div>
        </div>
    </div>
@endif

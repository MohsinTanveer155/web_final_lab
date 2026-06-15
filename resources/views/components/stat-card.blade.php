<div {{ $attributes->merge(['class' => 'p-4 rounded-2xl shadow-lg bg-gradient-to-r from-indigo-500 via-violet-500 to-pink-500 text-white']) }}>
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs opacity-90">{{ $title ?? '' }}</div>
            <div class="mt-1 text-2xl font-extrabold">{{ $value ?? '—' }}</div>
            <div class="mt-1 text-sm opacity-80">{{ $subtitle ?? '' }}</div>
        </div>
        <div class="text-3xl opacity-90">{!! $icon ?? '' !!}</div>
    </div>
</div>

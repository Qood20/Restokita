@props(['light' => false, 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $light ? 'bg-[#FF5A0A]/15 text-[#F0CE3A] ring-1 ring-[#F0CE3A]/25' : 'bg-[#FF5A0A] text-white shadow-sm' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
            <path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/>
            <line x1="6" y1="17" x2="18" y2="17"/>
        </svg>
    </span>
    <span class="flex flex-col leading-tight">
        <span class="text-lg font-bold tracking-tight {{ $light ? 'text-[#FFF0CE]' : 'text-[#073D2B]' }}">resto kita</span>
        @if($subtitle)
            <span class="text-[11px] font-medium {{ $light ? 'text-[#FBE8BF]/75' : 'text-[#6B5E48]' }}">{{ $subtitle }}</span>
        @endif
    </span>
</div>

@php
    $tierClasses = match($tier ?? 'bagian') {
        'penasihat' => 'bg-amber-50 border-amber-200',
        'pimpinan'  => 'bg-teal-50 border-teal-200',
        'sekben'    => 'bg-emerald-50 border-emerald-200',
        default     => 'bg-white border-gray-200',
    };
    $roleColor = match($tier ?? 'bagian') {
        'penasihat' => 'text-amber-700',
        'pimpinan'  => 'text-teal-700',
        'sekben'    => 'text-emerald-700',
        default     => 'text-teal-700',
    };
    $ringColor = match($tier ?? 'bagian') {
        'penasihat' => 'ring-amber-200',
        'pimpinan'  => 'ring-teal-300',
        'sekben'    => 'ring-emerald-200',
        default     => 'ring-gray-200',
    };
    $sizeClass = ($size ?? 'md') === 'lg'
        ? 'w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28'
        : 'w-14 h-14 sm:w-20 sm:h-20 md:w-24 md:h-24';
@endphp

<div class="flex flex-col items-center text-center group w-full">
    <div class="{{ $sizeClass }} rounded-full overflow-hidden bg-gray-100 ring-2 sm:ring-4 {{ $ringColor }} shadow-sm mb-1.5 sm:mb-2.5 flex-shrink-0">
        <img src="{{ asset('assets/Pengurus/' . rawurlencode($foto)) }}"
             alt="{{ $nama }}"
             loading="lazy"
             class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-200">
    </div>
    <div class="px-1.5 py-1 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl border shadow-xs {{ $tierClasses }} w-full max-w-[140px] sm:max-w-[230px] md:max-w-[250px]">
        <p class="text-[8px] sm:text-[10px] md:text-[11px] font-bold uppercase tracking-wide leading-tight {{ $roleColor }}">
            {{ $jabatan }}
        </p>
        <p class="text-[10px] sm:text-xs md:text-sm font-bold text-gray-900 mt-0.5 leading-snug break-words">
            {{ $nama }}
        </p>
    </div>
</div>

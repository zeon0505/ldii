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
    $sizeClass = ($size ?? 'md') === 'lg' ? 'w-24 h-24 sm:w-28 sm:h-28' : 'w-20 h-20 sm:w-24 sm:h-24';
@endphp

<div class="flex flex-col items-center text-center group">
    <div class="{{ $sizeClass }} rounded-full overflow-hidden bg-gray-100 ring-4 {{ $ringColor }} shadow-sm mb-2.5 flex-shrink-0">
        <img src="{{ asset('assets/Pengurus/' . rawurlencode($foto)) }}"
             alt="{{ $nama }}"
             loading="lazy"
             class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-200">
    </div>
    <div class="px-3.5 py-2 rounded-xl border shadow-xs {{ $tierClasses }} max-w-[230px] sm:max-w-[250px]">
        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wide leading-tight {{ $roleColor }}">
            {{ $jabatan }}
        </p>
        <p class="text-xs sm:text-sm font-bold text-gray-900 mt-0.5 leading-snug">
            {{ $nama }}
        </p>
    </div>
</div>

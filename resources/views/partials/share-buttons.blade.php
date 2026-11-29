@php
    $shareUrl = $url ?? request()->url();
    $shareTitle = $title ?? config('app.name');
    $shareText = $shareTitle . ' - ' . $shareUrl;
@endphp

<div class="card p-5">
    <p class="text-gray-700 text-sm font-semibold mb-3">Bagikan ke Media Sosial</p>
    <div class="flex flex-wrap items-center gap-2.5">
        {{-- WhatsApp --}}
        <a href="https://wa.me/?text={{ urlencode($shareText) }}"
           target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors shadow-xs">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.109-1.344-5.141-4.484-5.297-4.688-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.313.391-.453.516-.156.141-.313.297-.141.594.172.297.766 1.266 1.656 2.047 1.141 1.016 2.109 1.328 2.406 1.484.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.719.813 2.016.953.297.156.484.219.563.344.078.125.078.734-.172 1.438z"/>
            </svg>
            <span>WhatsApp</span>
        </a>

        {{-- Facebook --}}
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
           target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-2 bg-[#1877F2] hover:bg-[#1465d8] text-white px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors shadow-xs">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/>
            </svg>
            <span>Facebook</span>
        </a>

        {{-- X / Twitter --}}
        <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}"
           target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-2 bg-gray-900 hover:bg-black text-white px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors shadow-xs">
            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg>
            <span>X</span>
        </a>

        {{-- Telegram --}}
        <a href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}"
           target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-2 bg-[#0088cc] hover:bg-[#0077b5] text-white px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors shadow-xs">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
            </svg>
            <span>Telegram</span>
        </a>

        {{-- Salin Link --}}
        <button type="button"
                onclick="copyShareLink(this, @js($shareUrl))"
                class="inline-flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            <span class="share-copy-label">Salin Link</span>
        </button>
    </div>
</div>

@once
@push('scripts')
<script>
    function copyShareLink(btn, url) {
        const label = btn.querySelector('.share-copy-label');
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(url).then(() => {
            const original = label.textContent;
            label.textContent = 'Tersalin!';
            setTimeout(() => { label.textContent = original; }, 2000);
        });
    }
</script>
@endpush
@endonce

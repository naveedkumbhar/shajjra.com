@php
    use App\Services\AncestorMemorialService;
    $identity = AncestorMemorialService::getMemorialIdentity($user);
    $stats = AncestorMemorialService::getTributeStats($user->id);
    $restingPlace = AncestorMemorialService::getRestingPlace($user);
    $recitations = config('memorials.recitations');

    // Lifespan format
    $lifespanYears = '';
    if ($user->yob && $user->yod) {
        $lifespanYears = $user->yob . '–' . $user->yod;
    } elseif ($user->dob && $user->dod) {
        $lifespanYears = \Carbon\Carbon::parse($user->dob)->format('Y') . '–' . \Carbon\Carbon::parse($user->dod)->format('Y');
    } elseif ($user->yod) {
        $lifespanYears = 'd. ' . $user->yod;
    } elseif ($user->dod) {
        $lifespanYears = 'd. ' . \Carbon\Carbon::parse($user->dod)->format('Y');
    }
@endphp

{{-- Pathway 2: Living Memorial Suite Widget --}}
<section id="living-memorial-card-{{ $user->id }}"
         class="my-8 overflow-hidden rounded-3xl border border-emerald-500/30 bg-gradient-to-b from-[#0e2c22] via-[#091f18] to-[#061510] p-6 sm:p-8 text-ivory-50 shadow-2xl relative"
         aria-labelledby="memorial-heading-{{ $user->id }}">

    {{-- Subtle Islamic geometric background watermark --}}
    <div class="pointer-events-none absolute inset-0 opacity-5"
         style="background-image: radial-gradient(#d4af37 1px, transparent 1px); background-size: 24px 24px;"></div>

    {{-- Islamic Dome & Crescent/Star Motif --}}
    <div class="relative mx-auto flex flex-col items-center justify-center text-center">
        <svg class="h-16 w-32 text-emerald-400/60" viewBox="0 0 120 60" fill="none" stroke="currentColor" stroke-width="1.2">
            <!-- Left arch -->
            <path d="M10 60 V 30 A 20 20 0 0 1 50 30 V 60" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" />
            <!-- Right arch -->
            <path d="M70 60 V 30 A 20 20 0 0 1 110 30 V 60" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" />
            <!-- Central pointed dome arch -->
            <path d="M35 60 V 28 C 35 15, 60 5, 60 2 C 60 5, 85 15, 85 28 V 60" stroke="#d4af37" stroke-width="1.6" stroke-linecap="round" />
            <!-- Star in circle inside central dome -->
            <circle cx="60" cy="22" r="8" stroke="#d4af37" stroke-width="1" />
            <polygon points="60,16 62,20 66,21 63,24 64,28 60,26 56,28 57,24 54,21 58,20" fill="#d4af37" />
        </svg>

        <p class="mt-3 text-[11px] font-sans font-semibold uppercase tracking-[0.28em] text-emerald-300/80">
            SHAJJRA • FAMILY MEMORIAL
        </p>

        <h3 id="memorial-heading-{{ $user->id }}"
            class="mt-2 font-serif text-2xl sm:text-3xl font-bold tracking-wide text-amber-200"
            dir="rtl" style="font-family: 'Amiri', 'Noto Nastaliq Urdu', serif;">
            {{ $identity['heading_ur'] }}
        </h3>

        <h4 class="mt-1 text-xl sm:text-2xl font-display font-semibold text-ivory-100 flex items-center justify-center gap-2">
            <span>{{ $user->name }}</span>
            <span class="text-sm font-serif text-amber-300/90 font-normal">{{ $identity['honorific'] }}</span>
        </h4>

        <p class="mt-1 font-serif text-xs sm:text-sm text-emerald-200/70">
            {{ $identity['heading_en'] }}
            @if ($lifespanYears)
                <span class="mx-1 text-amber-400/60">•</span>
                <span>{{ $lifespanYears }}</span>
            @endif
        </p>

        {{-- Sacred Prayer Callout --}}
        <div class="mt-4 max-w-lg rounded-2xl border border-emerald-500/20 bg-emerald-950/40 px-5 py-3 text-center backdrop-blur-sm shadow-inner">
            <p class="font-serif text-lg sm:text-xl font-bold text-amber-100 leading-relaxed" dir="rtl" style="font-family: 'Amiri', serif;">
                {{ $identity['arabic_prayer'] }}
            </p>
            <p class="mt-1 font-serif text-xs italic text-emerald-100/80">
                {{ $identity['english_prayer'] }}
            </p>
            @if ($restingPlace && $restingPlace->cemetery)
                <div class="mt-2 pt-2 border-t border-emerald-500/15 flex items-center justify-center gap-1.5 text-[11px] text-amber-300/90">
                    <span>📍</span>
                    <span>Resting place: <strong>{{ $restingPlace->cemetery->cemetery_name }}</strong>{{ $restingPlace->cemetery->city ? ', ' . $restingPlace->cemetery->city : '' }}</span>
                    @if ($restingPlace->cemetery->map_link)
                        <a href="{{ $restingPlace->cemetery->map_link }}" target="_blank" rel="noopener" class="underline text-emerald-300 hover:text-amber-200 ml-1">View Map</a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Horizontal Accent Divider --}}
    <div class="my-6 flex items-center justify-center gap-3">
        <div class="h-px w-24 bg-gradient-to-r from-transparent to-emerald-500/40"></div>
        <p class="text-xs font-serif uppercase tracking-widest text-emerald-300/75">
            Collective recitations recorded
        </p>
        <div class="h-px w-24 bg-gradient-to-l from-transparent to-emerald-500/40"></div>
    </div>

    {{-- 4 Counter Tiles (Mockup Image 0 Match) --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 max-w-xl mx-auto">
        {{-- Durood Sharif Tile --}}
        <div class="rounded-2xl border border-emerald-500/20 bg-[#12362b]/80 p-4 text-center transition-all duration-300 hover:border-amber-400/40 hover:bg-[#163f33]/90 shadow-lg">
            <div id="counter-durood-{{ $user->id }}" class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ivory-50">
                {{ number_format($stats['durood']) }}
            </div>
            <div class="mt-1 text-xs sm:text-sm font-serif font-medium text-emerald-200/80">
                Durood Sharif
            </div>
            <div class="text-[10px] text-amber-300/60 font-serif" dir="rtl">درود شریف</div>
        </div>

        {{-- Surah Al-Fatiha Tile --}}
        <div class="rounded-2xl border border-emerald-500/20 bg-[#12362b]/80 p-4 text-center transition-all duration-300 hover:border-amber-400/40 hover:bg-[#163f33]/90 shadow-lg">
            <div id="counter-fatiha-{{ $user->id }}" class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ivory-50">
                {{ number_format($stats['fatiha']) }}
            </div>
            <div class="mt-1 text-xs sm:text-sm font-serif font-medium text-emerald-200/80">
                Surah Al-Fatiha
            </div>
            <div class="text-[10px] text-amber-300/60 font-serif" dir="rtl">سورۃ الفاتحہ</div>
        </div>

        {{-- Surah Yaseen Tile --}}
        <div class="rounded-2xl border border-emerald-500/20 bg-[#12362b]/80 p-4 text-center transition-all duration-300 hover:border-amber-400/40 hover:bg-[#163f33]/90 shadow-lg">
            <div id="counter-yaseen-{{ $user->id }}" class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ivory-50">
                {{ number_format($stats['yaseen']) }}
            </div>
            <div class="mt-1 text-xs sm:text-sm font-serif font-medium text-emerald-200/80">
                Surah Yaseen
            </div>
            <div class="text-[10px] text-amber-300/60 font-serif" dir="rtl">سورۃ یٰس</div>
        </div>

        {{-- Dua Tile --}}
        <div class="rounded-2xl border border-emerald-500/20 bg-[#12362b]/80 p-4 text-center transition-all duration-300 hover:border-amber-400/40 hover:bg-[#163f33]/90 shadow-lg">
            <div id="counter-dua-{{ $user->id }}" class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ivory-50">
                {{ number_format($stats['dua']) }}
            </div>
            <div class="mt-1 text-xs sm:text-sm font-serif font-medium text-emerald-200/80">
                Dua
            </div>
            <div class="text-[10px] text-amber-300/60 font-serif" dir="rtl">دعائے مغفرت</div>
        </div>
    </div>

    {{-- Dedicate a recitation Controls (Image 0 Match) --}}
    <div class="mt-8 max-w-xl mx-auto">
        <h5 class="text-sm font-serif font-semibold text-ivory-100 mb-3 text-center sm:text-left">
            Dedicate a recitation
        </h5>
        <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
            <button type="button"
                    onclick="openMemorialReader('fatiha', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                    class="group relative inline-flex items-center justify-center rounded-full border border-emerald-500/40 bg-emerald-950/60 px-4 py-2.5 text-xs sm:text-sm font-medium text-ivory-100 hover:border-amber-400 hover:bg-emerald-900/80 hover:text-amber-200 transition-all duration-200 shadow-sm cursor-pointer">
                <span>Al-Fatiha</span>
                <span class="ml-1 text-[11px] text-amber-300/70 font-serif" dir="rtl">فاتحہ</span>
            </button>

            <button type="button"
                    onclick="openMemorialReader('durood', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                    class="group relative inline-flex items-center justify-center rounded-full border border-emerald-500/40 bg-emerald-950/60 px-4 py-2.5 text-xs sm:text-sm font-medium text-ivory-100 hover:border-amber-400 hover:bg-emerald-900/80 hover:text-amber-200 transition-all duration-200 shadow-sm cursor-pointer">
                <span>Durood Sharif</span>
                <span class="ml-1 text-[11px] text-amber-300/70 font-serif" dir="rtl">درود</span>
            </button>

            <button type="button"
                    onclick="openMemorialReader('yaseen', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                    class="group relative inline-flex items-center justify-center rounded-full border border-emerald-500/40 bg-emerald-950/60 px-4 py-2.5 text-xs sm:text-sm font-medium text-ivory-100 hover:border-amber-400 hover:bg-emerald-900/80 hover:text-amber-200 transition-all duration-200 shadow-sm cursor-pointer">
                <span>Surah Yaseen</span>
                <span class="ml-1 text-[11px] text-amber-300/70 font-serif" dir="rtl">یٰس</span>
            </button>

            <button type="button"
                    onclick="openMemorialReader('dua', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                    class="group relative inline-flex items-center justify-center rounded-full border border-emerald-500/40 bg-emerald-950/60 px-4 py-2.5 text-xs sm:text-sm font-medium text-ivory-100 hover:border-amber-400 hover:bg-emerald-900/80 hover:text-amber-200 transition-all duration-200 shadow-sm cursor-pointer">
                <span>Make Dua</span>
                <span class="ml-1 text-[11px] text-amber-300/70 font-serif" dir="rtl">دعا</span>
            </button>
        </div>
    </div>

    {{-- Auxiliary Actions: Family WhatsApp Invite, Download Card, Copy Link --}}
    <div class="mt-6 pt-5 border-t border-emerald-500/20 max-w-xl mx-auto flex flex-wrap items-center justify-center gap-2 sm:gap-3">
        <a id="memorial-whatsapp-link-{{ $user->id }}"
           href="https://api.whatsapp.com/send?text={{ rawurlencode('السلام علیکم، شجرہ پر ہمارے بزرگ ' . $user->name . ' کے ایصالِ ثواب کے لیے سورۃ الفاتحہ اور درود شریف پڑھ کر شامل ہوں: ' . request()->url()) }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600/30 border border-emerald-400/40 px-3.5 py-1.5 text-xs font-medium text-emerald-200 hover:bg-emerald-500 hover:text-navy-950 transition">
            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            <span>Invite Family (WhatsApp)</span>
        </a>

        <button type="button"
                onclick="generateMemorialCardCanvas('{{ addslashes($user->name) }}', '{{ $lifespanYears }}', '{{ addslashes($identity['arabic_prayer']) }}', '{{ addslashes($identity['english_prayer']) }}')"
                class="inline-flex items-center gap-1.5 rounded-full bg-emerald-950/60 border border-emerald-500/30 px-3.5 py-1.5 text-xs font-medium text-ivory-200 hover:border-amber-400 hover:text-amber-200 transition cursor-pointer">
            <svg class="h-3.5 w-3.5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            <span>Download Card</span>
        </button>

        <button type="button"
                onclick="copyMemorialLink()"
                id="memorial-copy-btn"
                class="inline-flex items-center gap-1.5 rounded-full bg-emerald-950/60 border border-emerald-500/30 px-3 py-1.5 text-xs font-medium text-ivory-200 hover:border-amber-400 hover:text-amber-200 transition cursor-pointer">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            <span id="copy-text-label">Copy Link</span>
        </button>
    </div>
</section>

{{-- Recitation Reader Modal with Authentic Arabic Text, Translations & Confirmation --}}
<div id="memorial-reader-modal"
     class="fixed inset-0 z-50 hidden flex items-center justify-center bg-navy-950/80 p-4 backdrop-blur-md"
     role="dialog" aria-modal="true" aria-labelledby="reader-modal-title">
    <div class="relative w-full max-w-lg rounded-3xl border-2 border-emerald-500/40 bg-gradient-to-b from-[#0f2e24] to-[#071712] p-6 text-ivory-50 shadow-2xl animate-scale-up max-h-[90vh] flex flex-col">
        {{-- Close button --}}
        <button type="button" onclick="closeMemorialReader()"
                class="absolute top-4 right-4 text-emerald-300 hover:text-amber-200 p-1 rounded-full hover:bg-emerald-900/50 transition"
                aria-label="Close dialog">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        {{-- Header --}}
        <div class="text-center pb-3 border-b border-emerald-500/20">
            <span class="inline-block text-2xl mb-1">📖</span>
            <h3 id="reader-modal-title" class="font-serif text-xl font-bold text-amber-200">
                Surah Al-Fatiha
            </h3>
            <p id="reader-ancestor-display" class="text-xs font-serif text-emerald-200/80">
                Dedicating for {{ $user->name }}
            </p>
        </div>

        {{-- Scrollable Text Area --}}
        <div class="my-4 overflow-y-auto pr-1 flex-1 space-y-4">
            {{-- Arabic Text with Tashkeel --}}
            <div id="reader-arabic-box"
                 class="rounded-2xl border border-amber-500/30 bg-emerald-950/60 p-4 text-center font-serif text-lg sm:text-xl leading-loose text-amber-100 select-text"
                 dir="rtl" style="font-family: 'Amiri', 'Traditional Arabic', serif;">
            </div>

            {{-- Urdu Translation --}}
            <div class="rounded-xl border border-emerald-500/20 bg-[#12362b]/50 p-3 text-right font-serif text-xs leading-relaxed text-emerald-100"
                 dir="rtl" style="font-family: 'Noto Nastaliq Urdu', serif;">
                <p class="font-bold text-amber-300 mb-1">اردو ترجمہ:</p>
                <div id="reader-urdu-translation"></div>
            </div>

            {{-- English Translation --}}
            <div class="rounded-xl border border-emerald-500/20 bg-[#12362b]/50 p-3 text-left font-serif text-xs leading-relaxed text-emerald-200/90">
                <p class="font-bold text-amber-300 mb-1">English Meaning:</p>
                <div id="reader-english-translation"></div>
            </div>
        </div>

        {{-- Feedback Alert banner --}}
        <div id="reader-success-banner" class="hidden mb-3 p-3 rounded-xl bg-emerald-600/30 border border-emerald-400 text-center text-xs text-amber-200">
            ✅ الحمد لله! آپ کی تلاوت کا ایصالِ ثواب کامیابی کے ساتھ درج کر دیا گیا ہے۔
        </div>

        {{-- Action buttons --}}
        <div class="pt-2 border-t border-emerald-500/20 flex flex-col gap-2">
            <button type="button"
                    id="reader-confirm-btn"
                    onclick="confirmRecitationCompletion()"
                    class="w-full py-3 px-4 rounded-full bg-gradient-to-r from-amber-400 via-amber-300 to-amber-500 text-navy-950 font-bold text-sm hover:brightness-110 active:scale-[0.98] transition shadow-lg flex items-center justify-center gap-2 cursor-pointer">
                <span>✓ I have completed this recitation • ایصالِ ثواب پیش کریں</span>
            </button>

            <button type="button" onclick="closeMemorialReader()"
                    class="w-full py-2 text-xs font-serif text-emerald-300 hover:text-ivory-100 transition">
                Close
            </button>
        </div>
    </div>
</div>

{{-- Hidden Canvas for Memorial Card Generation --}}
<canvas id="memorialCardCanvas" width="1080" height="1080" class="hidden"></canvas>

<script>
window.shajjraMemorialRegistry = @json($recitations);
window.currentActiveRecitation = null;
window.currentAncestorId = '{{ $user->id }}';

function openMemorialReader(type, ancestorId, ancestorName) {
    const data = window.shajjraMemorialRegistry[type];
    if (!data) return;

    window.currentActiveRecitation = type;
    window.currentAncestorId = ancestorId;

    document.getElementById('reader-modal-title').textContent = data.english_label + ' (' + data.urdu_label + ')';
    document.getElementById('reader-ancestor-display').textContent = 'Dedicated for: ' + ancestorName;
    document.getElementById('reader-arabic-box').innerHTML = data.arabic_text;
    document.getElementById('reader-urdu-translation').textContent = data.translation_ur;
    document.getElementById('reader-english-translation').textContent = data.translation_en;

    const banner = document.getElementById('reader-success-banner');
    banner.classList.add('hidden');

    const btn = document.getElementById('reader-confirm-btn');
    btn.disabled = false;
    btn.classList.remove('opacity-50', 'cursor-not-allowed');
    btn.innerHTML = '<span>✓ I have completed this recitation • ایصالِ ثواب پیش کریں</span>';

    document.getElementById('memorial-reader-modal').classList.remove('hidden');
}

function closeMemorialReader() {
    document.getElementById('memorial-reader-modal').classList.add('hidden');
}

function confirmRecitationCompletion() {
    if (!window.currentActiveRecitation || !window.currentAncestorId) return;

    if (navigator.vibrate) {
        navigator.vibrate(40);
    }

    const type = window.currentActiveRecitation;
    const ancestorId = window.currentAncestorId;
    const tile = document.getElementById('counter-' + type + '-' + ancestorId);
    if (tile) {
        let cur = parseInt((tile.textContent || '0').replace(/,/g, ''), 10) || 0;
        tile.textContent = (cur + 1).toLocaleString();
    }

    const btn = document.getElementById('reader-confirm-btn');
    btn.disabled = true;
    btn.classList.add('opacity-50', 'cursor-not-allowed');
    btn.innerHTML = '<span>⏳ Recording recitation...</span>';

    // Generate unique idempotency key
    const idempotencyKey = 'rec_' + ancestorId + '_' + type + '_' + Date.now() + '_' + Math.random().toString(36).substring(2, 9);
    const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

    fetch('{{ url("api/ancestors") }}/' + ancestorId + '/tributes', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            recitation_type: type,
            quantity: 1,
            idempotency_key: idempotencyKey
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success && data.stats) {
            // Update tile with authoritative count
            if (tile && data.stats[type] !== undefined) {
                tile.textContent = Number(data.stats[type]).toLocaleString();
            }
            // Update legacy badge if present on page
            const legacyBadge = document.getElementById('prayer-count-' + ancestorId);
            if (legacyBadge && data.stats.total !== undefined) {
                legacyBadge.textContent = Number(data.stats.total).toLocaleString();
            }

            document.getElementById('reader-success-banner').classList.remove('hidden');
            btn.innerHTML = '<span>✓ Alhamdulillah • جزاک اللہ خیراً</span>';
        }
    })
    .catch(() => {
        btn.innerHTML = '<span>Recorded locally • جزاک اللہ</span>';
    });
}

function copyMemorialLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        const label = document.getElementById('copy-text-label');
        if (label) {
            const original = label.textContent;
            label.textContent = 'Copied!';
            setTimeout(() => { label.textContent = original; }, 2000);
        }
    }).catch(() => {});
}

function generateMemorialCardCanvas(name, lifespan, arabicPrayer, englishPrayer) {
    const canvas = document.getElementById('memorialCardCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    // 1080x1080 high-res social card
    const W = 1080;
    const H = 1080;

    // Background gradient
    const grad = ctx.createLinearGradient(0, 0, 0, H);
    grad.addColorStop(0, '#0a231b');
    grad.addColorStop(0.5, '#061712');
    grad.addColorStop(1, '#030c09');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, W, H);

    // Subtle Gold Border Frame
    ctx.strokeStyle = '#d4af37';
    ctx.lineWidth = 6;
    ctx.strokeRect(40, 40, W - 80, H - 80);

    ctx.strokeStyle = 'rgba(212, 175, 55, 0.4)';
    ctx.lineWidth = 2;
    ctx.strokeRect(52, 52, W - 104, H - 104);

    // Header branding
    ctx.fillStyle = '#a7f3d0';
    ctx.font = '600 24px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('SHAJJRA.COM • FAMILY LIVING MEMORIAL', W / 2, 130);

    // Urdu Main Heading
    ctx.fillStyle = '#fde68a';
    ctx.font = 'bold 54px "Amiri", "Noto Nastaliq Urdu", serif';
    ctx.fillText('ایصالِ ثواب و دعائے مغفرت', W / 2, 230);

    // Decorative line
    ctx.strokeStyle = '#d4af37';
    ctx.beginPath();
    ctx.moveTo(W / 2 - 180, 270);
    ctx.lineTo(W / 2 + 180, 270);
    ctx.stroke();

    // Ancestor Name
    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 64px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
    ctx.fillText(name, W / 2, 380);

    // Lifespan
    ctx.fillStyle = '#6ee7b7';
    ctx.font = '32px Georgia, serif';
    ctx.fillText('In Loving Remembrance' + (lifespan ? ' • ' + lifespan : ''), W / 2, 440);

    // Arabic Prayer Box
    ctx.fillStyle = 'rgba(18, 54, 43, 0.7)';
    ctx.fillRect(100, 500, W - 200, 260);
    ctx.strokeStyle = 'rgba(212, 175, 55, 0.4)';
    ctx.strokeRect(100, 500, W - 200, 260);

    ctx.fillStyle = '#fef3c7';
    ctx.font = 'bold 52px "Amiri", serif';
    ctx.fillText(arabicPrayer, W / 2, 610);

    ctx.fillStyle = '#d1fae5';
    ctx.font = 'italic 26px Georgia, serif';
    ctx.fillText(englishPrayer, W / 2, 690);

    // Call to Action
    ctx.fillStyle = '#fde68a';
    ctx.font = 'bold 28px -apple-system, BlinkMacSystemFont, sans-serif';
    ctx.fillText('Dedicated with Surah Al-Fatiha, Durood Sharif & Prayers', W / 2, 850);

    ctx.fillStyle = '#94a3b8';
    ctx.font = '22px -apple-system, BlinkMacSystemFont, sans-serif';
    ctx.fillText('Preserve your family lineage & living memorials at https://shajjra.com', W / 2, 950);

    // Trigger download
    const link = document.createElement('a');
    link.download = 'memorial-' + name.toLowerCase().replace(/[^a-z0-9]/g, '-') + '.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
}
</script>

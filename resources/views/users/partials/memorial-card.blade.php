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

<style>
.memorial-card-container {
    background: radial-gradient(circle at 50% 0%, #0d2e24 0%, #081d17 45%, #051410 100%) !important;
    border: 2px solid rgba(212, 175, 55, 0.55) !important;
    box-shadow: 0 12px 36px -5px rgba(0, 0, 0, 0.6), inset 0 0 40px rgba(6, 78, 59, 0.35) !important;
    border-radius: 1.5rem !important;
    position: relative !important;
    overflow: hidden !important;
}
.memorial-tile {
    background: rgba(10, 36, 28, 0.85) !important;
    border: 1.5px solid rgba(212, 175, 55, 0.35) !important;
    border-radius: 1rem !important;
    padding: 1.25rem 0.75rem !important;
    text-align: center !important;
    transition: all 0.25s ease !important;
}
.memorial-tile:hover {
    border-color: #f5d676 !important;
    background: rgba(16, 54, 42, 0.95) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 18px rgba(0,0,0,0.4) !important;
}
.memorial-pill-btn {
    background: #0f3529 !important;
    border: 1.5px solid #d4af37 !important;
    color: #ffffff !important;
    border-radius: 9999px !important;
    padding: 10px 14px !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
    text-decoration: none !important;
}
.memorial-pill-btn:hover {
    background: #d4af37 !important;
    color: #071914 !important;
    border-color: #ffffff !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(212, 175, 55, 0.6) !important;
}
.memorial-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 99999;
    background: rgba(3, 10, 18, 0.88);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    align-items: center;
    justify-content: center;
    padding: 1rem;
}
.memorial-confirm-button {
    width: 100% !important;
    padding: 15px 20px !important;
    border-radius: 9999px !important;
    background: linear-gradient(135deg, #f5d676 0%, #d4a62a 50%, #f5d676 100%) !important;
    color: #0a1730 !important;
    font-size: 15px !important;
    font-weight: 800 !important;
    border: 2px solid #ffffff !important;
    box-shadow: 0 4px 22px rgba(212, 166, 42, 0.75) !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    transition: all 0.2s ease !important;
}
.memorial-confirm-button:hover {
    transform: scale(1.015) !important;
    box-shadow: 0 8px 30px rgba(245, 214, 118, 0.9) !important;
}
</style>

{{-- Living Memorial Suite (Image 0 Mockup Precision Match) --}}
<section id="living-memorial-card-{{ $user->id }}"
         class="memorial-card-container p-6 sm:p-8 text-ivory-50 my-6">

    {{-- Decorative Islamic Arches / Dome Header (Mockup Image 0) --}}
    <div class="relative mx-auto flex flex-col items-center justify-center text-center">
        <svg class="h-16 w-36 text-amber-300" viewBox="0 0 120 60" fill="none">
            <!-- Left pointed arch -->
            <path d="M12 58 V 32 C 12 20, 28 14, 28 14 C 28 14, 44 20, 44 32 V 58" stroke="rgba(212,175,55,0.45)" stroke-width="1.4" stroke-linecap="round"/>
            <!-- Right pointed arch -->
            <path d="M76 58 V 32 C 76 20, 92 14, 92 14 C 92 14, 108 20, 108 32 V 58" stroke="rgba(212,175,55,0.45)" stroke-width="1.4" stroke-linecap="round"/>
            <!-- Central grand mihrab dome arch -->
            <path d="M38 58 V 30 C 38 16, 60 4, 60 2 C 60 4, 82 16, 82 30 V 58" stroke="#d4af37" stroke-width="2" stroke-linecap="round"/>
            <!-- Star inside circle medallion -->
            <circle cx="60" cy="22" r="8" stroke="#d4af37" stroke-width="1.2" fill="rgba(8, 29, 23, 0.8)"/>
            <polygon points="60,16 62,20 66,21 63,24 64,28 60,26 56,28 57,24 54,21 58,20" fill="#f5d676"/>
        </svg>

        <p class="mt-2 text-[11px] font-sans font-bold uppercase tracking-[0.3em] text-emerald-300">
            SHAJJRA • FAMILY MEMORIAL
        </p>

        {{-- Urdu Main Heading --}}
        <h3 class="mt-2 font-serif text-2xl sm:text-3xl font-bold tracking-wide text-amber-200"
            dir="rtl" style="font-family: 'Amiri', 'Noto Nastaliq Urdu', serif;">
            {{ $identity['heading_ur'] }}
        </h3>

        {{-- Ancestor Name --}}
        <h4 class="mt-1 text-2xl sm:text-3xl font-display font-bold text-white flex items-center justify-center gap-2">
            <span>{{ $user->name }}</span>
            <span class="text-sm font-serif text-amber-300 font-normal">{{ $identity['honorific'] }}</span>
        </h4>

        {{-- Lifespan line --}}
        <p class="mt-1 font-serif text-xs sm:text-sm text-emerald-200/80">
            {{ $identity['heading_en'] }}
            @if ($lifespanYears)
                <span class="mx-1 text-amber-400/70">•</span>
                <span>{{ $lifespanYears }}</span>
            @endif
        </p>

        {{-- Arabic Prayer Callout --}}
        <div class="mt-4 w-full max-w-lg rounded-2xl border border-amber-500/35 bg-emerald-950/70 px-5 py-3.5 text-center shadow-inner">
            <p class="font-serif text-xl sm:text-2xl font-bold text-amber-100 leading-relaxed" dir="rtl" style="font-family: 'Amiri', serif;">
                {{ $identity['arabic_prayer'] }}
            </p>
            <p class="mt-1 font-serif text-xs sm:text-sm italic text-emerald-100/90">
                {{ $identity['english_prayer'] }}
            </p>
            @if ($restingPlace && $restingPlace->cemetery)
                <div class="mt-2.5 pt-2 border-t border-emerald-500/20 flex items-center justify-center gap-2 text-[11px] text-amber-300">
                    <span>📍</span>
                    <span>Resting Place: <strong>{{ $restingPlace->cemetery->cemetery_name }}</strong>{{ $restingPlace->cemetery->city ? ' (' . $restingPlace->cemetery->city . ')' : '' }}</span>
                    @if ($restingPlace->cemetery->map_link)
                        <a href="{{ $restingPlace->cemetery->map_link }}" target="_blank" rel="noopener" class="underline text-emerald-300 hover:text-white ml-1">Map View</a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Divider --}}
    <div class="my-6 flex items-center justify-center gap-3">
        <div class="h-px w-24 bg-gradient-to-r from-transparent to-amber-500/40"></div>
        <p class="text-xs font-serif uppercase tracking-widest text-emerald-300 font-medium">
            Collective recitations recorded
        </p>
        <div class="h-px w-24 bg-gradient-to-l from-transparent to-amber-500/40"></div>
    </div>

    {{-- 4 Counter Tiles (Mockup Image 0 Match) --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 max-w-2xl mx-auto">
        {{-- Durood Sharif Tile --}}
        <div class="memorial-tile">
            <div id="counter-durood-{{ $user->id }}" class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                {{ number_format($stats['durood']) }}
            </div>
            <div class="mt-1 text-xs sm:text-sm font-semibold text-emerald-200">
                Durood Sharif
            </div>
            <div class="text-[11px] text-amber-300 font-serif" dir="rtl">درود شریف</div>
        </div>

        {{-- Surah Al-Fatiha Tile --}}
        <div class="memorial-tile">
            <div id="counter-fatiha-{{ $user->id }}" class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                {{ number_format($stats['fatiha']) }}
            </div>
            <div class="mt-1 text-xs sm:text-sm font-semibold text-emerald-200">
                Surah Al-Fatiha
            </div>
            <div class="text-[11px] text-amber-300 font-serif" dir="rtl">سورۃ الفاتحہ</div>
        </div>

        {{-- Surah Yaseen Tile --}}
        <div class="memorial-tile">
            <div id="counter-yaseen-{{ $user->id }}" class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                {{ number_format($stats['yaseen']) }}
            </div>
            <div class="mt-1 text-xs sm:text-sm font-semibold text-emerald-200">
                Surah Yaseen
            </div>
            <div class="text-[11px] text-amber-300 font-serif" dir="rtl">سورۃ یٰس</div>
        </div>

        {{-- Dua Tile --}}
        <div class="memorial-tile">
            <div id="counter-dua-{{ $user->id }}" class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                {{ number_format($stats['dua']) }}
            </div>
            <div class="mt-1 text-xs sm:text-sm font-semibold text-emerald-200">
                Dua
            </div>
            <div class="text-[11px] text-amber-300 font-serif" dir="rtl">دعائے مغفرت</div>
        </div>
    </div>

    {{-- Personal Recitation Counter Badge (Tasbeeh-like persistence) --}}
    <div id="personal-tribute-badge-{{ $user->id }}"
         style="display: none;"
         class="mt-4 text-center">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-950/90 border border-amber-400/40 px-4 py-1.5 text-xs font-semibold text-amber-200 shadow-inner">
            <span>🤲</span>
            <span id="personal-tribute-text-{{ $user->id }}">Your recitations for this ancestor: 0</span>
        </span>
    </div>

    {{-- Dedicate a recitation Section (Mockup Image 0 Match) --}}
    <div class="mt-8 max-w-2xl mx-auto">
        <h5 class="text-sm font-serif font-bold text-amber-200 mb-3 text-center sm:text-left flex items-center gap-2">
            <span>🤲</span>
            <span>Dedicate a recitation (ایصالِ ثواب پیش کریں)</span>
        </h5>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
            <button type="button"
                    onclick="openMemorialReader('fatiha', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                    class="memorial-pill-btn">
                <span>📖 Al-Fatiha</span>
                <span class="text-[11px] text-amber-300 font-serif" dir="rtl">فاتحہ</span>
            </button>

            <button type="button"
                    onclick="openMemorialReader('durood', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                    class="memorial-pill-btn">
                <span>📿 Durood Sharif</span>
                <span class="text-[11px] text-amber-300 font-serif" dir="rtl">درود</span>
            </button>

            <button type="button"
                    onclick="openMemorialReader('yaseen', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                    class="memorial-pill-btn">
                <span>📜 Surah Yaseen</span>
                <span class="text-[11px] text-amber-300 font-serif" dir="rtl">یٰس</span>
            </button>

            <button type="button"
                    onclick="openMemorialReader('dua', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                    class="memorial-pill-btn">
                <span>🤲 Make Dua</span>
                <span class="text-[11px] text-amber-300 font-serif" dir="rtl">دعا</span>
            </button>
        </div>
    </div>

    {{-- Auxiliary Actions: WhatsApp Share, Download Memorial Card, Copy Link --}}
    <div class="mt-7 pt-5 border-t border-amber-500/20 max-w-2xl mx-auto flex flex-wrap items-center justify-center gap-2.5 sm:gap-3">
        <a id="memorial-whatsapp-link-{{ $user->id }}"
           href="https://api.whatsapp.com/send?text={{ rawurlencode('السلام علیکم، شجرہ پر ہمارے بزرگ ' . $user->name . ' کے ایصالِ ثواب کے لیے سورۃ الفاتحہ اور درود شریف پڑھ کر دعائے مغفرت میں شامل ہوں: ' . request()->url()) }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-500 transition shadow-sm">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            <span>Invite Family (WhatsApp)</span>
        </a>

        <button type="button"
                onclick="generateMemorialCardCanvas('{{ addslashes($user->name) }}', '{{ $lifespanYears }}', '{{ addslashes($identity['arabic_prayer']) }}', '{{ addslashes($identity['english_prayer']) }}')"
                class="inline-flex items-center gap-1.5 rounded-full bg-[#1b3d32] border border-amber-400/40 px-4 py-2 text-xs font-bold text-amber-200 hover:bg-[#235042] transition shadow-sm cursor-pointer">
            <svg class="h-4 w-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            <span>Download Memorial Card</span>
        </button>

        <button type="button"
                onclick="copyMemorialLink()"
                id="memorial-copy-btn"
                class="inline-flex items-center gap-1.5 rounded-full bg-[#1b3d32] border border-emerald-500/40 px-4 py-2 text-xs font-medium text-emerald-100 hover:text-white transition shadow-sm cursor-pointer">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            <span id="copy-text-label">Copy Link</span>
        </button>
    </div>
</section>

{{-- Recitation Reader Modal: GUARANTEED display:none and centered dialog --}}
<div id="memorial-reader-modal" class="memorial-modal-overlay" style="display: none;">
    <div style="position: relative; width: 92%; max-width: 580px; max-height: 88vh; border-radius: 20px; border: 2px solid #d4af37; background: #071914; color: #f7eed8; box-shadow: 0 25px 60px rgba(0, 0, 0, 0.95); display: flex; flex-direction: column; overflow: hidden;">
        {{-- Fixed Header --}}
        <div style="flex-shrink: 0; padding: 18px 20px 14px; border-bottom: 1px solid rgba(212, 175, 55, 0.25); text-align: center; position: relative;">
            <button type="button" onclick="closeMemorialReader()"
                    style="position: absolute; top: 14px; right: 14px; color: #a7f3d0; background: rgba(6, 78, 59, 0.6); border: 1px solid rgba(212, 175, 55, 0.4); border-radius: 9999px; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; cursor: pointer;"
                    aria-label="Close dialog">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <span style="font-size: 28px; display: inline-block;">📖</span>
            <h3 id="reader-modal-title" style="font-family: 'Amiri', serif; font-size: 22px; font-weight: 700; color: #fde68a; margin: 4px 0 0 0;">
                Surah Al-Fatiha
            </h3>
            <p id="reader-ancestor-display" style="font-size: 13px; color: #a7f3d0; margin: 4px 0 0 0;">
                Dedicated for: {{ $user->name }}
            </p>
        </div>

        {{-- Scrollable Text Area --}}
        <div style="flex: 1 1 auto; overflow-y: auto; padding: 16px 20px; -webkit-overflow-scrolling: touch;">
            {{-- Arabic Text with Tashkeel --}}
            <div id="reader-arabic-box"
                 style="border-radius: 14px; border: 1.5px solid rgba(212, 175, 55, 0.4); background: rgba(10, 38, 30, 0.9); padding: 18px 14px; text-align: center; font-family: 'Amiri', 'Traditional Arabic', serif; font-size: 22px; line-height: 2.2; color: #fef3c7; user-select: text;"
                 dir="rtl">
            </div>

            {{-- Urdu Translation --}}
            <div style="margin-top: 12px; border-radius: 12px; border: 1px solid rgba(212, 175, 55, 0.25); background: #0c2820; padding: 12px 14px; text-align: right; font-family: 'Noto Nastaliq Urdu', serif; font-size: 13px; line-height: 1.8; color: #d1fae5;"
                 dir="rtl">
                <p style="font-weight: 700; color: #fde68a; margin: 0 0 4px 0;">اردو ترجمہ:</p>
                <div id="reader-urdu-translation"></div>
            </div>

            {{-- English Translation --}}
            <div style="margin-top: 12px; border-radius: 12px; border: 1px solid rgba(212, 175, 55, 0.25); background: #0c2820; padding: 12px 14px; text-align: left; font-family: Georgia, serif; font-size: 13px; line-height: 1.6; color: #e2e8f0;">
                <p style="font-weight: 700; color: #fde68a; margin: 0 0 4px 0;">English Meaning:</p>
                <div id="reader-english-translation"></div>
            </div>
        </div>

        {{-- Sticky Footer: ALWAYS VISIBLE AT BOTTOM ON ALL SCREENS --}}
        <div style="flex-shrink: 0; padding: 14px 20px 16px; border-top: 1px solid rgba(212, 175, 55, 0.25); background: #071914; display: flex; flex-direction: column; gap: 8px;">
            <button type="button"
                    id="reader-confirm-btn"
                    onclick="confirmRecitationCompletion()"
                    class="memorial-confirm-button">
                <span style="font-size: 20px;">✓</span>
                <span>I have completed this recitation • ایصالِ ثواب پیش کریں</span>
            </button>

            <button type="button" onclick="closeMemorialReader()"
                    style="background: transparent; border: none; color: #a7f3d0; font-size: 13px; padding: 4px; cursor: pointer; text-decoration: underline; text-align: center;">
                بند کریں (Close Window)
            </button>
        </div>
    </div>
</div>

{{-- Hidden Canvas for Memorial Card Generation --}}
<canvas id="memorialCardCanvas" width="1080" height="1080" style="display: none;"></canvas>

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

    const btn = document.getElementById('reader-confirm-btn');
    btn.disabled = false;
    btn.style.background = 'linear-gradient(135deg, #f5d676 0%, #d4a62a 50%, #f5d676 100%)';
    btn.style.color = '#0a1730';
    btn.style.borderColor = '#ffffff';
    btn.style.cursor = 'pointer';
    btn.innerHTML = '<span style="font-size: 20px;">✓</span><span>I have completed this recitation • ایصالِ ثواب پیش کریں</span>';

    const modal = document.getElementById('memorial-reader-modal');
    modal.style.display = 'flex';
}

function closeMemorialReader() {
    const modal = document.getElementById('memorial-reader-modal');
    modal.style.display = 'none';
}

function getDomStats(ancestorId) {
    const stats = { total: 0 };
    const types = ['durood', 'fatiha', 'yaseen', 'dua'];
    types.forEach(function(t) {
        const el = document.getElementById('counter-' + t + '-' + ancestorId);
        stats[t] = el ? (parseInt(el.textContent.replace(/,/g, ''), 10) || 0) : 0;
        stats.total += stats[t];
    });
    return stats;
}

function applyMemorialStats(stats, ancestorId) {
    if (!stats) return;
    const types = ['durood', 'fatiha', 'yaseen', 'dua'];
    types.forEach(function(t) {
        if (stats[t] !== undefined) {
            const tile = document.getElementById('counter-' + t + '-' + ancestorId);
            if (tile) {
                tile.textContent = Number(stats[t]).toLocaleString();
            }
        }
    });
    if (stats.total !== undefined) {
        const sidebar = document.getElementById('sidebar-prayer-count-' + ancestorId);
        if (sidebar) {
            sidebar.textContent = Number(stats.total).toLocaleString();
        }
    }
}

function updatePersonalBadge(ancestorId) {
    try {
        const myKey = 'shajjra_my_tributes_' + ancestorId;
        const myData = JSON.parse(localStorage.getItem(myKey) || '{}');
        const badge = document.getElementById('personal-tribute-badge-' + ancestorId);
        const text = document.getElementById('personal-tribute-text-' + ancestorId);
        if (badge && text && (myData.total || 0) > 0) {
            text.textContent = 'Your recitations for this ancestor: ' + myData.total.toLocaleString();
            badge.style.display = 'block';
        }
    } catch(e) {}
}

function loadLocalMemorialStats() {
    try {
        const ancestorId = window.currentAncestorId;
        const key = 'shajjra_memorial_' + ancestorId;
        const saved = JSON.parse(localStorage.getItem(key) || 'null');
        const dom = getDomStats(ancestorId);

        if (saved) {
            // Take the max of saved vs dom so we never lose optimistic increments
            const merged = {
                durood: Math.max(saved.durood || 0, dom.durood || 0),
                fatiha: Math.max(saved.fatiha || 0, dom.fatiha || 0),
                yaseen: Math.max(saved.yaseen || 0, dom.yaseen || 0),
                dua: Math.max(saved.dua || 0, dom.dua || 0)
            };
            merged.total = merged.durood + merged.fatiha + merged.yaseen + merged.dua;
            applyMemorialStats(merged, ancestorId);
            localStorage.setItem(key, JSON.stringify(merged));
        } else {
            localStorage.setItem(key, JSON.stringify(dom));
        }
        updatePersonalBadge(ancestorId);
    } catch(e) {}
}

function fetchFreshMemorialStats() {
    if (!window.currentAncestorId) return;
    const ancestorId = window.currentAncestorId;
    fetch('{{ url("api/ancestors") }}/' + ancestorId + '/tributes', {
        cache: 'no-store',
        headers: { 'Accept': 'application/json' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success && data.stats) {
            const key = 'shajjra_memorial_' + ancestorId;
            const saved = JSON.parse(localStorage.getItem(key) || '{}');
            const merged = {
                durood: Math.max(saved.durood || 0, data.stats.durood || 0),
                fatiha: Math.max(saved.fatiha || 0, data.stats.fatiha || 0),
                yaseen: Math.max(saved.yaseen || 0, data.stats.yaseen || 0),
                dua: Math.max(saved.dua || 0, data.stats.dua || 0)
            };
            merged.total = merged.durood + merged.fatiha + merged.yaseen + merged.dua;
            applyMemorialStats(merged, ancestorId);
            try {
                localStorage.setItem(key, JSON.stringify(merged));
            } catch(e) {}
            updatePersonalBadge(ancestorId);
        }
    })
    .catch(function() {});
}

// Auto-hydrate on page load & refresh
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
        loadLocalMemorialStats();
        fetchFreshMemorialStats();
    });
} else {
    loadLocalMemorialStats();
    fetchFreshMemorialStats();
}

function confirmRecitationCompletion() {
    if (!window.currentActiveRecitation || !window.currentAncestorId) return;

    if (navigator.vibrate) {
        navigator.vibrate(40);
    }

    const type = window.currentActiveRecitation;
    const ancestorId = window.currentAncestorId;

    // 1. Calculate optimistic new counts
    const key = 'shajjra_memorial_' + ancestorId;
    let local = {};
    try {
        local = JSON.parse(localStorage.getItem(key) || '{}');
    } catch(e) {}
    const dom = getDomStats(ancestorId);

    const stats = {
        durood: Math.max(local.durood || 0, dom.durood || 0),
        fatiha: Math.max(local.fatiha || 0, dom.fatiha || 0),
        yaseen: Math.max(local.yaseen || 0, dom.yaseen || 0),
        dua: Math.max(local.dua || 0, dom.dua || 0)
    };
    stats[type] = (stats[type] || 0) + 1;
    stats.total = stats.durood + stats.fatiha + stats.yaseen + stats.dua;

    // 2. Immediately update DOM (badge & tiles)
    applyMemorialStats(stats, ancestorId);

    // 3. Immediately save to localStorage (Tasbeeh style persistence)
    try {
        localStorage.setItem(key, JSON.stringify(stats));

        // Save personal counter
        const myKey = 'shajjra_my_tributes_' + ancestorId;
        const myStats = JSON.parse(localStorage.getItem(myKey) || '{}');
        myStats[type] = (myStats[type] || 0) + 1;
        myStats.total = (myStats.total || 0) + 1;
        localStorage.setItem(myKey, JSON.stringify(myStats));
        updatePersonalBadge(ancestorId);
    } catch(e) {}

    // 4. Update button to success state immediately
    const btn = document.getElementById('reader-confirm-btn');
    btn.disabled = true;
    btn.style.background = 'linear-gradient(135deg, #10b981 0%, #047857 100%)';
    btn.style.color = '#ffffff';
    btn.style.borderColor = '#a7f3d0';
    btn.innerHTML = '<span style="font-size: 20px;">✅</span><span>الحمد لله! ایصالِ ثواب درج ہو گیا (Recorded)</span>';

    // 5. Visual pulse animation on the incremented tile
    const tile = document.getElementById('counter-' + type + '-' + ancestorId);
    if (tile && tile.parentElement) {
        tile.parentElement.style.transform = 'scale(1.06)';
        tile.parentElement.style.borderColor = '#f5d676';
        tile.parentElement.style.boxShadow = '0 0 20px rgba(245, 214, 118, 0.6)';
        setTimeout(function() {
            tile.parentElement.style.transform = '';
            tile.parentElement.style.borderColor = '';
            tile.parentElement.style.boxShadow = '';
        }, 1200);
    }

    // 6. Send atomic API request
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
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success && data.stats) {
            const saved = JSON.parse(localStorage.getItem(key) || '{}');
            const merged = {
                durood: Math.max(saved.durood || 0, data.stats.durood || 0),
                fatiha: Math.max(saved.fatiha || 0, data.stats.fatiha || 0),
                yaseen: Math.max(saved.yaseen || 0, data.stats.yaseen || 0),
                dua: Math.max(saved.dua || 0, data.stats.dua || 0)
            };
            merged.total = merged.durood + merged.fatiha + merged.yaseen + merged.dua;
            applyMemorialStats(merged, ancestorId);
            try {
                localStorage.setItem(key, JSON.stringify(merged));
            } catch(e) {}
        }
    })
    .catch(function() {});

    // Auto close modal after 1.4s
    setTimeout(function() {
        closeMemorialReader();
    }, 1400);
}

function copyMemorialLink() {
    const url = window.location.href.split('#')[0] + '#living-memorial-card-{{ $user->id }}';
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

    const W = 1080;
    const H = 1080;

    // Background gradient
    const grad = ctx.createLinearGradient(0, 0, 0, H);
    grad.addColorStop(0, '#0a261e');
    grad.addColorStop(0.5, '#061712');
    grad.addColorStop(1, '#030c09');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, W, H);

    // Gold Borders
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

// Close on ESC key or clicking outside modal box
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeMemorialReader();
    }
});
document.addEventListener('click', function(e) {
    const modal = document.getElementById('memorial-reader-modal');
    if (modal && e.target === modal) {
        closeMemorialReader();
    }
});
</script>

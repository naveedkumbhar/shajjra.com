@extends('layouts.modern')

@section('title', 'Online Tasbeeh Counter & Durood Tracker (تسبیح فاطمہ) | Shajjra')
@section('meta_description', 'Free interactive digital Tasbeeh counter online and global Durood tracker. Recite Tasbih-e-Fatima (33-33-34) with spoken Arabic voice audio recitation, mobile haptic feedback, personalized achievement cards with your name, and live community stats.')
@section('canonical', route('tasbeeh.index'))

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "WebApplication",
            "@id": "{{ route('tasbeeh.index') }}#app",
            "name": "Shajjra Digital Tasbeeh & Durood Counter",
            "url": "{{ route('tasbeeh.index') }}",
            "applicationCategory": "ReligiousApplication",
            "operatingSystem": "All",
            "browserRequirements": "Requires JavaScript. Requires HTML5 Audio.",
            "description": "An interactive digital Tasbeeh counter and collective Salawat tracker with spoken Arabic voice recitation, mobile haptic vibration, auto-cycling Tasbih-e-Fatima (33-33-34), personalized shareable achievement badges with reciter name, and persistent cloud records.",
            "offers": {
                "@type": "Offer",
                "price": "0",
                "priceCurrency": "USD"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "{{ route('tasbeeh.index') }}#breadcrumbs",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "{{ url('/') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Online Tasbeeh Counter",
                    "item": "{{ route('tasbeeh.index') }}"
                }
            ]
        },
        {
            "@type": "FAQPage",
            "@id": "{{ route('tasbeeh.index') }}#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "What is Tasbih-e-Fatima (تسبیح فاطمۃ الزہراء) and how is it recited?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Tasbih-e-Fatima (S.A) is the renowned devotional formula taught by Prophet Muhammad ﷺ to his daughter Syeda Fatima Zahra (S.A). It comprises 33 recitations of SubhanAllah (سبحان الله), 33 recitations of Alhamdulillah (الحمد لله), and 34 recitations of Allahu Akbar (الله أكبر), totaling 100 recitations. Our digital counter automatically transitions between these three phrases as you tap."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Does this digital Tasbeeh counter have voice recitation sound for all Dhikr?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes! Shajjra's online Tasbeeh counter includes high-clarity spoken Arabic voice recitation for SubhanAllah, Alhamdulillah, Allahu Akbar, Durood Sharif, Astaghfirullah, La Ilaha Illallah, Hasbunallahu wa ni'mal wakeel, La hawla wa la quwwata illa billah, and Ayatul Kursi. You can toggle voice recitation on or off at any time."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can I personalize the celebratory milestone card with my name and share it on WhatsApp?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes! You can enter your name (e.g. Naveed Ahmed), and upon completing your recitations, Shajjra instantly generates a luxury high-resolution 1080x1080 achievement card bearing your name, exact count, and hadiths, ready to share directly to WhatsApp with one click."
                    }
                }
            ]
        }
    ]
}
</script>
@endsection

@section('content')
<style>
    /* Complete bulletproof dark/light theme typography & contrast */
    #tasbeeh-app {
        background-color: #060b14 !important;
        color: #f8fafc !important;
    }
    #tasbeeh-app h1 {
        color: #ffffff !important;
    }
    #tasbeeh-app .tasbeeh-header-lead {
        color: #cbd5e1 !important;
    }
    #tasbeeh-app .tasbeeh-shell {
        background: linear-gradient(180deg, #0d1527 0%, #080d1a 100%) !important;
        border: 2px solid rgba(201, 162, 39, 0.45) !important;
        box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.8), 0 0 35px rgba(201, 162, 39, 0.15) !important;
        border-radius: 20px;
    }
    #tasbeeh-app .tasbeeh-info-box {
        background: #0b1222 !important;
        border: 1px solid rgba(201, 162, 39, 0.25) !important;
        border-radius: 16px;
    }
    #tasbeeh-app .tasbeeh-info-box h2,
    #tasbeeh-app .tasbeeh-info-box h3 {
        color: #ffffff !important;
    }
    #tasbeeh-app .tasbeeh-info-box p,
    #tasbeeh-app .tasbeeh-info-box li {
        color: #e2e8f0 !important;
    }
    #tasbeeh-app .stat-box {
        background-color: #0b1222 !important;
        border: 1px solid rgba(201, 162, 39, 0.3) !important;
        border-radius: 14px;
    }

    /* Radiant Gold Medallion Tap Button (Guaranteed 100% Round & Glowing) */
    .btn-gold-medallion {
        background: radial-gradient(circle at 35% 32%, #fff3a8 0%, #edd166 28%, #d4a92c 60%, #9e750f 100%) !important;
        box-shadow: 0 16px 40px -4px rgba(212, 169, 44, 0.75), 0 0 24px rgba(255, 230, 130, 0.4), inset 0 3px 6px rgba(255, 255, 255, 0.85), inset 0 -4px 10px rgba(0, 0, 0, 0.35) !important;
        border: 4px solid #fff4b8 !important;
        transition: transform 0.1s ease, filter 0.1s ease, box-shadow 0.1s ease;
    }
    .btn-gold-medallion:hover {
        filter: brightness(1.05);
        box-shadow: 0 18px 46px -2px rgba(212, 169, 44, 0.85), 0 0 30px rgba(255, 230, 130, 0.5), inset 0 3px 6px rgba(255, 255, 255, 0.9), inset 0 -4px 10px rgba(0, 0, 0, 0.35) !important;
    }
    .btn-gold-medallion:active {
        transform: scale(0.96) !important;
        filter: brightness(0.97);
        box-shadow: 0 8px 20px -2px rgba(212, 169, 44, 0.6), inset 0 4px 8px rgba(0, 0, 0, 0.3) !important;
    }

    /* Pulse animation for live sync dot */
    @keyframes livePulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.85); }
    }
    .animate-live-dot {
        animation: livePulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>

<div class="min-h-[85vh] py-8 text-ivory-50 sm:py-12" id="tasbeeh-app">
    <div class="container-page max-w-3xl">

        {{-- Header Breadcrumb & Title --}}
        <div class="mb-6 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-gold-500/40 bg-gold-500/15 px-3.5 py-1 text-xs font-semibold uppercase tracking-widest text-gold-300">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                Spiritual Counter &bull; ڈیجیٹل تسبیح فاطمہ
            </span>
            <h1 class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
                Online Tasbeeh Counter & Durood Tracker
            </h1>
            <p class="tasbeeh-header-lead mx-auto mt-2 max-w-xl font-serif text-sm sm:text-base">
                Recite Tasbih-e-Fatima (33-33-34) with spoken Arabic voice recitation audio, count daily Dhikr, and contribute to the global collective Salawat upon Prophet Muhammad ﷺ & Ahl al-Bayt.
            </p>
        </div>

        {{-- Live Global Stats Ticker Banner: Explicit Flex Distribution --}}
        <div class="stat-box mb-6 p-4 shadow-md backdrop-blur">
            <div class="flex items-center justify-between pb-2 mb-3 border-b border-gold-500/20 text-xs">
                <span class="flex items-center gap-1.5 font-bold uppercase tracking-wider text-gold-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-live-dot"></span>
                    Live Worldwide Recitations
                </span>
                <span class="text-[11px] font-sans text-ivory-300/80">
                    Recorded across Shajjra Community
                </span>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-around; text-align: center; gap: 8px;">
                <div style="flex: 1; padding: 0 4px;">
                    <span style="display: block; font-size: 11px; color: #cbd5e1; font-family: sans-serif;">Global Durood</span>
                    <span style="display: block; font-family: serif; font-size: 1.25rem; font-weight: 800; color: #facc15;" id="stat-durood">
                        {{ number_format($stats['durood_global'] ?? 0) }}
                    </span>
                </div>
                <div style="width: 1px; height: 32px; background: rgba(201, 162, 39, 0.3);"></div>
                <div style="flex: 1; padding: 0 4px;">
                    <span style="display: block; font-size: 11px; color: #cbd5e1; font-family: sans-serif;">Fatima (S.A) Cycles</span>
                    <span style="display: block; font-family: serif; font-size: 1.25rem; font-weight: 800; color: #ffffff;" id="stat-fatima">
                        {{ number_format($stats['tasbih_fatima_cycles'] ?? 0) }}
                    </span>
                </div>
                <div style="width: 1px; height: 32px; background: rgba(201, 162, 39, 0.3);"></div>
                <div style="flex: 1; padding: 0 4px;">
                    <span style="display: block; font-size: 11px; color: #cbd5e1; font-family: sans-serif;">Overall Community Total</span>
                    <span style="display: block; font-family: serif; font-size: 1.25rem; font-weight: 800; color: #34d399;" id="stat-total">
                        {{ number_format($stats['total_all'] ?? 0) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Main Counter Card Shell --}}
        <div class="tasbeeh-shell p-6 shadow-2xl sm:p-8">

            {{-- Reciter Profile / Name Input Bar --}}
            <div style="margin-bottom: 14px; padding: 10px 14px; border-radius: 12px; background: rgba(10, 18, 36, 0.75); border: 1px solid rgba(201, 162, 39, 0.4); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px;">👤</span>
                    <span style="font-size: 12px; font-weight: 700; color: #facc15; font-family: sans-serif;">Reciter / پڑھنے والا:</span>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; flex: 1; max-width: 320px;">
                    <input type="text" id="reciter-name-input" placeholder="Enter your name (e.g. Naveed Ahmed)"
                           value="{{ auth()->check() ? auth()->user()->name : '' }}"
                           oninput="onReciterNameChange()"
                           style="width: 100%; border-radius: 6px; border: 1px solid rgba(201, 162, 39, 0.4); background: #070e1c; color: #ffffff; padding: 6px 12px; font-size: 13px; font-weight: 600; outline: none; transition: border-color 0.2s;" />
                </div>
            </div>

            {{-- Mode Switcher Tabs --}}
            <div style="display: flex; gap: 4px; padding: 4px; border-radius: 10px; background: rgba(10, 18, 36, 0.8); border: 1px solid rgba(201, 162, 39, 0.35);" role="tablist">
                <button type="button" id="tab-fatima" onclick="switchMode('fatima')"
                        style="flex: 1; padding: 8px 12px; border-radius: 8px; font-weight: 700; font-size: 13px; text-align: center; border: none; cursor: pointer; transition: all 0.2s ease; background: #c9a227; color: #060f22; box-shadow: 0 2px 8px rgba(0,0,0,0.4);">
                    Tasbih-e-Fatima
                </button>
                <button type="button" id="tab-durood" onclick="switchMode('durood')"
                        style="flex: 1; padding: 8px 12px; border-radius: 8px; font-weight: 700; font-size: 13px; text-align: center; border: none; cursor: pointer; transition: all 0.2s ease; background: transparent; color: #cbd5e1;">
                    Global Durood
                </button>
                <button type="button" id="tab-custom" onclick="switchMode('custom')"
                        style="flex: 1; padding: 8px 12px; border-radius: 8px; font-weight: 700; font-size: 13px; text-align: center; border: none; cursor: pointer; transition: all 0.2s ease; background: transparent; color: #cbd5e1;">
                    Free Dhikr
                </button>
            </div>

            {{-- Phrase Display Area --}}
            <div class="mt-6 text-center">
                {{-- Phase Pills for Tasbih-e-Fatima --}}
                <div id="fatima-phase-pills" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
                    <span id="pill-subhanallah" style="padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 700; border: 1px solid #c9a227; background: #c9a227; color: #060f22; transition: all 0.2s ease;">
                        1. SubhanAllah (33)
                    </span>
                    <span id="pill-alhamdulillah" style="padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 500; border: 1px solid rgba(201, 162, 39, 0.3); background: transparent; color: #94a3b8; transition: all 0.2s ease;">
                        2. Alhamdulillah (33)
                    </span>
                    <span id="pill-allahuakbar" style="padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 500; border: 1px solid rgba(201, 162, 39, 0.3); background: transparent; color: #94a3b8; transition: all 0.2s ease;">
                        3. Allahu Akbar (34)
                    </span>
                </div>

                {{-- Arabic Calligraphy Display --}}
                <div id="arabic-text" style="min-height: 72px; display: flex; align-items: center; justify-content: center; font-family: 'Amiri', 'Noto Naskh Arabic', serif; font-size: 2.8rem; font-weight: 700; color: #ffffff; letter-spacing: 0.02em; user-select: none;" dir="rtl">
                    سُبْحَانَ ٱللَّٰهِ
                </div>

                {{-- Transliteration & English/Urdu Meaning --}}
                <div style="margin-top: 8px; min-height: 48px;">
                    <div id="transliteration" style="font-family: sans-serif; font-size: 15px; font-weight: 700; color: #facc15;">
                        SubhanAllah &bull; سبحان اللہ
                    </div>
                    <div id="english-meaning" style="font-family: serif; font-size: 13px; color: #cbd5e1;">
                        Glory be to Allah (33 times)
                    </div>
                </div>

                {{-- Custom Selector for Free Dhikr (Hidden by default) --}}
                <div id="custom-dhikr-controls" style="display: none; margin-top: 12px; max-width: 440px; margin-left: auto; margin-right: auto;">
                    <select id="custom-dhikr-select" onchange="onCustomDhikrChange()"
                            style="width: 100%; border-radius: 8px; border: 1px solid rgba(201, 162, 39, 0.45); background: #0c152a; padding: 10px 14px; font-family: serif; font-size: 13px; color: #ffffff; box-shadow: 0 2px 5px rgba(0,0,0,0.3); outline: none;">
                        <option value="astaghfirullah">أَسْتَغْفِرُ ٱللَّٰهَ — Astaghfirullah</option>
                        <option value="kalima">لَا إِلَٰهَ إِلَّا ٱللَّٰهُ — La Ilaha Illallah</option>
                        <option value="hasbunallah">حَسْبُنَا اللَّهُ وَنِعْمَ الْوَكِيلُ — Hasbunallahu wa ni'mal wakeel</option>
                        <option value="lahawla">لَا حَوْلَ وَلَا قُوَّةَ إِلَّا بِٱللَّٰهِ — La hawla wa la quwwata illa billah</option>
                        <option value="ayatul-kursi">آية الكرسی — Ayatul Kursi</option>
                    </select>
                </div>
            </div>

            {{-- Circular Interactive Tap Zone: Explicit Geometric Dimensions --}}
            <div style="position: relative; margin: 32px 0; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <div id="tasbeeh-tap-nudge"
                     style="margin-bottom: 12px; display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border-radius: 9999px; background: rgba(201, 162, 39, 0.14); border: 1px solid rgba(245, 214, 118, 0.4); color: #fde68a; font-size: 12px; font-weight: 700; transition: opacity 0.35s ease, transform 0.35s ease;">
                    <span>👆</span>
                    <span>Tap the gold circle to begin</span>
                </div>
                {{-- SVG Circular Progress Ring and Center Round Button --}}
                <div style="position: relative; width: 270px; height: 270px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <svg style="width: 100%; height: 100%; transform: rotate(-90deg);" viewBox="0 0 260 260">
                        {{-- Background Track --}}
                        <circle cx="130" cy="130" r="115"
                                stroke="rgba(201, 162, 39, 0.18)"
                                stroke-width="12"
                                fill="transparent" />
                        {{-- Animated Progress Ring --}}
                        <circle id="progress-ring"
                                cx="130" cy="130" r="115"
                                stroke="url(#goldGradient)"
                                stroke-width="12"
                                stroke-linecap="round"
                                stroke-dasharray="722.5"
                                stroke-dashoffset="722.5"
                                fill="transparent"
                                style="transition: stroke-dashoffset 0.15s ease-out;" />
                        <defs>
                            <linearGradient id="goldGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#ffe685" />
                                <stop offset="50%" stop-color="#c9a227" />
                                <stop offset="100%" stop-color="#8a6808" />
                            </linearGradient>
                        </defs>
                    </svg>

                    {{-- Tap Button: Guaranteed 216px x 216px Round Gold Medallion --}}
                    <button type="button" id="tap-btn" onclick="handleTap()"
                            class="btn-gold-medallion"
                            style="position: absolute; width: 216px; height: 216px; border-radius: 9999px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; user-select: none; outline: none; z-index: 10;"
                            aria-label="Count Tasbeeh Recitation">
                        <span style="color: #2b1f02 !important; font-weight: 800 !important; font-size: 11px; letter-spacing: 0.12em; text-transform: uppercase;" class="font-sans">
                            Tap / دبایں
                        </span>
                        <span id="current-count" style="color: #060f22 !important; font-weight: 900 !important; font-size: 4rem; line-height: 1; margin: 4px 0; text-shadow: 0 1px 2px rgba(255, 255, 255, 0.6);" class="font-display tracking-tight">
                            0
                        </span>
                        <span id="target-label" style="color: #3b2803 !important; font-weight: 800 !important; font-size: 12px;" class="font-serif">
                            Target: 100
                        </span>
                    </button>
                </div>

                {{-- Quick Instructions & Tap anywhere note --}}
                <p style="margin-top: 14px; font-size: 12px; color: #94a3b8; font-family: serif; display: flex; align-items: center; gap: 6px;">
                    <span>💡 Tap the gold circle or press</span>
                    <kbd style="padding: 2px 8px; font-family: monospace; font-size: 10px; font-weight: 700; background: #0c172e; border-radius: 4px; border: 1px solid rgba(201, 162, 39, 0.4); color: #facc15;">Spacebar</kbd>
                    <span>on desktop</span>
                </p>
            </div>

            {{-- Bottom Controls: Audio, Feedback & Celebration Badges --}}
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; border-top: 1px solid rgba(201, 162, 39, 0.2); padding-top: 16px;">
                {{-- Reset Button --}}
                <button type="button" onclick="resetCounter()"
                        style="display: inline-flex; align-items: center; gap: 6px; border-radius: 6px; border: 1px solid #334155; background: #0c152a; padding: 6px 12px; font-size: 12px; font-weight: 700; color: #cbd5e1; cursor: pointer;">
                    <svg style="width: 14px; height: 14px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                    Reset
                </button>

                {{-- Voice Recitation, Tick Sound & Vibration Toggles --}}
                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 6px;">
                    {{-- Voice Recitation Audio Toggle --}}
                    <button type="button" id="voice-btn" onclick="toggleVoice()"
                            title="Toggle Spoken Arabic Recitation Audio"
                            style="display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; border: 1px solid rgba(201, 162, 39, 0.45); background: rgba(201, 162, 39, 0.2); padding: 6px 10px; font-size: 12px; font-weight: 700; color: #facc15; cursor: pointer;">
                        <span id="voice-icon">🗣️</span> Voice: On
                    </button>

                    {{-- Sound Tick Toggle --}}
                    <button type="button" id="sound-btn" onclick="toggleSound()"
                            title="Toggle Bead Click Sound"
                            style="display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; border: 1px solid rgba(201, 162, 39, 0.3); background: rgba(201, 162, 39, 0.1); padding: 6px 10px; font-size: 12px; font-weight: 700; color: #facc15; cursor: pointer;">
                        <span id="sound-icon">🔔</span> Tick
                    </button>

                    {{-- Vibration Toggle --}}
                    <button type="button" id="vibrate-btn" onclick="toggleVibration()"
                            title="Toggle Mobile Haptics Vibration"
                            style="display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; border: 1px solid rgba(201, 162, 39, 0.3); background: rgba(201, 162, 39, 0.1); padding: 6px 10px; font-size: 12px; font-weight: 700; color: #facc15; cursor: pointer;">
                        <span id="vibrate-icon">📳</span> Haptics
                    </button>
                </div>

                {{-- Action Buttons: Share Card & WhatsApp --}}
                <div style="display: flex; align-items: center; gap: 8px;">
                    {{-- Generate & Share Card Modal --}}
                    <button type="button" onclick="openMilestoneCardModal()"
                            title="Generate Mubarak Achievement Card"
                            style="display: inline-flex; align-items: center; gap: 6px; border-radius: 6px; border: 1px solid rgba(201, 162, 39, 0.45); background: rgba(201, 162, 39, 0.25); padding: 6px 12px; font-size: 12px; font-weight: 700; color: #facc15; cursor: pointer;">
                        <span>🎖️</span> Share Card
                    </button>

                    {{-- Direct WhatsApp Share --}}
                    <button type="button" onclick="shareAchievementToWhatsApp()"
                            style="display: inline-flex; align-items: center; gap: 6px; border-radius: 6px; background: #25D366; padding: 6px 14px; font-size: 12px; font-weight: 800; color: #ffffff; border: none; cursor: pointer; box-shadow: 0 2px 8px rgba(37, 211, 102, 0.35);">
                        <svg style="width: 15px; height: 15px;" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>WhatsApp</span>
                    </button>
                </div>
            </div>

            {{-- User Session Stats --}}
            <div style="margin-top: 16px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; border-top: 1px solid #1e293b; padding-top: 12px; font-size: 12px; color: #94a3b8; font-family: serif;">
                <span>Today's Recitations: <strong id="today-total" style="color: #facc15; font-weight: 700;">0</strong></span>
                <span>Lifetime Count: <strong id="lifetime-total" style="color: #ffffff; font-weight: 700;">0</strong></span>
                <span>Daily Streak: <strong id="streak-days" style="color: #34d399; font-weight: 700;">1 day</strong></span>
            </div>
        </div>

        {{-- Educational & Bilingual (English + Urdu) SEO Content Guide --}}
        <div class="tasbeeh-info-box mt-12 p-6 shadow-md">
            <h2 class="font-display text-2xl font-bold">
                The Sacred Significance of Tasbeeh Fatima (تسبیحِ فاطمہ الزہراء سلام اللہ علیہا)
            </h2>
            <div class="mt-4 space-y-4 font-serif text-sm leading-relaxed text-ivory-200">
                <p>
                    In authentic traditions recorded across <strong>Sahih al-Bukhari (3113)</strong> and <strong>Sahih Muslim (2727)</strong>, Ameer al-Momineen <strong>Hazrat Imam Ali ibn Abi Talib (a.s)</strong> narrates that his noble wife, <strong>Sayyida Fatima Zahra (s.a)</strong>—the revered matriarch of all Syed lineages documented on Shajjra—approached the Holy Prophet Muhammad ﷺ requesting assistance for burdensome domestic tasks. The Prophet ﷺ replied:
                </p>
                <blockquote style="margin: 16px 0; border-left: 4px solid #c9a227; padding: 10px 16px; font-style: italic; background: rgba(201, 162, 39, 0.1); color: #f8fafc; border-radius: 0 8px 8px 0;">
                    "Shall I not teach you something better than what you asked for? When you go to bed, glorify Allah thirty-three times (SubhanAllah), praise Him thirty-three times (Alhamdulillah), and magnify Him thirty-four times (Allahu Akbar). That is better for you than a servant."
                </blockquote>
                <p>
                    Over 1,400 years, <strong>Tasbeeh Fatima (Tasbih-e-Fatima)</strong> has served as the bedrock of Islamic post-prayer <strong>azkaar</strong> and bedtime <strong>dhikar</strong>. Our free online Tasbeeh counter eliminates distraction by automatically sequencing the 100-count formula: <strong>33 SubhanAllah</strong> &rarr; <strong>33 Alhamdulillah</strong> &rarr; <strong>34 Allahu Akbar</strong>, complete with spoken Arabic audio recitation and tactile haptic vibration.
                </p>

                {{-- Urdu Section: Tasbeeh Fatima --}}
                <div dir="rtl" lang="ur" style="margin-top: 16px; padding: 16px 18px; border-radius: 12px; background: rgba(12, 21, 42, 0.85); border: 1px solid rgba(201, 162, 39, 0.3); font-family: 'Noto Nastaliq Urdu', 'Amiri', serif; line-height: 2.1; color: #f1f5f9;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #fde68a; margin: 0 0 8px 0;">
                        تسبیحِ فاطمہ (Tasbeeh Fatima) پڑھنے کا مسنون طریقہ اور فضیلت
                    </h3>
                    <p style="margin: 0; font-size: 14px; color: #e2e8f0;">
                        صحیح بخاری اور صحیح مسلم کی متفق علیہ حدیث کے مطابق رسولِ اکرم ﷺ نے حضرت سیدہ فاطمۃ الزہراء سلام اللہ علیہا کو ہر فرض نماز کے بعد اور رات سونے سے پہلے <strong>۳۳ مرتبہ سُبْحَانَ اللّٰہ</strong>، <strong>۳۳ مرتبہ اَلْحَمْدُ لِلّٰہ</strong> اور <strong>۳۴ مرتبہ اَللّٰہُ اَکْبَر</strong> (کل ۱۰۰ دانے) پڑھنے کی تعلیم فرمائی۔ شجرہ کا یہ آن لائن تسبیح کاؤنٹر خودکار طریقے سے تسبیحِ فاطمہ کے تینوں مراحل مکمل کراتا ہے تاکہ آپ پوری توجہ اور خشوع کے ساتھ ذکرِ الٰہی میں مشغول رہ سکیں۔
                    </p>
                </div>
            </div>

            {{-- Durood Sharif Section (English + Urdu) --}}
            <h3 class="mt-8 font-display text-xl font-bold text-white">
                Durood Sharif &amp; Shajjra Global Salawat Collective (درود شریف اور صلوات)
            </h3>
            <p class="mt-2 font-serif text-sm leading-relaxed text-ivory-200">
                As the genealogical sanctuary preserving forty-five generations of the Prophet's ﷺ blessed family tree (Ahl al-Bayt), Shajjra unites family researchers worldwide in sending continuous <strong>Durood Sharif (Salawat)</strong> upon the Holy Prophet ﷺ and his pure household. The Quran commands in Surah Al-Ahzab (33:56): <em>"Indeed, Allah and His angels confer blessings upon the Prophet. O you who have believed, ask [Allah to confer] blessing upon him and ask [Allah to grant him] peace."</em> Every tap in <strong>Durood Mode</strong> joins our real-time global Salawat total while keeping your personal daily count saved locally on your device.
            </p>
            <div dir="rtl" lang="ur" style="margin-top: 12px; padding: 14px 18px; border-radius: 12px; background: rgba(12, 21, 42, 0.85); border: 1px solid rgba(201, 162, 39, 0.25); font-family: 'Noto Nastaliq Urdu', 'Amiri', serif; line-height: 2.05; color: #e2e8f0; font-size: 14px;">
                <strong style="color: #fde68a;">درود شریف (Durood) کی برکتیں:</strong> نبی کریم ﷺ اور آلِ محمد ﷺ پر درود و سلام بھیجنا دعاؤں کی قبولیت، قلبی سکون اور گناہوں کی مغفرت کا بہترین ذریعہ ہے۔ اس پیج پر <strong>Durood Mode</strong> منتخب کر کے آپ دنیا بھر کے مسلمانوں کے اجتماعی درودِ پاک میں اپنا حصہ شامل کر سکتے ہیں۔
            </div>

            {{-- Free Zikr / Dhikar & Masnoon Azkaar Section --}}
            <h3 class="mt-8 font-display text-xl font-bold text-white">
                Free Zikr, Dhikar &amp; Daily Masnoon Azkaar (فری ذکر اور روزمرہ کے مسنون اذکار)
            </h3>
            <p class="mt-2 font-serif text-sm leading-relaxed text-ivory-200">
                Beyond Tasbeeh Fatima and Durood, our <strong>Free Zikr (Free Dhikr)</strong> mode lets you practice essential daily <strong>azkaar</strong> with flexible targets (<strong>33, 100, 500, 1000, or Unlimited &infin;</strong>). Whether you spell it <em>zikr</em>, <em>dhikr</em>, or <em>dhikar</em>, every tap is saved automatically in your browser so your daily streak and lifetime totals stay intact:
            </p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 12px; margin-top: 14px;">
                <div style="padding: 14px; border-radius: 10px; background: #0c152a; border: 1px solid rgba(201, 162, 39, 0.25);">
                    <div dir="rtl" style="font-family: 'Amiri', serif; font-size: 18px; color: #fde68a; font-weight: 700;">أَسْتَغْفِرُ ٱللَّٰهَ</div>
                    <div style="font-size: 13px; font-weight: 700; color: #ffffff; margin-top: 4px;">Astaghfirullah (استغفار)</div>
                    <p style="font-size: 12px; color: #cbd5e1; margin: 4px 0 0 0; line-height: 1.5;">Seeking Allah's forgiveness throughout the day — recommended 100 times daily for peace of heart and barakah.</p>
                </div>
                <div style="padding: 14px; border-radius: 10px; background: #0c152a; border: 1px solid rgba(201, 162, 39, 0.25);">
                    <div dir="rtl" style="font-family: 'Amiri', serif; font-size: 18px; color: #fde68a; font-weight: 700;">لَا إِلَٰهَ إِلَّا ٱللَّٰهُ</div>
                    <div style="font-size: 13px; font-weight: 700; color: #ffffff; margin-top: 4px;">Kalima Tayyiba (کلمہ طیبہ / تہلیل)</div>
                    <p style="font-size: 12px; color: #cbd5e1; margin: 4px 0 0 0; line-height: 1.5;">The best remembrance (<em>Afdal al-Dhikr</em>): renewing faith and sincerity in every breath.</p>
                </div>
                <div style="padding: 14px; border-radius: 10px; background: #0c152a; border: 1px solid rgba(201, 162, 39, 0.25);">
                    <div dir="rtl" style="font-family: 'Amiri', serif; font-size: 18px; color: #fde68a; font-weight: 700;">حَسْبُنَا اللَّهُ وَنِعْمَ الْوَكِيلُ</div>
                    <div style="font-size: 13px; font-weight: 700; color: #ffffff; margin-top: 4px;">Hasbunallahu Wa Ni'mal Wakeel</div>
                    <p style="font-size: 12px; color: #cbd5e1; margin: 4px 0 0 0; line-height: 1.5;">Sufficiency and trust in Allah during hardship, anxiety, and important life decisions.</p>
                </div>
                <div style="padding: 14px; border-radius: 10px; background: #0c152a; border: 1px solid rgba(201, 162, 39, 0.25);">
                    <div dir="rtl" style="font-family: 'Amiri', serif; font-size: 18px; color: #fde68a; font-weight: 700;">لَا حَوْلَ وَلَا قُوَّةَ إِلَّا بِٱللَّٰهِ</div>
                    <div style="font-size: 13px; font-weight: 700; color: #ffffff; margin-top: 4px;">Hawqala (لا حول ولا قوۃ الا باللہ)</div>
                    <p style="font-size: 12px; color: #cbd5e1; margin: 4px 0 0 0; line-height: 1.5;">A treasure from the treasures of Paradise (<em>Kanz min Kunuz al-Jannah</em>) for strength and perseverance.</p>
                </div>
            </div>

            <div dir="rtl" lang="ur" style="margin-top: 14px; padding: 14px 18px; border-radius: 12px; background: rgba(12, 21, 42, 0.85); border: 1px solid rgba(201, 162, 39, 0.25); font-family: 'Noto Nastaliq Urdu', 'Amiri', serif; line-height: 2.05; color: #e2e8f0; font-size: 14px;">
                <strong style="color: #fde68a;">فری ذکر (Free Zikr) اور مسنون اذکار (Azkaar):</strong> آپ اوپر موجود <strong>Free Zikr</strong> بٹن سے اپنے پسندیدہ اذکار مثلاً <strong>استغفراللہ</strong>، <strong>کلمہ طیبہ (لا الہ الا اللہ)</strong>، <strong>حسبنا اللہ ونعم الوکیل</strong>، <strong>لا حول ولا قوۃ الا باللہ</strong> اور <strong>آیت الکرسی</strong> کا انتخاب کر کے ۳۳، ۱۰۰، ۵۰۰، ۱۰۰۰ یا لامحدود ہدف کے ساتھ باآسانی تسبیح پڑھ سکتے ہیں۔ آپ کا روزانہ کا ریکارڈ اور اسٹریک خودکار طریقے سے محفوظ رہتا ہے۔
            </div>

            {{-- Footer Links --}}
            <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(201, 162, 39, 0.2); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; font-size: 12px;">
                <span style="color: #cbd5e1; font-family: sans-serif;">
                    Read the complete master guide with authentic hadiths and benefits:
                </span>
                <a href="{{ route('articles.show', 'online-tasbeeh-counter-and-tasbih-fatima-guide') }}" class="btn-gold !text-navy-950 font-bold !text-xs !py-1.5 !px-3 shadow-xs">
                    Read Tasbih-e-Fatima Guide &rarr;
                </a>
            </div>
            <p style="margin-top: 12px; font-size: 12px; color: #cbd5e1; font-family: sans-serif;">
                Comparing options?
                <a href="{{ route('articles.show', 'free-online-tasbeeh-counter-digital-tasbih-counter-phone-pc-app') }}" style="color: #facc15; font-weight: 700; text-decoration: underline;">Online tasbeeh counter vs app vs digital ring &rarr;</a>
                &nbsp;|&nbsp;
                <a href="{{ route('memorials.index') }}" style="color: #6ee7b7; font-weight: 700; text-decoration: underline;">Send Isal-e-Sawab for Departed Ancestors &rarr;</a>
            </p>
        </div>

    </div>
</div>

{{-- Hidden Offscreen Canvas for Generating 1080x1080 High-Res Achievement Badge --}}
<canvas id="milestone-canvas" width="1080" height="1080" style="display: none;"></canvas>

{{-- Milestone Celebration Modal: Centered, Luxury Dark & Gold Framing --}}
<div id="milestone-modal" style="display: none; position: fixed; inset: 0; z-index: 99999; align-items: center; justify-content: center; background-color: rgba(3, 7, 18, 0.88); backdrop-filter: blur(10px); padding: 16px; overflow-y: auto;">
    
    {{-- Confetti Canvas overlay inside modal --}}
    <canvas id="confetti-canvas" style="position: absolute; inset: 0; pointer-events: none; z-index: 1; width: 100%; height: 100%;"></canvas>

    <div style="position: relative; z-index: 2; width: 100%; max-width: 530px; margin: auto; background: linear-gradient(180deg, #0d1527 0%, #060a14 100%); border: 2px solid #c9a227; border-radius: 20px; padding: 22px; text-align: center; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.9), 0 0 40px rgba(201, 162, 39, 0.35); color: #f8fafc;" class="animate-scale-up">
        
        {{-- Close 'X' button --}}
        <button type="button" onclick="closeMilestoneModal()" style="position: absolute; top: 14px; right: 14px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(201, 162, 39, 0.4); border-radius: 9999px; width: 32px; height: 32px; display: grid; place-items: center; color: #f8fafc; font-size: 18px; cursor: pointer;" aria-label="Close">
            &times;
        </button>

        {{-- Top Badge & Mubarak Title --}}
        <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 14px; border-radius: 9999px; border: 1px solid rgba(201, 162, 39, 0.5); background: rgba(201, 162, 39, 0.15); font-size: 11px; font-weight: 700; color: #facc15; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px;">
            <span>✨</span> Spiritual Milestone Achieved <span>✨</span>
        </div>

        <h3 style="font-family: serif; font-size: 26px; font-weight: 800; color: #ffffff; margin: 4px 0;">
            مُبَارَکٌ لَکُمْ &bull; Mubarak!
        </h3>
        <p id="modal-milestone-text" style="font-size: 13px; color: #cbd5e1; font-family: serif; max-width: 440px; margin: 0 auto 10px;">
            Alhamdulillah! You completed a 100-cycle of Tasbih-e-Fatima.
        </p>

        {{-- Quick Name Customization Field inside Modal --}}
        <div style="margin-bottom: 12px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: rgba(201, 162, 39, 0.1); padding: 5px 12px; border-radius: 8px; border: 1px solid rgba(201, 162, 39, 0.3);">
            <label for="modal-reciter-name" style="font-size: 12px; font-weight: 700; color: #facc15; font-family: sans-serif;">Card Name:</label>
            <input type="text" id="modal-reciter-name" placeholder="Your Name"
                   oninput="onModalNameChange(this.value)"
                   style="border-radius: 6px; border: 1px solid rgba(201, 162, 39, 0.5); background: #070e1c; color: #ffffff; padding: 4px 10px; font-size: 12px; font-weight: 600; outline: none; width: 170px;" />
        </div>

        {{-- Live Generated Card Image Preview --}}
        <div style="position: relative; border-radius: 14px; overflow: hidden; border: 1px solid rgba(201, 162, 39, 0.45); box-shadow: 0 12px 30px -5px rgba(0,0,0,0.8); background: #030712; margin-bottom: 16px;">
            <img id="milestone-image-preview" src="" alt="Tasbeeh Achievement Badge" style="display: block; width: 100%; height: auto; max-height: 330px; object-fit: contain; margin: 0 auto;" />
            <div style="position: absolute; bottom: 8px; right: 8px; background: rgba(0,0,0,0.7); border: 1px solid rgba(201, 162, 39, 0.4); border-radius: 6px; padding: 2px 8px; font-size: 10px; color: #facc15; font-weight: 600;">
                High-Res 1080x1080 Card
            </div>
        </div>

        {{-- Sharing Actions Grid --}}
        <div style="display: flex; flex-direction: column; gap: 8px;">
            {{-- WhatsApp Direct Share (Emerald - Directly Opens WhatsApp with prefilled message & link) --}}
            <button type="button" onclick="shareAchievementToWhatsApp()" style="background: #25D366; color: #ffffff; font-weight: 800; font-size: 14px; padding: 12px 18px; border-radius: 10px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4); transition: filter 0.15s ease;">
                <svg style="width: 20px; height: 20px;" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                <span>Share Directly on WhatsApp</span>
            </button>

            {{-- Download & Copy buttons in 2 columns --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                {{-- Download PNG --}}
                <button type="button" onclick="downloadAchievementCard()" style="background: linear-gradient(135deg, #e5c158 0%, #c9a227 100%); color: #060f22; font-weight: 700; font-size: 12px; padding: 10px; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                    <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Download PNG</span>
                </button>

                {{-- Copy Image to Clipboard --}}
                <button type="button" id="btn-copy-card" onclick="copyAchievementImage()" style="background: rgba(255, 255, 255, 0.08); color: #f8fafc; border: 1px solid rgba(201, 162, 39, 0.4); font-weight: 600; font-size: 12px; padding: 10px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                    <span>📋</span>
                    <span>Copy Image</span>
                </button>
            </div>

            {{-- Continue Recitation --}}
            <button type="button" onclick="closeMilestoneModal()" style="background: transparent; color: #94a3b8; border: none; font-size: 12px; font-weight: 600; padding: 8px; cursor: pointer; text-decoration: underline; margin-top: 4px;">
                Continue Recitation (مزید تسبیح پڑھیں) &rarr;
            </button>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    // State Variables
    let currentMode = 'fatima'; // 'fatima', 'durood', 'custom'
    let count = 0;
    let target = 100;
    let voiceEnabled = true;
    let soundEnabled = true;
    let vibrationEnabled = true;
    let syncTimer = null;
    // Taps waiting to be sent, keyed by counter key (captured at tap time, so switching modes can't misattribute them)
    let pending = {};
    let inflight = {};
    let reciterName = '';

    // Live worldwide stats: last known server values (+ pending/in-flight taps are added on top for 0ms updates)
    let serverStats = {
        durood_global: {{ (int)($stats['durood_global'] ?? 0) }},
        tasbih_fatima_cycles: {{ (int)($stats['tasbih_fatima_cycles'] ?? 0) }},
        total_all: {{ (int)($stats['total_all'] ?? 0) }}
    };
    const shown = {};
    const STAT_EL = { durood_global: 'stat-durood', tasbih_fatima_cycles: 'stat-fatima', total_all: 'stat-total' };
    const SYNC_URL = '{{ route("tasbeeh.increment") }}';
    const STATS_URL = '{{ route("tasbeeh.stats") }}';
    const csrfToken = () => document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const unsent = k => (pending[k] || 0) + (inflight[k] || 0);

    function localStat(name) {
        if (name === 'total_all') {
            return serverStats.total_all + unsent('durood_global') + unsent('tasbih_fatima_taps') + unsent('dhikr_general');
        }
        return serverStats[name] + unsent(name);
    }

    // Tween a stat toward its target so remote updates visibly tick up
    function renderStat(name) {
        const el = document.getElementById(STAT_EL[name]);
        const target = localStat(name);
        const from = shown[name] === undefined ? target : shown[name];
        if (!el || from === target) { shown[name] = target; return; }
        if (target < from || target - from < 2) {
            shown[name] = target;
            el.textContent = target.toLocaleString();
            return;
        }
        const start = performance.now();
        const step = now => {
            const t = Math.min(1, (now - start) / 600);
            shown[name] = Math.round(from + (target - from) * t);
            el.textContent = shown[name].toLocaleString();
            if (t < 1) requestAnimationFrame(step); else shown[name] = target;
        };
        requestAnimationFrame(step);
    }

    function renderAllStats() { Object.keys(STAT_EL).forEach(renderStat); }

    function applyServerStats(data) {
        if (!data || data.total_all === undefined) return;
        serverStats = {
            durood_global: Number(data.durood_global),
            tasbih_fatima_cycles: Number(data.tasbih_fatima_cycles),
            total_all: Number(data.total_all)
        };
        renderAllStats();
    }

    function pollStats() {
        if (document.hidden) return;
        fetch(STATS_URL, { cache: 'no-store' }).then(r => r.json()).then(applyServerStats).catch(() => {});
    }

    const CIRCUMFERENCE = 722.5; // 2 * PI * 115

    // Preset Audio Clips (Pre-loaded in browser cache for 0ms latency)
    const audioClips = {
        subhanallah: new Audio('/audio/subhanallah.mp3'),
        alhamdulillah: new Audio('/audio/alhamdulillah.mp3'),
        allahuakbar: new Audio('/audio/allahuakbar.mp3'),
        durood: new Audio('/audio/durood.mp3'),
        astaghfirullah: new Audio('/audio/astaghfirullah.mp3'),
        kalima: new Audio('/audio/kalima.mp3'),
        hasbunallah: new Audio('/audio/hasbunallah.mp3'),
        lahawla: new Audio('/audio/lahawla.mp3'),
        ayatulkursi: new Audio('/audio/ayatulkursi.mp3')
    };

    // Pre-set volume & preload
    Object.values(audioClips).forEach(audio => {
        audio.preload = 'auto';
        audio.volume = 0.95;
    });

    // Preset Configurations
    const MODES = {
        fatima: {
            target: 100,
            phases: [
                { limit: 33, clip: 'subhanallah', arabic: 'سُبْحَانَ ٱللَّٰهِ', trans: 'SubhanAllah • سبحان اللہ', mean: 'Glory be to Allah (33 times)' },
                { limit: 66, clip: 'alhamdulillah', arabic: 'ٱلْحَمْدُ لِلَّٰهِ', trans: 'Alhamdulillah • الحمد لله', mean: 'All praise is due to Allah (33 times)' },
                { limit: 100, clip: 'allahuakbar', arabic: 'ٱللَّٰهُ أَكْبَرُ', trans: 'Allahu Akbar • اللہ اکبر', mean: 'Allah is the Greatest (34 times)' }
            ]
        },
        durood: {
            target: 100,
            clip: 'durood',
            arabic: 'اللَّهُمَّ صَلِّ عَلَى مُحَمَّدٍ وَآلِ مُحَمَّدٍ',
            trans: 'Allahumma Salli Ala Muhammadin wa Aali Muhammad',
            mean: 'O Allah! Send blessings upon Muhammad and the Family of Muhammad'
        },
        custom: {
            target: 100,
            dhikr: {
                'astaghfirullah': { clip: 'astaghfirullah', arabic: 'أَسْتَغْفِرُ ٱللَّٰهَ', trans: 'Astaghfirullah', mean: 'I seek forgiveness from Allah' },
                'kalima': { clip: 'kalima', arabic: 'لَا إِلَٰهَ إِلَّا ٱللَّٰهُ', trans: 'La Ilaha Illallah', mean: 'There is no deity except Allah' },
                'hasbunallah': { clip: 'hasbunallah', arabic: 'حَسْبُنَا اللَّهُ وَنِعْمَ الْوَكِيلُ', trans: 'Hasbunallahu wa ni\'mal wakeel', mean: 'Sufficient for us is Allah, the best Disposer of affairs' },
                'lahawla': { clip: 'lahawla', arabic: 'لَا حَوْلَ وَلَا قُوَّةَ إِلَّا بِٱللَّٰهِ', trans: 'La hawla wa la quwwata illa billah', mean: 'There is no power nor strength except with Allah' },
                'ayatul-kursi': { clip: 'ayatulkursi', arabic: 'ٱللَّٰهُ لَا إِلَٰهَ إِلَّا هُوَ ٱلْحَيُّ ٱلْقَيُّومُ', trans: 'Ayatul Kursi', mean: 'The Throne Verse' }
            }
        }
    };

    // Load LocalStorage State
    function loadSavedState() {
        try {
            const saved = JSON.parse(localStorage.getItem('shajjra_tasbeeh_state') || '{}');
            const todayStr = new Date().toISOString().slice(0, 10);

            if (saved.todayDate === todayStr) {
                document.getElementById('today-total').textContent = (saved.todayTotal || 0).toLocaleString();
            } else {
                document.getElementById('today-total').textContent = '0';
            }

            document.getElementById('lifetime-total').textContent = (saved.lifetimeTotal || 0).toLocaleString();
            document.getElementById('streak-days').textContent = (saved.streak || 1) + ' days';

            voiceEnabled = saved.voice !== undefined ? saved.voice : true;
            soundEnabled = saved.sound !== undefined ? saved.sound : true;
            vibrationEnabled = saved.vibrate !== undefined ? saved.vibrate : true;

            // Reciter name
            const savedName = localStorage.getItem('shajjra_reciter_name') || '';
            const input = document.getElementById('reciter-name-input');
            const modalInput = document.getElementById('modal-reciter-name');
            if (savedName) {
                reciterName = savedName;
                if (input) input.value = savedName;
                if (modalInput) modalInput.value = savedName;
            } else if (input && input.value) {
                reciterName = input.value.trim();
            }

            updateToggleButtons();
        } catch(e) {}
    }

    function saveState(taps) {
        try {
            const todayStr = new Date().toISOString().slice(0, 10);
            const saved = JSON.parse(localStorage.getItem('shajjra_tasbeeh_state') || '{}');

            let todayTotal = (saved.todayDate === todayStr ? (saved.todayTotal || 0) : 0) + taps;
            let lifetimeTotal = (saved.lifetimeTotal || 0) + taps;

            let streak = saved.streak || 1;
            if (saved.todayDate && saved.todayDate !== todayStr) {
                const prev = new Date(saved.todayDate);
                const curr = new Date(todayStr);
                const diffDays = Math.round((curr - prev) / (1000 * 60 * 60 * 24));
                streak = diffDays === 1 ? streak + 1 : 1;
            }

            const state = {
                todayDate: todayStr,
                todayTotal: todayTotal,
                lifetimeTotal: lifetimeTotal,
                streak: streak,
                voice: voiceEnabled,
                sound: soundEnabled,
                vibrate: vibrationEnabled
            };

            localStorage.setItem('shajjra_tasbeeh_state', JSON.stringify(state));
            document.getElementById('today-total').textContent = todayTotal.toLocaleString();
            document.getElementById('lifetime-total').textContent = lifetimeTotal.toLocaleString();
            document.getElementById('streak-days').textContent = streak + ' days';
        } catch(e) {}
    }

    // Name change listeners
    window.onReciterNameChange = function() {
        const input = document.getElementById('reciter-name-input');
        if (input) {
            reciterName = input.value.trim();
            localStorage.setItem('shajjra_reciter_name', reciterName);
            const modalInput = document.getElementById('modal-reciter-name');
            if (modalInput) modalInput.value = reciterName;
        }
    };

    window.onModalNameChange = function(val) {
        reciterName = (val || '').trim();
        localStorage.setItem('shajjra_reciter_name', reciterName);
        const input = document.getElementById('reciter-name-input');
        if (input) input.value = reciterName;
        drawAchievementCard();
    };

    // Voice recitation playback (supports all Fatima, Durood & Free Dhikr phrases)
    function playRecitationVoice() {
        if (!voiceEnabled) return;
        try {
            let clipKey = null;
            if (currentMode === 'fatima') {
                if (count <= 33) clipKey = 'subhanallah';
                else if (count <= 66) clipKey = 'alhamdulillah';
                else clipKey = 'allahuakbar';
            } else if (currentMode === 'durood') {
                clipKey = 'durood';
            } else if (currentMode === 'custom') {
                const sel = document.getElementById('custom-dhikr-select').value;
                clipKey = (MODES.custom.dhikr[sel] && MODES.custom.dhikr[sel].clip) || null;
            }

            if (clipKey && audioClips[clipKey]) {
                const audio = audioClips[clipKey];
                audio.currentTime = 0;
                audio.play().catch(function() {});
            }
        } catch(e) {}
    }

    // Web Audio Synthesizer (Mechanical Bead Click Tick)
    let audioCtx = null;
    function playClickSound() {
        if (!soundEnabled) return;
        try {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();

            osc.type = 'sine';
            osc.frequency.setValueAtTime(650, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(180, audioCtx.currentTime + 0.04);

            gain.gain.setValueAtTime(0.25, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.04);

            osc.connect(gain);
            gain.connect(audioCtx.destination);

            osc.start();
            osc.stop(audioCtx.currentTime + 0.04);
        } catch(e) {}
    }

    function triggerHaptic(type) {
        if (!vibrationEnabled || !navigator.vibrate) return;
        try {
            if (type === 'milestone') {
                navigator.vibrate([50, 100, 50]);
            } else {
                navigator.vibrate(24);
            }
        } catch(e) {}
    }

    // Update Progress Ring
    function updateProgressRing() {
        const ring = document.getElementById('progress-ring');
        const countDisplay = document.getElementById('current-count');

        countDisplay.textContent = count;

        let pct = Math.min(count / target, 1);
        let offset = CIRCUMFERENCE - (pct * CIRCUMFERENCE);
        ring.style.strokeDashoffset = offset;
    }

    // Mode Switcher
    window.switchMode = function(mode) {
        currentMode = mode;
        count = 0;

        ['fatima', 'durood', 'custom'].forEach(m => {
            const btn = document.getElementById('tab-' + m);
            if (m === mode) {
                btn.style.background = '#c9a227';
                btn.style.color = '#060f22';
                btn.style.boxShadow = '0 2px 8px rgba(0,0,0,0.4)';
            } else {
                btn.style.background = 'transparent';
                btn.style.color = '#cbd5e1';
                btn.style.boxShadow = 'none';
            }
        });

        const fatimaPills = document.getElementById('fatima-phase-pills');
        const customControls = document.getElementById('custom-dhikr-controls');

        if (mode === 'fatima') {
            fatimaPills.style.display = 'flex';
            customControls.style.display = 'none';
            target = 100;
            document.getElementById('target-label').textContent = 'Target: 100';
            updateFatimaPhase(0);
        } else if (mode === 'durood') {
            fatimaPills.style.display = 'none';
            customControls.style.display = 'none';
            target = 100;
            document.getElementById('target-label').textContent = 'Global Daily Goal: 100';
            document.getElementById('arabic-text').textContent = MODES.durood.arabic;
            document.getElementById('transliteration').textContent = MODES.durood.trans;
            document.getElementById('english-meaning').textContent = MODES.durood.mean;
        } else {
            fatimaPills.style.display = 'none';
            customControls.style.display = 'block';
            target = 100;
            document.getElementById('target-label').textContent = 'Target: 100';
            onCustomDhikrChange();
        }

        updateProgressRing();
    };

    function updateFatimaPhase(val) {
        const sub = document.getElementById('pill-subhanallah');
        const alm = document.getElementById('pill-alhamdulillah');
        const akb = document.getElementById('pill-allahuakbar');

        const activeStyle = 'padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 700; border: 1px solid #c9a227; background: #c9a227; color: #060f22; transition: all 0.2s ease;';
        const inactiveStyle = 'padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 500; border: 1px solid rgba(201, 162, 39, 0.3); background: transparent; color: #94a3b8; transition: all 0.2s ease;';

        if (val < 33) {
            sub.style.cssText = activeStyle;
            alm.style.cssText = inactiveStyle;
            akb.style.cssText = inactiveStyle;
            document.getElementById('arabic-text').textContent = MODES.fatima.phases[0].arabic;
            document.getElementById('transliteration').textContent = MODES.fatima.phases[0].trans;
            document.getElementById('english-meaning').textContent = MODES.fatima.phases[0].mean;
        } else if (val < 66) {
            sub.style.cssText = inactiveStyle;
            alm.style.cssText = activeStyle;
            akb.style.cssText = inactiveStyle;
            document.getElementById('arabic-text').textContent = MODES.fatima.phases[1].arabic;
            document.getElementById('transliteration').textContent = MODES.fatima.phases[1].trans;
            document.getElementById('english-meaning').textContent = MODES.fatima.phases[1].mean;
        } else {
            sub.style.cssText = inactiveStyle;
            alm.style.cssText = inactiveStyle;
            akb.style.cssText = activeStyle;
            document.getElementById('arabic-text').textContent = MODES.fatima.phases[2].arabic;
            document.getElementById('transliteration').textContent = MODES.fatima.phases[2].trans;
            document.getElementById('english-meaning').textContent = MODES.fatima.phases[2].mean;
        }
    }

    window.onCustomDhikrChange = function() {
        const sel = document.getElementById('custom-dhikr-select').value;
        const info = MODES.custom.dhikr[sel] || MODES.custom.dhikr['astaghfirullah'];
        document.getElementById('arabic-text').textContent = info.arabic;
        document.getElementById('transliteration').textContent = info.trans;
        document.getElementById('english-meaning').textContent = info.mean;
    };

    // Primary Tap Handler
    window.handleTap = function() {
        const nudge = document.getElementById('tasbeeh-tap-nudge');
        if (nudge && nudge.style.opacity !== '0') {
            nudge.style.opacity = '0';
            nudge.style.transform = 'translateY(-4px)';
            setTimeout(function() { nudge.style.display = 'none'; }, 350);
        }
        count++;

        // 1. Spoken voice recitation (all modes)
        playRecitationVoice();

        // 2. Mechanical tick sound
        playClickSound();

        // 3. Tactile haptic vibration
        triggerHaptic('tap');

        if (currentMode === 'fatima') {
            updateFatimaPhase(count);
        }

        // 4. Queue taps for the server (key fixed now) and update the live banner instantly
        if (currentMode === 'durood') {
            queueTap('durood_global');
        } else if (currentMode === 'custom') {
            queueTap('dhikr_general');
        } else {
            queueTap('tasbih_fatima_taps');
            if (count >= target) queueTap('tasbih_fatima_cycles');
        }
        renderAllStats();

        updateProgressRing();
        saveState(1);

        // Check Milestone completion
        if (count >= target) {
            triggerHaptic('milestone');
            showMilestoneModal();
        }

        scheduleBatchSync();
    };

    function queueTap(key) {
        pending[key] = (pending[key] || 0) + 1;
    }

    function scheduleBatchSync() {
        if (syncTimer) clearTimeout(syncTimer);
        syncTimer = setTimeout(flushPending, 1000);
    }

    // Send everything queued. `leaving` uses keepalive so taps survive tab close / navigation.
    function flushPending(leaving) {
        if (syncTimer) { clearTimeout(syncTimer); syncTimer = null; }
        Object.keys(pending).forEach(function(key) {
            let left = pending[key];
            delete pending[key];
            while (left > 0) {
                const amount = Math.min(left, 1000);
                left -= amount;
                sendBatch(key, amount, leaving === true);
            }
        });
    }

    function sendBatch(key, amount, keepalive) {
        inflight[key] = (inflight[key] || 0) + amount;
        fetch(SYNC_URL, {
            method: 'POST',
            keepalive: keepalive,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken()
            },
            body: JSON.stringify({ key: key, amount: amount })
        })
        .then(res => { if (!res.ok) throw new Error('sync failed'); return res.json(); })
        .then(data => {
            inflight[key] -= amount;
            applyServerStats(data);
        })
        .catch(() => {
            // Put the taps back so the next flush retries them
            inflight[key] -= amount;
            pending[key] = (pending[key] || 0) + amount;
            if (!keepalive) setTimeout(scheduleBatchSync, 5000);
        });
    }

    // Live updates: poll while visible, flush when the tab is hidden or closed
    setInterval(pollStats, 5000);
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) flushPending(true); else pollStats();
    });
    window.addEventListener('pagehide', function() { flushPending(true); });

    // Reset Counter
    window.resetCounter = function() {
        count = 0;
        if (currentMode === 'fatima') updateFatimaPhase(0);
        updateProgressRing();
    };

    // Toggles
    window.toggleVoice = function() {
        voiceEnabled = !voiceEnabled;
        updateToggleButtons();
        saveState(0);
    };

    window.toggleSound = function() {
        soundEnabled = !soundEnabled;
        updateToggleButtons();
        saveState(0);
    };

    window.toggleVibration = function() {
        vibrationEnabled = !vibrationEnabled;
        updateToggleButtons();
        saveState(0);
    };

    function updateToggleButtons() {
        const voiceBtn = document.getElementById('voice-btn');
        voiceBtn.innerHTML = voiceEnabled ? '<span>🗣️</span> Voice: On' : '<span>🤐</span> Voice: Off';
        voiceBtn.style.background = voiceEnabled ? 'rgba(201, 162, 39, 0.25)' : '#0c152a';
        voiceBtn.style.color = voiceEnabled ? '#facc15' : '#94a3b8';
        voiceBtn.style.borderColor = voiceEnabled ? 'rgba(201, 162, 39, 0.45)' : '#334155';

        const sBtn = document.getElementById('sound-btn');
        sBtn.innerHTML = soundEnabled ? '<span>🔔</span> Tick' : '<span>🔕</span> Mute';
        sBtn.style.background = soundEnabled ? 'rgba(201, 162, 39, 0.15)' : '#0c152a';
        sBtn.style.color = soundEnabled ? '#facc15' : '#94a3b8';
        sBtn.style.borderColor = soundEnabled ? 'rgba(201, 162, 39, 0.3)' : '#334155';

        const vBtn = document.getElementById('vibrate-btn');
        vBtn.innerHTML = vibrationEnabled ? '<span>📳</span> Haptics' : '<span>📴</span> Silent';
        vBtn.style.background = vibrationEnabled ? 'rgba(201, 162, 39, 0.15)' : '#0c152a';
        vBtn.style.color = vibrationEnabled ? '#facc15' : '#94a3b8';
        vBtn.style.borderColor = vibrationEnabled ? 'rgba(201, 162, 39, 0.3)' : '#334155';
    }

    // =========================================================================
    // 1080x1080 HIGH-RES CANVAS ACHIEVEMENT CARD GENERATOR (WITH NAME)
    // =========================================================================
    function drawAchievementCard() {
        const canvas = document.getElementById('milestone-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const W = 1080;
        const H = 1080;

        // 1. Background radial gradient (Deep Royal Navy)
        const bgGrad = ctx.createRadialGradient(W/2, H/2, 100, W/2, H/2, 750);
        bgGrad.addColorStop(0, '#0c1833');
        bgGrad.addColorStop(0.65, '#070e1e');
        bgGrad.addColorStop(1, '#02050c');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        // 2. Subtle Islamic Geometry / Arch Backing
        ctx.save();
        ctx.strokeStyle = 'rgba(201, 162, 39, 0.12)';
        ctx.lineWidth = 1;
        for (let r = 180; r <= 520; r += 60) {
            ctx.beginPath();
            ctx.arc(W/2, H/2, r, 0, Math.PI * 2);
            ctx.stroke();
        }
        ctx.restore();

        // 3. Ornate Double Gold Borders
        ctx.save();
        ctx.lineWidth = 5;
        const goldGrad = ctx.createLinearGradient(0, 0, W, H);
        goldGrad.addColorStop(0, '#ffe58f');
        goldGrad.addColorStop(0.3, '#d4af37');
        goldGrad.addColorStop(0.7, '#8c6b12');
        goldGrad.addColorStop(1, '#ffe58f');
        ctx.strokeStyle = goldGrad;
        ctx.strokeRect(36, 36, W - 72, H - 72);

        // Inner thin border
        ctx.lineWidth = 1.5;
        ctx.strokeStyle = 'rgba(245, 222, 120, 0.55)';
        ctx.strokeRect(52, 52, W - 104, H - 104);

        // Corner Ornaments
        const drawCorner = (x, y, flipX, flipY) => {
            ctx.save();
            ctx.translate(x, y);
            ctx.scale(flipX, flipY);
            ctx.strokeStyle = '#e5c158';
            ctx.lineWidth = 2.5;
            ctx.beginPath();
            ctx.moveTo(0, 0);
            ctx.lineTo(40, 0);
            ctx.moveTo(0, 0);
            ctx.lineTo(0, 40);
            ctx.stroke();

            ctx.fillStyle = '#facc15';
            ctx.beginPath();
            ctx.arc(15, 15, 4, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        };
        drawCorner(52, 52, 1, 1);
        drawCorner(W - 52, 52, -1, 1);
        drawCorner(52, H - 52, 1, -1);
        drawCorner(W - 52, H - 52, -1, -1);
        ctx.restore();

        // 4. Header: Shajjra Branding
        ctx.textAlign = 'center';
        ctx.fillStyle = '#facc15';
        ctx.font = 'bold 24px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, serif';
        ctx.fillText('SHAJJRA.COM', W/2, 95);

        ctx.fillStyle = 'rgba(241, 245, 249, 0.75)';
        ctx.font = '14px serif';
        ctx.fillText('The Living Family Archive & Spiritual Registry • خاندانی شجرہ نسب و اذکار', W/2, 122);

        // Thin separator
        ctx.strokeStyle = 'rgba(201, 162, 39, 0.35)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(W/2 - 180, 142);
        ctx.lineTo(W/2 + 180, 142);
        ctx.stroke();

        // 5. Mubarak Banner
        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 50px serif, "Amiri", "Noto Naskh Arabic"';
        ctx.fillText('مُبَارَکٌ لَکُمْ', W/2, 205);

        ctx.fillStyle = '#facc15';
        ctx.font = '22px serif, "Amiri"';
        ctx.fillText('تَقَبَّلَ ٱللَّٰهُ مِنَّا وَمِنكُمُ ٱلصَّالِحَاتِ', W/2, 242);

        ctx.fillStyle = 'rgba(255, 255, 255, 0.9)';
        ctx.font = 'bold 15px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
        ctx.fillText('✨ SPIRITUAL MILESTONE REACHED • ہدف مکمل ہوا ✨', W/2, 276);

        // 6. Central Glowing Medallion (Circle at 540, 405, radius 95)
        const medalY = 405;
        const medalR = 95;

        ctx.save();
        ctx.shadowColor = 'rgba(212, 169, 44, 0.7)';
        ctx.shadowBlur = 30;

        const medalGrad = ctx.createRadialGradient(W/2 - 25, medalY - 25, 10, W/2, medalY, medalR);
        medalGrad.addColorStop(0, '#fff3a8');
        medalGrad.addColorStop(0.35, '#edd166');
        medalGrad.addColorStop(0.75, '#c9a227');
        medalGrad.addColorStop(1, '#8a6808');
        ctx.fillStyle = medalGrad;
        ctx.beginPath();
        ctx.arc(W/2, medalY, medalR, 0, Math.PI * 2);
        ctx.fill();

        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 4;
        ctx.stroke();
        ctx.restore();

        // Inside Medallion: Count & Text
        const displayCount = count > 0 ? count : 100;
        ctx.fillStyle = '#060f22';
        ctx.font = '900 74px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
        ctx.fillText(displayCount.toString(), W/2, medalY + 22);

        ctx.fillStyle = '#261902';
        ctx.font = 'bold 12px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
        ctx.fillText('RECITATIONS COMPLETED', W/2, medalY + 48);

        // 7. Personal Reciter Dedication Crest (Name Bar)
        const currentReciter = reciterName || (document.getElementById('reciter-name-input') ? document.getElementById('reciter-name-input').value.trim() : '');
        const namePillY = 530;
        const namePillW = 600;
        const namePillH = 44;
        const namePillX = (W - namePillW) / 2;

        ctx.save();
        ctx.fillStyle = 'rgba(201, 162, 39, 0.16)';
        ctx.strokeStyle = 'rgba(201, 162, 39, 0.55)';
        ctx.lineWidth = 1.5;

        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(namePillX, namePillY, namePillW, namePillH, 22);
        } else {
            ctx.rect(namePillX, namePillY, namePillW, namePillH);
        }
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = '#facc15';
        ctx.font = 'bold 18px -apple-system, BlinkMacSystemFont, "Segoe UI", serif';
        const nameText = currentReciter
            ? '✦ RECITED BY: ' + currentReciter.toUpperCase() + ' • عقیدت مند ✦'
            : '✦ DEDICATED RECITATION FOR ISAL-E-SAWAB ✦';
        ctx.fillText(nameText, W/2, namePillY + 28);
        ctx.restore();

        // 8. Dhikr Details Card Box (y = 600, height = 185)
        const boxY = 600;
        const boxH = 185;
        const boxW = 880;
        const boxX = (W - boxW) / 2;

        ctx.save();
        ctx.fillStyle = 'rgba(11, 20, 42, 0.88)';
        ctx.strokeStyle = 'rgba(201, 162, 39, 0.6)';
        ctx.lineWidth = 1.5;

        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(boxX, boxY, boxW, boxH, 16);
        } else {
            ctx.rect(boxX, boxY, boxW, boxH);
        }
        ctx.fill();
        ctx.stroke();
        ctx.restore();

        let titleAr = '';
        let subtitleEn = '';
        let detailsText = '';
        let quoteText = '';
        let quoteRef = '';

        if (currentMode === 'fatima') {
            titleAr = 'تسبیح فاطمۃ الزہراء (سلام اللہ علیہا)';
            subtitleEn = 'Tasbih-e-Fatima (S.A) • 100-Cycle Completed';
            detailsText = '33x SubhanAllah  •  33x Alhamdulillah  •  34x Allahu Akbar';
            quoteText = '"Shall I not guide you to what is better for you than a servant? Glorify Allah 33 times, praise Him 33 times, and magnify Him 34 times."';
            quoteRef = '— Holy Prophet Muhammad ﷺ (Sahih al-Bukhari 3113)';
        } else if (currentMode === 'durood') {
            titleAr = 'اللَّهُمَّ صَلِّ عَلَى مُحَمَّدٍ وَآلِ مُحَمَّدٍ';
            subtitleEn = 'Global Durood Sharif Collective • صلوات';
            detailsText = '100 Salawat upon Prophet Muhammad ﷺ & the Noble Ahl al-Bayt';
            quoteText = '"Whoever sends blessings upon me once, Allah sends blessings upon him tenfold, erases ten sins, and raises him ten degrees."';
            quoteRef = '— Holy Prophet Muhammad ﷺ (Sahih Muslim 408)';
        } else {
            const sel = document.getElementById('custom-dhikr-select') ? document.getElementById('custom-dhikr-select').value : 'astaghfirullah';
            titleAr = (MODES.custom.dhikr[sel] && MODES.custom.dhikr[sel].arabic) || 'أَسْتَغْفِرُ ٱللَّٰهَ';
            subtitleEn = 'Daily Adhkar & Tasbeeh Record • استغفار و ذکر';
            detailsText = displayCount + ' Recitations Completed with Sincerity and Contemplation';
            quoteText = '"The most beloved speech to Allah consists of four: SubhanAllah, Alhamdulillah, La ilaha illallah, and Allahu Akbar."';
            quoteRef = '— Sahih Muslim';
        }

        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 30px serif, "Amiri", "Noto Naskh Arabic"';
        ctx.fillText(titleAr, W/2, boxY + 46);

        ctx.fillStyle = '#facc15';
        ctx.font = 'bold 19px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
        ctx.fillText(subtitleEn, W/2, boxY + 84);

        ctx.fillStyle = '#e2e8f0';
        ctx.font = '16px serif';
        ctx.fillText(detailsText, W/2, boxY + 124);

        ctx.fillStyle = 'rgba(250, 204, 21, 0.9)';
        ctx.font = 'bold 12px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
        ctx.fillText('CONTRIBUTED TO SHARIF COMMUNITY COLLECTIVE', W/2, boxY + 156);

        // 9. Prophetic Hadith / Wisdom Section (y = 810 to 885)
        ctx.fillStyle = 'rgba(241, 245, 249, 0.9)';
        ctx.font = 'italic 16px serif';
        ctx.fillText(quoteText, W/2, 825);

        ctx.fillStyle = '#facc15';
        ctx.font = 'bold 15px serif';
        ctx.fillText(quoteRef, W/2, 852);

        // 10. Bottom Footer Bar (y = 900 to 1020)
        ctx.strokeStyle = 'rgba(201, 162, 39, 0.35)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(80, 930);
        ctx.lineTo(W - 80, 930);
        ctx.stroke();

        const todayStr = new Date().toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });

        ctx.textAlign = 'left';
        ctx.fillStyle = '#94a3b8';
        ctx.font = '14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
        ctx.fillText('📅 ' + todayStr, 80, 975);

        ctx.textAlign = 'center';
        ctx.fillStyle = '#facc15';
        ctx.font = 'bold 14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
        ctx.fillText('VERIFIED SPIRITUAL RECORD • SHAJJRA.COM/TASBEEH', W/2, 975);

        ctx.textAlign = 'right';
        ctx.fillStyle = '#94a3b8';
        ctx.font = '14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
        ctx.fillText('45 Generations Ahl al-Bayt Registry', W - 80, 975);

        // Update Image Element in modal
        const imgPreview = document.getElementById('milestone-image-preview');
        if (imgPreview) {
            imgPreview.src = canvas.toDataURL('image/png');
        }
    }

    // =========================================================================
    // CONFETTI ANIMATION
    // =========================================================================
    function launchCelebrationConfetti() {
        const c = document.getElementById('confetti-canvas');
        if (!c) return;
        const ctx = c.getContext('2d');
        c.width = c.offsetWidth || 500;
        c.height = c.offsetHeight || 600;

        const particles = [];
        const colors = ['#facc15', '#e5c158', '#38bdf8', '#34d399', '#f472b6', '#ffffff'];

        for (let i = 0; i < 90; i++) {
            particles.push({
                x: c.width / 2,
                y: c.height / 3,
                vx: (Math.random() - 0.5) * 14,
                vy: (Math.random() - 0.8) * 12,
                size: Math.random() * 8 + 4,
                color: colors[Math.floor(Math.random() * colors.length)],
                rotation: Math.random() * 360,
                rotSpeed: (Math.random() - 0.5) * 10,
                opacity: 1
            });
        }

        let start = null;
        function animate(t) {
            if (!start) start = t;
            const progress = t - start;
            ctx.clearRect(0, 0, c.width, c.height);

            particles.forEach(p => {
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.25;
                p.rotation += p.rotSpeed;
                p.opacity = Math.max(0, 1 - progress / 2600);

                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.rotate((p.rotation * Math.PI) / 180);
                ctx.fillStyle = p.color;
                ctx.globalAlpha = p.opacity;
                ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 1.4);
                ctx.restore();
            });

            if (progress < 2600) {
                requestAnimationFrame(animate);
            } else {
                ctx.clearRect(0, 0, c.width, c.height);
            }
        }
        requestAnimationFrame(animate);
    }

    // =========================================================================
    // MODAL & DIRECT WHATSAPP SHARING
    // =========================================================================
    window.openMilestoneCardModal = function() {
        showMilestoneModal();
    };

    function showMilestoneModal() {
        const modal = document.getElementById('milestone-modal');
        const text = document.getElementById('modal-milestone-text');
        const modalNameInput = document.getElementById('modal-reciter-name');

        if (modalNameInput) {
            modalNameInput.value = reciterName;
        }

        const namePrefix = reciterName ? ('Mubarak, ' + reciterName + '! ') : 'Mubarak! ';

        if (currentMode === 'fatima') {
            text.textContent = namePrefix + 'Alhamdulillah! You completed a 100-cycle of Tasbih-e-Fatima (33 SubhanAllah, 33 Alhamdulillah, 34 Allahu Akbar).';
        } else if (currentMode === 'durood') {
            text.textContent = namePrefix + 'Alhamdulillah! You sent 100 Salawat upon Prophet Muhammad ﷺ & Ahl al-Bayt and contributed to the global collective.';
        } else {
            text.textContent = namePrefix + 'Alhamdulillah! You reached your goal of ' + (count || target) + ' Dhikr recitations.';
        }

        // 1. Draw High-Res Achievement Card with Reciter Name
        drawAchievementCard();

        // 2. Display Modal (explicit flex display)
        modal.style.display = 'flex';

        // 3. Trigger Confetti
        setTimeout(launchCelebrationConfetti, 100);
    }

    window.closeMilestoneModal = function() {
        const modal = document.getElementById('milestone-modal');
        if (modal) modal.style.display = 'none';
        resetCounter();
    };

    // Share Directly to WhatsApp (Auto-downloads card, copies to clipboard & opens WhatsApp with rich message & CTA link)
    window.shareAchievementToWhatsApp = function() {
        const displayCount = count > 0 ? count : 100;
        let dhikrName = currentMode === 'fatima'
            ? 'Tasbih-e-Fatima (33 SubhanAllah, 33 Alhamdulillah, 34 Allahu Akbar)'
            : (currentMode === 'durood' ? 'Global Durood Sharif (100 Salawat upon Prophet Muhammad ﷺ & Ahl al-Bayt)' : 'Daily Dhikr');

        const reciterHeading = reciterName ? ('*' + reciterName + '* has completed') : 'I have completed';

        let shareText = '✨ *مُبَارَکٌ لَکُمْ • Alhamdulillah!* ✨\n\n' +
            reciterHeading + ' ' + displayCount + ' recitations of ' + dhikrName + ' on Shajjra.\n\n' +
            '🌟 _"Shall I not teach you something better than what you asked for? Recite SubhanAllah 33 times, Alhamdulillah 33 times, and Allahu Akbar 34 times."_\n— *Holy Prophet Muhammad ﷺ (Sahih al-Bukhari 3113)*\n\n' +
            '👉 *Recite online with spoken Arabic audio, mobile haptics & get your personalized achievement card here:*\nhttps://shajjra.com/tasbeeh';

        // 1. Always download the PNG achievement card so user has it instantly
        downloadAchievementCard();

        // 2. Try copying to clipboard for 1-click paste (Cmd+V / Ctrl+V in WhatsApp Web)
        const canvas = document.getElementById('milestone-canvas');
        if (canvas && navigator.clipboard && window.ClipboardItem) {
            canvas.toBlob(function(blob) {
                if (blob) {
                    navigator.clipboard.write([
                        new ClipboardItem({ 'image/png': blob })
                    ]).catch(function() {});
                }
            }, 'image/png');
        }

        // 3. Open WhatsApp directly (no OS share sheets)
        const waUrl = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(shareText);
        window.open(waUrl, '_blank');
    };

    // Direct PNG Download
    window.downloadAchievementCard = function() {
        const canvas = document.getElementById('milestone-canvas');
        if (!canvas) return;
        const displayCount = count > 0 ? count : 100;
        const safeName = (reciterName || 'reciter').replace(/[^a-zA-Z0-9_-]/g, '-').toLowerCase();
        const a = document.createElement('a');
        a.download = 'shajjra-tasbeeh-' + safeName + '-' + displayCount + '-mubarak.png';
        a.href = canvas.toDataURL('image/png');
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    };

    // Copy Image to Clipboard
    window.copyAchievementImage = function() {
        const canvas = document.getElementById('milestone-canvas');
        if (!canvas || !navigator.clipboard || !window.ClipboardItem) {
            downloadAchievementCard();
            alert('Image downloaded! You can attach it directly to WhatsApp.');
            return;
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            navigator.clipboard.write([
                new ClipboardItem({ 'image/png': blob })
            ]).then(function() {
                const btn = document.getElementById('btn-copy-card');
                if (btn) btn.innerHTML = '<span>✅</span> Copied! Paste in WhatsApp';
                setTimeout(function() {
                    if (btn) btn.innerHTML = '<span>📋</span> Copy Image';
                }, 2500);
            }).catch(function() {
                downloadAchievementCard();
            });
        }, 'image/png');
    };

    // Standard WhatsApp Text Share from main bar
    window.shareWhatsApp = function() {
        window.openMilestoneCardModal();
    };

    // Keyboard Spacebar listener for desktop
    window.addEventListener('keydown', function(e) {
        if (e.code === 'Space' && e.target === document.body) {
            e.preventDefault();
            handleTap();
        }
    });

    // Initialize
    loadSavedState();
    updateProgressRing();
})();
</script>
@endpush

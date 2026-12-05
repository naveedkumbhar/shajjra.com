@extends('layouts.modern')

@section('title', 'Online Isal-e-Sawab & Islamic Memorials (یادِ رفتگاں) – Dedicate Fatiha & Durood | Shajjra')
@section('meta_description', 'Send Isal-e-Sawab online for deceased parents and ancestors. Recite Surah Al-Fatiha, Durood Sharif, Surah Yaseen & Dua-e-Maghfirat, track collective family prayers, and explore Islamic memorials on Shajjra.')
@section('canonical', route('memorials.index'))

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "Online Isal-e-Sawab & Islamic Memorials Directory (یادِ رفتگاں)",
    "description": "Shajjra Islamic memorials directory enabling families to remember deceased ancestors respectfully, recite Surah Al-Fatiha, Durood Sharif, and Surah Yaseen, and track collective Isal-e-Sawab prayers.",
    "url": "{{ route('memorials.index') }}",
    "breadcrumb": {
        "@type": "BreadcrumbList",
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
                "name": "Online Isal-e-Sawab & Memorials (یادِ رفتگاں)",
                "item": "{{ route('memorials.index') }}"
            }
        ]
    }
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How do I send Isal-e-Sawab online for a deceased family member?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Open any ancestor's memorial profile in the Shajjra Memorials Directory, choose a recitation such as Surah Al-Fatiha, Durood Sharif, Surah Yaseen, or Dua-e-Maghfirat, recite it with the built-in Arabic and Urdu text, and tap confirm to add your recitation to the collective family prayer count."
            }
        },
        {
            "@type": "Question",
            "name": "What recitations are best for Isal-e-Sawab for deceased parents and ancestors?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Commonly recommended recitations for Isal-e-Sawab include Surah Al-Fatiha, Durood Sharif, Surah Al-Ikhlas (three times), Surah Yaseen, Ayatul Kursi, and sincere Dua-e-Maghfirat asking Allah to grant forgiveness and elevated ranks to the departed soul."
            }
        },
        {
            "@type": "Question",
            "name": "Can I invite family members to join collective Fatiha or Quran Khwani via WhatsApp?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Every memorial profile on Shajjra includes a WhatsApp share button and downloadable memorial card so relatives across cities and countries can join together in reciting Fatiha, Durood, and Surah Yaseen."
            }
        }
    ]
}
</script>
@endsection

@section('content')
<style>
.memorial-hero {
    background: radial-gradient(circle at 50% 0%, #0d2e24 0%, #081d17 45%, #051410 100%) !important;
    border: 2px solid rgba(212, 175, 55, 0.45) !important;
    box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.5), inset 0 0 40px rgba(6, 78, 59, 0.35) !important;
}
.memorial-card-item {
    background: linear-gradient(180deg, #0b241c 0%, #071712 100%) !important;
    border: 1px solid rgba(212, 175, 55, 0.3) !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3) !important;
    transition: all 0.25s ease !important;
}
.memorial-card-item:hover {
    border-color: rgba(212, 175, 55, 0.7) !important;
    transform: translateY(-2px) !important;
}
.guide-btn-primary {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    border-radius: 9999px !important;
    background: linear-gradient(135deg, #f5d676 0%, #d4af37 50%, #f5d676 100%) !important;
    color: #071914 !important;
    padding: 10px 20px !important;
    font-size: 13.5px !important;
    font-weight: 800 !important;
    border: 2px solid #ffffff !important;
    box-shadow: 0 4px 18px rgba(212, 175, 55, 0.6) !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
}
.guide-btn-primary:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 24px rgba(245, 214, 118, 0.9) !important;
    background: #ffffff !important;
    color: #071914 !important;
}
.guide-btn-secondary {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    border-radius: 9999px !important;
    background: #0f3529 !important;
    color: #a7f3d0 !important;
    padding: 10px 18px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    border: 1.5px solid rgba(212, 175, 55, 0.45) !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3) !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
}
.guide-btn-secondary:hover {
    transform: translateY(-2px) !important;
    border-color: #f5d676 !important;
    color: #ffffff !important;
    background: #174d3c !important;
}
.search-btn-gold {
    background: linear-gradient(135deg, #f5d676 0%, #d4af37 100%) !important;
    color: #071914 !important;
    font-weight: 700 !important;
    border: 1px solid #ffffff !important;
    box-shadow: 0 2px 10px rgba(212, 175, 55, 0.4) !important;
    transition: all 0.2s ease !important;
}
.search-btn-gold:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 15px rgba(245, 214, 118, 0.7) !important;
}
.card-dedicate-btn {
    background: #0f3529 !important;
    color: #a7f3d0 !important;
    border: 1px solid rgba(212, 175, 55, 0.4) !important;
    transition: all 0.2s ease !important;
}
.card-dedicate-btn:hover {
    background: #d4af37 !important;
    color: #071914 !important;
    border-color: #ffffff !important;
}
</style>
<main class="min-h-screen bg-navy-950 py-10 text-ivory-50 sm:py-16">
    <div class="container-page max-w-6xl mx-auto px-4">

        {{-- Hero Header --}}
        <div class="relative overflow-hidden rounded-3xl memorial-hero p-8 sm:p-12 text-center shadow-2xl">
            <div class="pointer-events-none absolute inset-0 opacity-5"
                 style="background-image: radial-gradient(#d4af37 1px, transparent 1px); background-size: 24px 24px;"></div>

            <div class="relative z-10 max-w-3xl mx-auto">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3.5 py-1 text-xs font-semibold uppercase tracking-widest text-emerald-300 ring-1 ring-emerald-400/30">
                    <span>🌸</span> Living Memorials Suite
                </span>

                <p class="mt-4 font-serif text-2xl sm:text-3xl font-bold tracking-tight text-amber-200"
                   dir="rtl" style="font-family: 'Amiri', 'Noto Nastaliq Urdu', serif;">
                    یادِ رفتگاں و ایصالِ ثواب
                </p>

                <h1 class="mt-2 text-2xl sm:text-4xl font-display font-bold text-ivory-50">
                    Online Isal-e-Sawab &amp; Islamic Memorials Directory
                </h1>

                <p class="mt-4 font-serif text-sm sm:text-base leading-relaxed text-emerald-200/80">
                    Honor your deceased parents and ancestors with authentic Islamic recitations. Dedicate <strong>Surah Al-Fatiha</strong>, <strong>Durood Sharif</strong>, <strong>Surah Yaseen</strong>, and <strong>Dua-e-Maghfirat</strong>, view collective prayer totals, and invite family members to join via WhatsApp.
                </p>

                {{-- Quick Guide & Resting Places Banner --}}
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('articles.show', 'isal-e-sawab-ka-tarika-fatiha-durood-dua-for-deceased') }}"
                       class="guide-btn-primary">
                        <span>📖 Read Isal-e-Sawab Guide</span>
                    </a>
                    <a href="{{ route('resting-places.list') }}"
                       class="guide-btn-secondary">
                        <span>📍 Resting Places Directory</span>
                    </a>
                    <a href="{{ route('tasbeeh.index') }}"
                       class="guide-btn-secondary">
                        <span>📿 Digital Tasbeeh Counter</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Search & Filter Controls --}}
        <div class="mt-8 rounded-2xl border border-gold-500/20 bg-navy-900/60 p-4 sm:p-6 backdrop-blur-sm">
            <form action="{{ route('memorials.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full sm:flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gold-400/60">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Search ancestor by name (e.g. Syed Muhammad Ali, Murtazai Begum)..."
                           class="w-full rounded-xl border border-gold-500/30 bg-navy-950/70 py-2.5 pl-10 pr-4 text-xs sm:text-sm text-ivory-50 placeholder-ivory-200/40 focus:border-gold-400 focus:outline-none focus:ring-1 focus:ring-gold-400">
                </div>

                <div class="w-full sm:w-48">
                    <input type="text" name="city" value="{{ $city }}"
                           placeholder="City / Region..."
                           class="w-full rounded-xl border border-gold-500/30 bg-navy-950/70 py-2.5 px-4 text-xs sm:text-sm text-ivory-50 placeholder-ivory-200/40 focus:border-gold-400 focus:outline-none focus:ring-1 focus:ring-gold-400">
                </div>

                <button type="submit"
                        class="w-full sm:w-auto rounded-xl search-btn-gold px-6 py-2.5 text-xs sm:text-sm font-bold cursor-pointer">
                    Search Memorials
                </button>

                @if ($search !== '' || $city !== '')
                    <a href="{{ route('memorials.index') }}"
                       class="text-xs text-gold-300 hover:underline px-2">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Ancestor Memorials Grid --}}
        <div class="mt-8">
            @if ($ancestors->isEmpty())
                <div class="rounded-2xl border border-gold-500/20 bg-navy-900/40 p-12 text-center text-ivory-200/70">
                    <p class="text-3xl mb-2">🕊️</p>
                    <p class="font-serif text-base">No ancestor memorials found matching your query.</p>
                    <p class="mt-1 text-xs text-ivory-200/50">Try clearing your search terms or exploring the complete family directory.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach ($ancestors as $ancestor)
                        @php
                            $totalRecitations = $counts['ancestor_' . $ancestor->id] ?? 0;
                            $lifespan = '';
                            if ($ancestor->yob && $ancestor->yod) {
                                $lifespan = $ancestor->yob . '–' . $ancestor->yod;
                            } elseif ($ancestor->dod) {
                                $lifespan = 'd. ' . \Carbon\Carbon::parse($ancestor->dod)->format('Y');
                            }
                        @endphp
                        <div class="rounded-2xl memorial-card-item p-5 flex flex-col justify-between">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="inline-block text-[10px] font-sans font-semibold uppercase tracking-wider text-emerald-300/80 bg-emerald-950/80 px-2 py-0.5 rounded border border-emerald-500/30">
                                            Memorial
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-400/20 border border-amber-400/30 px-2.5 py-0.5 text-xs font-bold text-amber-200">
                                            <span>📿</span>
                                            <span>{{ number_format($totalRecitations) }}</span>
                                        </span>
                                    </div>
                                </div>

                                <h3 class="mt-3 text-lg font-display font-bold text-ivory-100 hover:text-amber-200 transition">
                                    <a href="{{ route('users.show', $ancestor) }}">
                                        {{ $ancestor->name }}
                                    </a>
                                </h3>

                                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs font-serif text-emerald-200/70">
                                    @if ($lifespan)
                                        <span>{{ $lifespan }}</span>
                                    @endif
                                    @if ($ancestor->city)
                                        <span>•</span>
                                        <span>{{ ucwords(strtolower($ancestor->city)) }}</span>
                                    @endif
                                </div>

                                @if (!empty($ancestor->bio))
                                    <p class="mt-2.5 text-xs font-serif leading-relaxed text-ivory-200/65 line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($ancestor->bio), 115) }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-5 pt-3 border-t border-emerald-500/15 flex items-center justify-between gap-2">
                                <a href="{{ route('users.show', $ancestor) }}#living-memorial-card-{{ $ancestor->id }}"
                                   class="inline-flex items-center gap-1.5 rounded-full card-dedicate-btn px-3.5 py-1.5 text-xs font-semibold">
                                    <span>🌸 Dedicate Recitation</span>
                                </a>

                                <a href="{{ route('users.show', $ancestor) }}"
                                   class="text-xs font-medium text-amber-300 hover:text-white transition">
                                    View Profile &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8 flex justify-center">
                    {{ $ancestors->links() }}
                </div>
            @endif
        </div>

        {{-- SEO Guide & Frequently Asked Questions --}}
        <section class="mt-14 rounded-3xl border border-gold-500/20 bg-navy-900/50 p-6 sm:p-10">
            <h2 class="text-xl sm:text-2xl font-display font-bold text-amber-200">
                How to Send Isal-e-Sawab Online for Deceased Parents &amp; Ancestors
            </h2>
            <p class="mt-3 font-serif text-sm sm:text-base leading-relaxed text-ivory-200/80">
                <strong>Isal-e-Sawab (ایصالِ ثواب)</strong> is the Islamic practice of dedicating the spiritual reward of Quranic recitations, Durood Sharif, charity (Sadaqah Jariyah), and sincere supplication to departed loved ones. Through the Shajjra Islamic Memorials Directory, families around the world can search for their forebears, recite <strong>Surah Al-Fatiha</strong>, <strong>Durood Sharif</strong>, <strong>Surah Yaseen</strong>, or <strong>Dua-e-Maghfirat</strong>, and record their contribution toward a shared family prayer count.
            </p>
            <p class="mt-3 font-serif text-sm sm:text-base leading-relaxed text-ivory-200/80">
                For a complete step-by-step method with Arabic text and Urdu translation, read our
                <a href="{{ route('articles.show', 'isal-e-sawab-ka-tarika-fatiha-durood-dua-for-deceased') }}" class="text-amber-300 underline hover:text-amber-200">Isal-e-Sawab Ka Tarika Guide</a>,
                count your daily dhikr using the
                <a href="{{ route('tasbeeh.index') }}" class="text-amber-300 underline hover:text-amber-200">Online Digital Tasbeeh Counter</a>,
                or trace your lineage in the
                <a href="{{ url('/shajra-nasab') }}" class="text-amber-300 underline hover:text-amber-200">Shajra-e-Nasab Archive</a>.
            </p>

            <div class="mt-8 border-t border-gold-500/15 pt-6">
                <h3 class="text-lg font-display font-bold text-emerald-200">
                    Frequently Asked Questions
                </h3>
                <div class="mt-4 space-y-4">
                    <div>
                        <h4 class="text-sm sm:text-base font-semibold text-ivory-100">
                            How do I send Isal-e-Sawab online for a deceased family member?
                        </h4>
                        <p class="mt-1 font-serif text-xs sm:text-sm leading-relaxed text-ivory-200/75">
                            Select an ancestor's profile above, tap <em>Dedicate Recitation</em>, choose Surah Al-Fatiha, Durood Sharif, Surah Yaseen, or Dua-e-Maghfirat, complete your recitation using the built-in reader, and confirm to add it to the collective count.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm sm:text-base font-semibold text-ivory-100">
                            What recitations are best for Fatiha and Isal-e-Sawab?
                        </h4>
                        <p class="mt-1 font-serif text-xs sm:text-sm leading-relaxed text-ivory-200/75">
                            Commonly recited prayers include Surah Al-Fatiha, Durood Sharif, Surah Al-Ikhlas (three times), Surah Yaseen, and Dua-e-Maghfirat asking Allah for mercy and forgiveness for the departed soul.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm sm:text-base font-semibold text-ivory-100">
                            Can I invite relatives to join collective prayers via WhatsApp?
                        </h4>
                        <p class="mt-1 font-serif text-xs sm:text-sm leading-relaxed text-ivory-200/75">
                            Yes. Each memorial profile provides a WhatsApp invitation link and a downloadable memorial card so family members across cities and countries can participate together.
                        </p>
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>
@endsection

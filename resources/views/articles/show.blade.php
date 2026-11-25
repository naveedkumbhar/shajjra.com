@extends('layouts.modern')

@section('title', $article['title'] . ' — ' . config('app.name', 'Shajjra'))
@section('meta_description', $article['excerpt'])
@section('canonical', route('articles.show', $article['slug']))
@section('og_type', 'article')
@section('og_image', asset($article['og_image'] ?? 'images/og-shajjra-default.jpg'))
@section('og_image_alt', $article['title'])

@section('pagination_links')
@if(!empty($prevArticle))
<link rel="prev" href="{{ route('articles.show', $prevArticle['slug']) }}">
@endif
@if(!empty($nextArticle))
<link rel="next" href="{{ route('articles.show', $nextArticle['slug']) }}">
@endif
@endsection

@section('schema')
@php
    $ogImageUrl = asset($article['og_image'] ?? 'images/og-shajjra-default.jpg');
    $articleGraph = [
        [
            '@type' => 'Article',
            '@id' => route('articles.show', $article['slug']) . '#article',
            'headline' => $article['title'],
            'description' => $article['excerpt'],
            'image' => [
                '@type' => 'ImageObject',
                'url' => $ogImageUrl,
                'width' => 1200,
                'height' => 630,
            ],
            'inLanguage' => ['en', 'ur'],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => route('articles.show', $article['slug']),
            ],
            'author' => [
                '@type' => 'Person',
                'name' => $article['author'],
                'jobTitle' => $article['author_role'],
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Shajjra'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/og-shajjra-default.jpg'),
                ],
            ],
            'datePublished' => $article['published_at'],
            'dateModified' => $article['updated_at'] ?? $article['published_at'],
            'articleSection' => $article['category'],
        ]
    ];

    if (!empty($relatedArticles)) {
        $articleGraph[0]['relatedLink'] = array_values(array_map(function ($rArt) {
            return route('articles.show', $rArt['slug']);
        }, $relatedArticles));
    }

    if (!empty($article['faqs'])) {
        $faqEntities = [];
        foreach ($article['faqs'] as $faq) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }
        $articleGraph[] = [
            '@type' => 'FAQPage',
            '@id' => route('articles.show', $article['slug']) . '#faq',
            'mainEntity' => $faqEntities,
        ];
    }

    $articleGraph[] = [
        '@type' => 'BreadcrumbList',
        '@id' => route('articles.show', $article['slug']) . '#breadcrumb',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Archive',
                'item' => url('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Historical Essays',
                'item' => route('articles.index'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $article['title'],
                'item' => route('articles.show', $article['slug']),
            ],
        ],
    ];

    $articleSchema = [
        '@context' => 'https://schema.org',
        '@graph' => $articleGraph,
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
<div class="container-page py-12 sm:py-16">
    <div class="mx-auto max-w-3xl">
        {{-- Breadcrumb Navigation --}}
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex items-center gap-2 font-sans text-[11px] uppercase tracking-[0.22em] text-navy-500 dark:text-ivory-200/60 m-0 p-0 list-none" itemscope itemtype="https://schema.org/BreadcrumbList">
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center gap-2">
                    <a itemprop="item" href="{{ url('/') }}" class="hover:text-gold-700 dark:hover:text-gold-300 transition">
                        <span itemprop="name">Archive</span>
                    </a>
                    <meta itemprop="position" content="1">
                    <span class="text-gold-500/60" aria-hidden="true">/</span>
                </li>
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center gap-2">
                    <a itemprop="item" href="{{ route('articles.index') }}" class="hover:text-gold-700 dark:hover:text-gold-300 transition">
                        <span itemprop="name">Historical Essays</span>
                    </a>
                    <meta itemprop="position" content="2">
                    <span class="text-gold-500/60" aria-hidden="true">/</span>
                </li>
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center text-navy-800 dark:text-ivory-100 font-semibold truncate max-w-xs sm:max-w-sm">
                    <span itemprop="name">{{ $article['title'] }}</span>
                    <meta itemprop="position" content="3">
                </li>
            </ol>
        </nav>

        {{-- Header Section --}}
        <header class="border-b border-gold-500/30 pb-8">
            <div class="flex items-center gap-2">
                <span class="badge bg-gold-100 text-navy-950 dark:bg-navy-800 dark:text-gold-300 border border-gold-500/40 font-sans uppercase tracking-wider font-bold text-xs">
                    {{ $article['category'] }}
                </span>
                <span class="text-gold-500/60">&middot;</span>
                <span class="font-sans text-xs text-navy-500 dark:text-ivory-200/60">{{ $article['read_time'] }}</span>
            </div>

            <h1 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-navy-900 dark:text-ivory-50">
                {{ $article['title'] }}
            </h1>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="grid h-11 w-11 place-items-center rounded-full bg-gold-500/20 text-gold-700 dark:text-gold-300 font-display font-bold text-sm">
                        {{ substr($article['author'], 0, 1) }}
                    </div>
                    <div>
                        <span class="block font-sans text-sm font-semibold text-navy-900 dark:text-ivory-50">{{ $article['author'] }}</span>
                        <span class="block font-sans text-xs text-navy-500 dark:text-ivory-200/60">{{ $article['author_role'] }}</span>
                    </div>
                </div>
                <div class="font-sans text-xs text-navy-500 dark:text-ivory-200/60">
                    Published {{ \Carbon\Carbon::parse($article['published_at'])->format('F j, Y') }}
                </div>
            </div>

            {{-- Viral Social Share Bar --}}
            @php
                $rawShareUrl = route('articles.show', $article['slug']);
                $whatsappText = "📜 *" . $article['title'] . "*\n\nخاندانی شجرہ نسب اور تاریخی تحقیق پڑھیں:\n" . $rawShareUrl;
                $whatsappUrl = "https://api.whatsapp.com/send?text=" . urlencode($whatsappText);
                $fbUrl = "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($rawShareUrl);
                $twitterUrl = "https://twitter.com/intent/tweet?text=" . urlencode($article['title'] . ' — Shajjra Archive') . "&url=" . urlencode($rawShareUrl);
            @endphp
            <div class="mt-6 pt-4 border-t border-gold-500/20 flex flex-wrap items-center justify-between gap-3 text-xs" x-data="{ copied: false }">
                <span class="font-sans text-navy-600 dark:text-ivory-200/70 font-semibold flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-gold-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    Share this research:
                </span>
                <div class="flex items-center gap-2">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-sm bg-emerald-600/90 hover:bg-emerald-600 text-white px-2.5 py-1 font-sans text-xs font-semibold transition">
                        <span>WhatsApp</span>
                    </a>
                    <a href="{{ $fbUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-sm bg-blue-600/90 hover:bg-blue-600 text-white px-2.5 py-1 font-sans text-xs font-semibold transition">
                        <span>Facebook</span>
                    </a>
                    <a href="{{ $twitterUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-sm bg-neutral-800 hover:bg-black text-white px-2.5 py-1 font-sans text-xs font-semibold transition">
                        <span>X / Twitter</span>
                    </a>
                    <button type="button" @click="navigator.clipboard.writeText('{{ route('articles.show', $article['slug']) }}'); copied = true; setTimeout(() => copied = false, 2500)" class="inline-flex items-center gap-1.5 rounded-sm border border-gold-500/40 bg-gold-500/10 px-2.5 py-1 font-sans text-xs font-semibold text-gold-700 dark:text-gold-300 hover:bg-gold-500/20 transition">
                        <span x-text="copied ? 'Copied Link!' : 'Copy Link'">Copy Link</span>
                    </button>
                </div>
            </div>
        </header>

        {{-- Main Editorial Article Content --}}
        <div class="card-framed mt-10 p-8 sm:p-12">
            <div class="ornament mb-8"><span class="font-display text-gold-500">&loz;</span></div>

            <div class="space-y-6 font-serif text-lg leading-relaxed text-navy-800 dark:text-ivory-100/90">
                @foreach($article['content'] as $index => $paragraph)
                    @php
                        // Check if paragraph contains significant Urdu / Arabic text
                        $hasUrdu = preg_match('/[\x{0600}-\x{06FF}]/u', $paragraph);
                        $isHtmlBlock = preg_match('/^<(h[2-6]|table|blockquote|div|ul|ol|hr|figure)/i', trim($paragraph));
                    @endphp

                    @if($isHtmlBlock)
                        {!! $paragraph !!}
                    @elseif($hasUrdu && !str_starts_with($paragraph, 'The ') && !str_starts_with($paragraph, '<'))
                        {{-- Bilingual Urdu Callout Block --}}
                        <div class="my-6 rounded-sm border-r-4 border-gold-500 bg-gold-500/10 p-6 dark:bg-navy-900/80 shadow-sm text-right font-serif" dir="rtl">
                            <span class="text-[11px] font-sans font-bold uppercase tracking-wider text-gold-600 dark:text-gold-300 block mb-2">خلاصہ و بصیرت &bull; Archival Reflection</span>
                            <p class="text-xl sm:text-2xl leading-loose text-navy-950 dark:text-ivory-50 font-serif">
                                {!! $paragraph !!}
                            </p>
                        </div>
                    @elseif($index === 0)
                        <p class="text-xl font-medium leading-relaxed text-navy-900 dark:text-ivory-50 first-letter:text-5xl first-letter:font-bold first-letter:font-display first-letter:text-gold-600 first-letter:mr-2 first-letter:float-left">
                            {!! $paragraph !!}
                        </p>
                    @else
                        <p>{!! $paragraph !!}</p>
                    @endif

                    {{-- Mid-Article Conversion CTA after paragraph 3 --}}
                    @if($index === 2)
                        <div class="my-8 rounded-sm border border-gold-500/40 bg-gradient-to-br from-gold-500/15 via-ivory-50 to-navy-900/10 p-6 dark:from-navy-900/90 dark:via-navy-900/60 dark:to-navy-950">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <div class="text-left">
                                    <span class="text-[10px] font-sans font-bold uppercase tracking-[0.2em] text-gold-700 dark:text-gold-300">Living Shajra Database</span>
                                    <h4 class="font-display text-xl font-bold text-navy-900 dark:text-ivory-50 mt-1">Search Your Family in the Shajjra Archive</h4>
                                    <p class="font-serif text-xs text-navy-600 dark:text-ivory-200/70 mt-1">
                                        Check if your family branch, ancestors, or relatives are already indexed in our 45-generation archive.
                                    </p>
                                </div>
                                <div class="flex-none">
                                    <a href="{{ route('users.search') }}" class="btn-gold !text-navy-950 font-bold !text-xs !py-2.5 !px-4 shadow-sm inline-flex items-center gap-1.5 whitespace-nowrap">
                                        <span>Search Archive (1,086+)</span>
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Interactive FAQ Section if present --}}
            @if(!empty($article['faqs']))
                <div class="mt-12 pt-8 border-t border-gold-500/20">
                    <span class="eyebrow eyebrow-left">Common Inquiries</span>
                    <h3 class="mt-2 font-display text-2xl font-bold text-navy-900 dark:text-ivory-50">Frequently Asked Questions</h3>
                    <p class="mt-1 font-serif text-xs text-navy-600 dark:text-ivory-200/70">Authoritative answers on genealogical protocols and Islamic lineage research.</p>

                    <div class="mt-6 space-y-3.5">
                        @foreach($article['faqs'] as $faq)
                            <details class="group rounded-sm border border-gold-500/30 bg-ivory-50/70 p-4 dark:bg-navy-900/60 transition hover:border-gold-500/60">
                                <summary class="flex cursor-pointer items-center justify-between font-display text-sm font-bold text-navy-900 dark:text-ivory-50 select-none">
                                    <span>{{ $faq['q'] }}</span>
                                    <span class="ml-4 text-gold-600 dark:text-gold-400 transition-transform group-open:rotate-180">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </span>
                                </summary>
                                <p class="mt-2.5 font-serif text-xs leading-relaxed text-navy-700 dark:text-ivory-200/80">
                                    {{ $faq['a'] }}
                                </p>
                            </details>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- High-Converting Viral Certificate Feature Banner --}}
            <div class="mt-12 rounded-sm border-2 border-gold-500/50 bg-gradient-to-r from-navy-900 via-navy-950 to-navy-900 p-7 text-ivory-50 shadow-soft">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="space-y-2 text-center md:text-left">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-500/20 px-3 py-0.5 text-[11px] font-sans font-bold uppercase tracking-wider text-gold-300 ring-1 ring-gold-500/40">
                            ★ Official Archival Document
                        </span>
                        <h3 class="font-display text-2xl font-bold text-ivory-50">
                            Generate Your Verified Lineage Certificate
                        </h3>
                        <p class="font-serif text-sm text-ivory-200/80 max-w-xl">
                            Create a personalized, authenticated Shajra-e-Nasab lineage certificate (شجرہ نسب سندِ تصدیق) connecting your family to the 45-generation archive. Share directly to WhatsApp or download high-resolution printable parchment.
                        </p>
                    </div>
                    <div class="flex-none">
                        <a href="{{ route('certificate.index') }}" class="btn-gold !text-navy-950 font-bold !text-sm !py-3 !px-5 shadow-lg flex items-center gap-2 hover:scale-105 transition-transform">
                            <span>Create Free Certificate</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Cross-Links into Database --}}
            @if(!empty($article['related_ancestors']))
                <div class="mt-10 pt-8 border-t border-gold-500/20">
                    <span class="eyebrow eyebrow-left">Archival Cross-References</span>
                    <h3 class="mt-2 font-display text-lg font-bold text-navy-900 dark:text-ivory-50">Related Records in Shajjra Archive</h3>
                    <div class="mt-4 flex flex-wrap gap-2.5">
                        @foreach($article['related_ancestors'] as $rel)
                            @if(isset($rel['id']) && $rel['id'])
                                <a href="{{ route($rel['route'], $rel['id']) }}" class="btn-ghost !text-xs !py-1.5 !px-3 border border-gold-500/30 inline-flex items-center gap-1.5 hover:border-gold-500">
                                    <span>{{ $rel['name'] }}</span>
                                    <svg class="h-3 w-3 text-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></svg>
                                </a>
                            @elseif(isset($rel['letter']))
                                <a href="{{ route($rel['route'], ['letter' => $rel['letter']]) }}" class="btn-ghost !text-xs !py-1.5 !px-3 border border-gold-500/30 inline-flex items-center gap-1.5 hover:border-gold-500">
                                    <span>{{ $rel['name'] }}</span>
                                    <svg class="h-3 w-3 text-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></svg>
                                </a>
                            @else
                                <a href="{{ route($rel['route']) }}" class="btn-ghost !text-xs !py-1.5 !px-3 border border-gold-500/30 inline-flex items-center gap-1.5 hover:border-gold-500">
                                    <span>{{ $rel['name'] }}</span>
                                    <svg class="h-3 w-3 text-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></svg>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Previous & Next Article SEO Navigation --}}
        @if(!empty($prevArticle) || !empty($nextArticle))
            <nav aria-label="Article Pagination" class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if(!empty($prevArticle))
                    <a href="{{ route('articles.show', $prevArticle['slug']) }}" class="card-framed p-4 sm:p-5 flex flex-col justify-between hover:border-gold-500/70 hover:-translate-y-0.5 transition group text-left">
                        <div>
                            <span class="inline-flex items-center gap-1.5 font-sans text-[10px] font-bold uppercase tracking-[0.2em] text-gold-700 dark:text-gold-300">
                                <svg class="h-3 w-3 transform group-hover:-translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                                <span>Previous Article</span>
                            </span>
                            <h4 class="mt-2 font-display text-base font-bold text-navy-900 dark:text-ivory-50 group-hover:text-gold-700 dark:group-hover:text-gold-300 transition line-clamp-2 leading-snug">
                                {{ $prevArticle['title'] }}
                            </h4>
                        </div>
                        <div class="mt-3 flex items-center gap-2 font-sans text-[11px] text-navy-500 dark:text-ivory-200/60">
                            <span class="badge bg-gold-100 text-navy-950 dark:bg-navy-800 dark:text-gold-300 border border-gold-500/30 text-[9px] uppercase px-1.5 py-0.5">{{ $prevArticle['category'] }}</span>
                            <span>&middot;</span>
                            <span>{{ $prevArticle['read_time'] }}</span>
                        </div>
                    </a>
                @else
                    <div class="hidden sm:block"></div>
                @endif

                @if(!empty($nextArticle))
                    <a href="{{ route('articles.show', $nextArticle['slug']) }}" class="card-framed p-4 sm:p-5 flex flex-col justify-between hover:border-gold-500/70 hover:-translate-y-0.5 transition group text-right">
                        <div>
                            <span class="inline-flex items-center justify-end gap-1.5 font-sans text-[10px] font-bold uppercase tracking-[0.2em] text-gold-700 dark:text-gold-300 w-full">
                                <span>Next Article</span>
                                <svg class="h-3 w-3 transform group-hover:translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </span>
                            <h4 class="mt-2 font-display text-base font-bold text-navy-900 dark:text-ivory-50 group-hover:text-gold-700 dark:group-hover:text-gold-300 transition line-clamp-2 leading-snug">
                                {{ $nextArticle['title'] }}
                            </h4>
                        </div>
                        <div class="mt-3 flex items-center justify-end gap-2 font-sans text-[11px] text-navy-500 dark:text-ivory-200/60">
                            <span>{{ $nextArticle['read_time'] }}</span>
                            <span>&middot;</span>
                            <span class="badge bg-gold-100 text-navy-950 dark:bg-navy-800 dark:text-gold-300 border border-gold-500/30 text-[9px] uppercase px-1.5 py-0.5">{{ $nextArticle['category'] }}</span>
                        </div>
                    </a>
                @endif
            </nav>
        @endif

        {{-- Related Articles Section --}}
        @if(!empty($relatedArticles) && count($relatedArticles) > 0)
            <section class="mt-12 rounded-sm border border-gold-500/30 bg-ivory-50/50 p-6 sm:p-8 dark:bg-navy-900/40">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-gold-500/20 pb-4">
                    <div>
                        <span class="eyebrow eyebrow-left">Curated Recommendations</span>
                        <h3 class="mt-1 font-display text-2xl font-bold text-navy-900 dark:text-ivory-50">Related Historical &amp; Lineage Research</h3>
                    </div>
                    <a href="{{ route('articles.index') }}" class="font-sans text-xs font-semibold text-gold-700 dark:text-gold-300 hover:underline inline-flex items-center gap-1">
                        <span>View All 24 Essays</span>
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></svg>
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach($relatedArticles as $relArt)
                        <article class="card-framed p-5 flex flex-col justify-between hover:-translate-y-1 hover:shadow-frame transition group bg-white dark:bg-navy-900/90">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-[10px] font-sans">
                                    <span class="badge bg-gold-100 text-navy-950 dark:bg-navy-800 dark:text-gold-300 border border-gold-500/40 uppercase font-bold tracking-wider text-[9px] px-1.5 py-0.5">
                                        {{ $relArt['category'] }}
                                    </span>
                                    <span class="text-navy-500 dark:text-ivory-200/60">{{ $relArt['read_time'] }}</span>
                                </div>
                                <h4 class="mt-3 font-display text-base font-bold text-navy-900 dark:text-ivory-50 group-hover:text-gold-700 dark:group-hover:text-gold-300 transition line-clamp-2 leading-snug">
                                    <a href="{{ route('articles.show', $relArt['slug']) }}" class="focus:outline-none">
                                        {{ $relArt['title'] }}
                                    </a>
                                </h4>
                                <p class="mt-2 font-serif text-xs text-navy-600 dark:text-ivory-200/70 line-clamp-3 leading-relaxed">
                                    {{ $relArt['excerpt'] }}
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-gold-500/15 flex items-center justify-between text-xs font-sans font-semibold text-gold-700 dark:text-gold-300">
                                <span>Read Full Article</span>
                                <svg class="h-3.5 w-3.5 transform group-hover:translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></svg>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Footer Navigation --}}
        <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('articles.index') }}" class="btn-ghost border border-gold-500/30 inline-flex items-center gap-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
                <span>Back to Historical Essays</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('family-tree-template') }}" class="btn-ghost border border-gold-500/30 !text-xs !py-2">
                    Free Shajra Templates
                </a>
                <a href="{{ route('users.directory') }}" class="btn-gold !text-navy-950 font-bold !text-xs !py-2">
                    <span>Browse Directory (A&ndash;Z)</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection


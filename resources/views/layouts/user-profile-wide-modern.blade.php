@extends('layouts.modern')

@php
    $seg3 = Request::segment(3);
    $parentDesc = $user->father ? ' (child of ' . $user->father->name . ')' : '';
    $viewLabel = $seg3 === 'chart' ? 'Pedigree Ancestry Chart & Shajra' : 'Family Tree & Shajra-e-Nasab';
    $defaultTitle = $viewLabel . ' of ' . $user->name . ' (Download PDF) | ' . config('app.name', 'Shajjra');
    $defaultDesc = "Explore the interactive " . ($seg3 === 'chart' ? 'ancestral pedigree chart' : 'descendants family tree and Shajra-e-Nasab') . " of {$user->name}{$parentDesc} in the Shajjra digital archive. Download printable Shajra PDF.";
    $canonicalUrl = $seg3 === 'chart' ? route('users.chart', $user) : ($seg3 === 'tree' ? route('users.tree', $user) : route('users.show', $user));
@endphp

@section('title', $defaultTitle)
@section('meta_description', $defaultDesc)
@section('canonical', $canonicalUrl)
@section('og_type', 'profile')
@section('og_image', route('users.og-image', $user))
@section('og_image_alt', $user->name . ' — ' . $viewLabel . ' on Shajjra')

@section('robots')
    @if(isset($user) && $user->isIndexableHistoricalFigure())
        <meta name="robots" content="index, follow">
    @else
        <meta name="robots" content="noindex, follow">
    @endif
@endsection


@section('content')
    <div class="w-full py-8 sm:py-10 px-4 sm:px-6 lg:px-8">
        {{-- Action bar --}}
        <div class="mx-auto w-full max-w-6xl flex flex-wrap items-center justify-between gap-3 no-print">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-sans text-[11px] uppercase tracking-[0.22em] text-navy-500 dark:text-ivory-200/60">
                <ol class="flex items-center gap-2 m-0 p-0 list-none" itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center gap-2">
                        <a itemprop="item" href="{{ route('users.search') }}" class="hover:text-gold-700 dark:hover:text-gold-300 transition">
                            <span itemprop="name">Archive</span>
                        </a>
                        <meta itemprop="position" content="1">
                        <span class="text-gold-500/60" aria-hidden="true">/</span>
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center gap-2">
                        <a itemprop="item" href="{{ route('users.show', $user) }}" class="hover:text-gold-700 dark:hover:text-gold-300 transition">
                            <span itemprop="name">{{ $user->name }}</span>
                        </a>
                        <meta itemprop="position" content="2">
                        <span class="text-gold-500/60" aria-hidden="true">/</span>
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center text-navy-800 dark:text-ivory-100 font-semibold">
                        <span itemprop="name">@yield('subtitle', trans('app.family_tree'))</span>
                        <meta itemprop="position" content="3">
                    </li>
                </ol>
            </nav>
            <div class="flex flex-wrap items-center gap-2">
                @can ('edit', $user)
                    <a href="{{ route('users.edit', $user) }}" class="btn-gold">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4h-7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        {{ __('app.edit') }}
                    </a>
                @endcan
                <a href="{{ route('users.show', $user) }}" class="btn-ghost {{ $seg3 === null ? '!bg-navy-50 !text-navy-900 dark:!bg-navy-800 dark:!text-ivory-50' : '' }}">
                    {{ __('app.show_profile') }}
                </a>
                <a href="{{ route('users.tree', $user) }}" class="btn-ghost {{ $seg3 === 'tree' ? '!bg-navy-50 !text-navy-900 dark:!bg-navy-800 dark:!text-ivory-50' : '' }}">
                    {{ __('app.show_family_tree') }}
                </a>
                <a href="{{ route('users.chart', $user) }}" class="btn-ghost {{ $seg3 === 'chart' ? '!bg-navy-50 !text-navy-900 dark:!bg-navy-800 dark:!text-ivory-50' : '' }}">
                    {{ __('app.show_family_chart') }}
                </a>
                <a href="{{ route('users.tree', $user) }}#download-pdf"
                   rel="nofollow"
                   class="btn-ghost border border-gold-500/30 text-gold-700 dark:text-gold-300 hover:bg-gold-500/10 inline-flex items-center gap-1.5"
                   title="Download Shajra in PDF format">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Download PDF</span>
                </a>
            </div>
        </div>

        {{-- Page header --}}
        <div class="mx-auto w-full max-w-6xl mt-6 border-b border-gold-500/30 pb-6 no-print">
            <span class="eyebrow eyebrow-left">@yield('subtitle', trans('app.family_tree'))</span>
            <h1 class="mt-2 font-display text-4xl sm:text-5xl font-bold tracking-tight text-navy-900 dark:text-ivory-50">
                {{ $user->name }}
            </h1>
            <p class="mt-2 font-serif text-navy-600 dark:text-ivory-200/70">A lineage of descendants &mdash; tap any name to explore their branch.</p>
        </div>

        <div class="mt-8">
            @yield('user-content')
        </div>
    </div>
@endsection

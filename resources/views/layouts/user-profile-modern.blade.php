@extends('layouts.modern')

@php
    $seg3 = Request::segment(3);
    $relContext = '';
    if ($user->father) {
        $relContext = ' (child of ' . $user->father->name . ')';
    } elseif ($user->mother) {
        $relContext = ' (child of ' . $user->mother->name . ')';
    }
    $defaultTitle = $user->name . ' — Family Tree & Lineage | ' . config('app.name', 'Shajjra');
    $defaultDesc = "Explore the verified family tree, genealogy, and ancestral Shajra-e-Nasab of {$user->name}{$relContext}. View ancestors, descendants, and printable PDF Shajra.";
@endphp

@section('title', $defaultTitle)
@section('meta_description', $defaultDesc)
@section('canonical', route('users.show', $user))
@section('og_type', 'profile')
@section('og_image', route('users.og-image', $user))
@section('og_image_alt', $user->name . ' — Family Profile on Shajjra')

@section('robots')
    @if(isset($user) && $user->isIndexableHistoricalFigure())
        <meta name="robots" content="index, follow">
    @else
        <meta name="robots" content="noindex, follow">
    @endif
@endsection


@section('content')
    <div class="container-page py-8 sm:py-10">
        {{-- Action bar --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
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
                        <span itemprop="name">@yield('subtitle', trans('user.profile'))</span>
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
                <a href="{{ route('users.show', $user) }}"
                   class="btn-ghost {{ $seg3 === null ? '!bg-navy-50 !text-navy-900 dark:!bg-navy-800 dark:!text-ivory-50' : '' }}">
                    {{ __('app.show_profile') }}
                </a>
                <a href="{{ route('users.tree', $user) }}"
                   class="btn-ghost {{ $seg3 === 'tree' ? '!bg-navy-50 !text-navy-900 dark:!bg-navy-800 dark:!text-ivory-50' : '' }}">
                    {{ __('app.show_family_tree') }}
                </a>
                <a href="{{ route('users.chart', $user) }}"
                   class="btn-ghost {{ $seg3 === 'chart' ? '!bg-navy-50 !text-navy-900 dark:!bg-navy-800 dark:!text-ivory-50' : '' }}">
                    {{ __('app.show_family_chart') }}
                </a>
                <a href="{{ route('certificate.show', $user->certificate_code) }}"
                   class="btn-gold !text-navy-950 inline-flex items-center gap-1.5 shadow-sm font-bold"
                   title="View and download official Shajra Lineage Certificate">
                    <svg class="h-3.5 w-3.5 text-[#8c6d23]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                    <span>Certificate (سندِ شجرہ)</span>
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
        <div class="mt-6 border-b border-gold-500/30 pb-6">
            <span class="eyebrow eyebrow-left">@yield('subtitle', trans('user.profile'))</span>
            <h1 class="mt-2 font-display text-4xl sm:text-5xl font-bold tracking-tight text-navy-900 dark:text-ivory-50">
                {{ $user->name }}
            </h1>
        </div>

        <div class="mt-8">
            @yield('user-content')
        </div>
    </div>
@endsection

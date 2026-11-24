@php
    $isFemale = $user->gender_id == 2;
    $lifespan = trim(($user->yob ?: ($user->dob ? \Carbon\Carbon::parse($user->dob)->format('Y') : '')) . '–' . ($user->yod ?: ($user->dod ? \Carbon\Carbon::parse($user->dod)->format('Y') : '')), '–');
@endphp

<div class="card-framed overflow-hidden">
    {{-- Photo header --}}
    <div class="relative bg-navy-gradient px-6 pt-8 pb-16 text-center">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-20">
            <div class="absolute -top-16 left-1/2 -translate-x-1/2 h-40 w-40 rounded-full bg-gold-500/30 blur-2xl"></div>
        </div>
        <div class="relative inline-block">
            {!! userPhoto($user, ['class' => 'h-36 w-36 rounded-full object-cover ring-4 ring-gold-500/60 shadow-card mx-auto']) !!}
            <span class="absolute -bottom-2 -right-2 grid h-9 w-9 place-items-center rounded-full bg-gold-500 font-sans text-xs font-bold uppercase text-navy-950 ring-2 ring-ivory-50 dark:ring-navy-900">
                {{ $isFemale ? 'F' : 'M' }}
            </span>
        </div>
    </div>

    {{-- Name block --}}
    <div class="px-6 -mt-10 relative">
        <div class="text-center">
            <h2 class="font-display text-2xl font-bold text-navy-900 dark:text-ivory-50">{{ $user->name }}</h2>
            @if ($user->nickname)
                <p class="mt-1 font-serif text-sm italic text-navy-500 dark:text-ivory-200/70">&ldquo;{{ $user->nickname }}&rdquo;</p>
            @endif
            <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                <span class="badge-gold">{{ $user->gender }}</span>
                @if ($lifespan)<span class="badge-ink">{{ $lifespan }}</span>@endif
            </div>

            {{-- Isal-e-Sawab & Ancestor Prayers Counter --}}
            @if (\App\Services\AncestorMemorialService::isEligible($user))
                @php
                    $ancestorPrayerKey = 'ancestor_' . $user->id;
                    $ancestorPrayers = \Illuminate\Support\Facades\DB::table('spiritual_counters')->where('counter_key', $ancestorPrayerKey)->value('counter_value') ?? 0;
                @endphp
                <div class="mt-4 flex flex-col items-center">
                    <button type="button" onclick="openMemorialReader('fatiha', '{{ $user->id }}', '{{ addslashes($user->name) }}')"
                            id="isal-sawab-btn-{{ $user->id }}"
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-500/40 bg-emerald-500/10 px-3.5 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-500 hover:text-navy-950 dark:text-emerald-300 dark:hover:text-navy-950 transition shadow-sm cursor-pointer group">
                        <span class="text-sm group-hover:scale-125 transition-transform">🌸</span>
                        <span>ایصالِ ثواب (Send Fatiha / Durood)</span>
                        <span class="rounded-full bg-emerald-500/30 px-2 py-0.5 font-bold text-[11px] text-navy-950 dark:text-ivory-100 group-hover:bg-navy-950 group-hover:text-emerald-300" id="prayer-count-{{ $user->id }}">
                            {{ number_format($ancestorPrayers) }}
                        </span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- Data table --}}
    <div class="mt-6 divide-y divide-gold-500/15 border-t border-gold-500/15">
        @php
            $rows = [];
            $rows[__('user.dob')] = $user->dob;
            $rows[__('user.birth_order')] = $user->birth_order;
            if ($user->city) { $rows['City'] = ucwords(strtolower($user->city)); }
            if ($user->dod) { $rows[__('user.dod')] = $user->dod; }
            if (Auth::check()) {
                if ($user->email) { $rows[__('user.email')] = $user->email; }
                if ($user->phone) { $rows[__('user.phone')] = $user->phone; }
            }
        @endphp
        @foreach ($rows as $label => $value)
            @if ($value)
                <div class="flex items-baseline gap-4 px-6 py-3">
                    <span class="field-label flex-none w-28">{{ $label }}</span>
                    <span class="font-serif text-sm text-navy-800 dark:text-ivory-100/90 break-words">{{ $value }}</span>
                </div>
            @endif
        @endforeach

        @if ($user->age)
            <div class="flex items-baseline gap-4 px-6 py-3">
                <span class="field-label flex-none w-28">{{ __('user.age') }}</span>
                <span class="font-serif text-sm text-navy-800 dark:text-ivory-100/90">{!! $user->age_string !!}</span>
            </div>
        @endif

        @if ($user->bio)
            <div class="px-6 py-4 bg-gold-50/40 dark:bg-navy-900/30">
                <span class="field-label text-gold-700 dark:text-gold-300 uppercase tracking-wider text-[11px] font-bold">Historical &amp; Biographical Context</span>
                <p class="mt-2 font-serif text-sm text-navy-800 dark:text-ivory-100/90 leading-relaxed">{!! nl2br(e($user->bio)) !!}</p>
            </div>
        @endif

        @if ($user->address)
            <div class="px-6 py-3">
                <span class="field-label">{{ __('user.address') }}</span>
                <p class="mt-1 font-serif text-sm text-navy-800 dark:text-ivory-100/90 leading-relaxed">{!! nl2br(e($user->address)) !!}</p>
            </div>
        @endif
    </div>

    {{-- Download Shajra PDF & Verified Certificate Actions --}}
    <div class="px-6 py-4 bg-gold-500/10 dark:bg-gold-500/5 border-t border-gold-500/20 text-center space-y-2">
        <a href="{{ route('users.tree', $user) }}#download-pdf" rel="nofollow" class="btn-gold !w-full justify-center !py-2.5 inline-flex items-center gap-2 shadow-card" title="Download Shajra-e-Nasab of {{ $user->name }} in PDF format">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Download Shajra (PDF)</span>
        </a>

        <a href="{{ route('certificate.show', $user->certificate_code) }}" rel="nofollow" class="btn-ghost !w-full justify-center !py-2 inline-flex items-center gap-2 border border-gold-500/40 text-xs hover:border-gold-500" title="View Official Lineage Certificate for {{ $user->name }}">
            <svg class="h-4 w-4 text-gold-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            <span>Verified Lineage Certificate</span>
        </a>

        <p class="font-serif text-[11px] text-navy-600 dark:text-ivory-200/70">
            Printable Shajra-e-Nasab &bull; Shareable WhatsApp Certificate
        </p>
    </div>
</div>

{{-- Living Memorials Suite (Image 0 Mockup Implementation) --}}
@if (\App\Services\AncestorMemorialService::isEligible($user))
    @include('users.partials.memorial-card', ['user' => $user])
@endif

<script>
function sendIsalESawab(userId, name) {
    if (typeof openMemorialReader === 'function') {
        openMemorialReader('fatiha', userId, name);
    }
}
function closeIsalSawabModal() {
    if (typeof closeMemorialReader === 'function') {
        closeMemorialReader();
    }
}
</script>

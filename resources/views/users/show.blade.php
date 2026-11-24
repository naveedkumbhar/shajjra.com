@extends('layouts.user-profile-modern')

@section('subtitle', trans('user.profile'))

@section('schema')
@php
    $personSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $user->name,
        'url' => route('users.show', $user),
        'gender' => ($user->gender_id == 2) ? 'https://schema.org/Female' : 'https://schema.org/Male',
    ];

    // Authoritative Knowledge Graph Cross-Linking (Wikidata, Wikipedia, Britannica & Encyclopedic Databases)
    $wikidataMap = [
        // Ameer-Ul-Momineen Hazrat Imam Ali (a.s)
        'e30dd88e-f75a-422c-b32e-f6f44e85ea05' => [
            'https://www.wikidata.org/wiki/Q39619',
            'https://en.wikipedia.org/wiki/Ali',
            'https://www.britannica.com/biography/Ali-Muslim-caliph',
            'https://ur.wikipedia.org/wiki/%D8%B9%D9%84%DB%8C_%D8%A7%D8%A8%D9%86_%D8%A7%D8%A8%DB%8C_%D8%B7%D8%A7%D9%84%D8%A8',
        ],
        // Syeda Fatima al-Zahra (s.a)
        'd5dc2cf6-96fe-4077-885f-ca95c8be218f' => [
            'https://www.wikidata.org/wiki/Q180123',
            'https://en.wikipedia.org/wiki/Fatimah',
            'https://www.britannica.com/biography/Fatimah',
            'https://ur.wikipedia.org/wiki/%D9%81%D8%A7%D8%B7%D9%85%DB%89_%D8%B2%DB%81%D8%B1%D8%A7',
        ],
        // Hazrat Imam Hasan-e-Mujtaba (a.s)
        '01a6a4c4-90c3-42c7-a52c-cc15eacd3385' => [
            'https://www.wikidata.org/wiki/Q182914',
            'https://en.wikipedia.org/wiki/Hasan_ibn_Ali',
            'https://www.britannica.com/biography/al-Hasan-ibn-Ali',
            'https://ur.wikipedia.org/wiki/%D8%AD%D8%B3%D9%86_%D8%A7%D8%A8%D9%86_%D8%B9%D9%84%DB%8C',
        ],
        // Hazrat Imam Hussain (a.s)
        'b36ab413-f3a0-4c5a-9283-ff1016ed7a3e' => [
            'https://www.wikidata.org/wiki/Q112128',
            'https://en.wikipedia.org/wiki/Husayn_ibn_Ali',
            'https://www.britannica.com/biography/al-Husayn-ibn-Ali',
            'https://ur.wikipedia.org/wiki/%D8%AD%D8%B3%DB%8C%D9%86_%D8%A7%D8%A8%D9%86_%D8%B9%D9%84%DB%8C',
        ],
        // Hazrat Imam Ali Zain-Ul-Abdin (a.s) (Al-Sajjad)
        '47632341-3300-45e9-92c6-2f8dce3ea690' => [
            'https://www.wikidata.org/wiki/Q314995',
            'https://en.wikipedia.org/wiki/Ali_ibn_Husayn_Zayn_al-Abidin',
            'https://www.britannica.com/biography/Ali-Zayn-al-Abidin',
            'https://ur.wikipedia.org/wiki/%D8%B9%D9%84%DB%8C_%D8%A7%D8%A8%D9%86_%D8%AD%D8%B3%DB%8C%D9%86_%D8%B2%DB%8C%D9%86_%D8%A7%D9%84%D8%B9%D8%A7%D8%A8%D8%AF%DB%8C%D9%86',
        ],
        // Syed Abu-L-Hasan Zaid Shahid (Hazrat Zaid ibn Ali)
        'd6565b9d-39f0-449a-85d0-259288e93ac0' => [
            'https://www.wikidata.org/wiki/Q144327',
            'https://en.wikipedia.org/wiki/Zayd_ibn_Ali',
            'https://www.britannica.com/biography/Zayd-ibn-Ali',
            'https://ur.wikipedia.org/wiki/%D8%B2%DB%8C%D8%AF_%D8%A8%D9%86_%D8%B9%D9%84%DB%8C',
        ],
        // Hazrat Imam Muhammad Baqar (a.s)
        'e146d3e0-987c-4704-b923-ba27e6271976' => [
            'https://www.wikidata.org/wiki/Q311317',
            'https://en.wikipedia.org/wiki/Muhammad_al-Baqir',
            'https://www.britannica.com/biography/Muhammad-al-Baqir',
            'https://ur.wikipedia.org/wiki/%D9%85%D8%AD%D9%85%D8%AF_%D8%A7%D9%84%D8%A8%D8%A7%D9%82%D8%B1',
        ],
        // Hazrat Imam Jafer-e-Sadiq (a.s)
        '46f5abcb-057f-4d06-80f9-bc51d5abf21e' => [
            'https://www.wikidata.org/wiki/Q170046',
            'https://en.wikipedia.org/wiki/Ja%27far_al-Sadiq',
            'https://www.britannica.com/biography/Jafar-al-Sadiq',
            'https://ur.wikipedia.org/wiki/%D8%AC%D8%B9%D9%81%D8%B1_%D8%A7%D9%84%D8%B5%D8%A7%D8%AF%D9%82',
        ],
        // Hazrat Imam Musa-e-Kazim (a.s)
        'f352f037-c5c8-471d-86ce-98197b608956' => [
            'https://www.wikidata.org/wiki/Q315377',
            'https://en.wikipedia.org/wiki/Musa_al-Kadhim',
            'https://www.britannica.com/biography/Musa-al-Kazim',
            'https://ur.wikipedia.org/wiki/%D9%85%D9%88%D8%B3%DB%8C%D9%B0_%DA%A9%D8%A7%D8%B8%D9%85',
        ],
        // Hazrat Imam Ali Raza (a.s)
        '11fec8ae-7dd1-49ee-a8bb-46610be5abb3' => [
            'https://www.wikidata.org/wiki/Q274421',
            'https://en.wikipedia.org/wiki/Ali_al-Rida',
            'https://www.britannica.com/biography/Ali-al-Rida',
            'https://ur.wikipedia.org/wiki/%D8%B9%D9%84%DB%8C_%D8%A7%D9%84%D8%B1%D8%B6%D8%A7',
        ],
        // Hazrat Imam Muhammad Taqi (al-Jawad)
        '0a7b2d2c-f6b5-4664-83c6-ef25a1683868' => [
            'https://www.wikidata.org/wiki/Q315367',
            'https://en.wikipedia.org/wiki/Muhammad_al-Jawad',
            'https://www.britannica.com/biography/Muhammad-al-Jawad',
            'https://ur.wikipedia.org/wiki/%D9%85%D8%AD%D9%85%D8%AF_%D8%AA%D9%82%DB%8C',
        ],
        // Hazrat Imam Ali Naqi (al-Hadi) (a.s)
        'a28bb2ba-f501-4390-851e-acd49df639c9' => [
            'https://www.wikidata.org/wiki/Q315363',
            'https://en.wikipedia.org/wiki/Ali_al-Hadi',
            'https://www.britannica.com/biography/Ali-al-Hadi',
            'https://ur.wikipedia.org/wiki/%D8%B9%D9%84%DB%8C_%D8%A7%D9%84%D9%86%D9%82%DB%8C',
        ],
        // Hazrat Imam Hasan Askari (a.s)
        '45583530-c716-4ffd-b826-74e52960031a' => [
            'https://www.wikidata.org/wiki/Q315359',
            'https://en.wikipedia.org/wiki/Hasan_al-Askari',
            'https://www.britannica.com/biography/Hasan-al-Askari',
            'https://ur.wikipedia.org/wiki/%D8%AD%D8%B3%D9%86_%D8%B9%D8%B3%DA%A9%D8%B1%DB%8C',
        ],
        // Hazrat Imam Muhammad Mehdi (a.s)
        '12e73c5d-b79b-46b9-8b98-e48696646d11' => [
            'https://www.wikidata.org/wiki/Q210741',
            'https://en.wikipedia.org/wiki/Hujjat-Allah_al-Mahdi',
            'https://www.britannica.com/topic/al-Mahdi',
            'https://ur.wikipedia.org/wiki/%D9%85%D8%AD%D9%85%D8%AF_%D8%A8%D9%86_%D8%AD%D8%B3%D9%86_%D9%85%DB%81%D8%AF%DB%8C',
        ],
        // Syed Hussain Zuldama (Al-Husayn Dhu al-Dam'ah)
        'd414944f-6d8f-41e6-a7fd-f585d4e4e80f' => [
            'https://www.wikidata.org/wiki/Q110756779',
            'https://ar.wikipedia.org/wiki/%D8%A7%D9%84%D8%AD%D8%B3%D9%8A%D9%86_%D8%B0%D9%88_%D8%A7%D9%84%D8%AF%D9%85%D8%B9%D8%A9',
        ],
        // Syed Yahya Mahdus (Yahya ibn Zayd)
        'f7f219b7-4b74-412f-8678-6fa440e6d0cb' => [
            'https://www.wikidata.org/wiki/Q4164807',
            'https://en.wikipedia.org/wiki/Yahya_ibn_Zayd',
        ],
        // Syed Babar Ali (Industrialist, Philanthropist & LUMS Founder)
        '26292685-2c70-4fbf-b9c4-48da1735ae2b' => [
            'https://www.wikidata.org/wiki/Q7660285',
            'https://en.wikipedia.org/wiki/Syed_Babar_Ali',
        ],
        // Syeda Murtazai Begum (Historical Matriarch)
        '52a3c857-28c1-4836-8ddf-5cd229c699c7' => [
            'https://shajjra.com/articles/murtazai-begum-biography-and-family-lineage',
        ],
        '778bf2d9-c0f3-4f83-8cb1-c109b5ada6c9' => [
            'https://shajjra.com/articles/murtazai-begum-biography-and-family-lineage',
        ],
    ];

    if (isset($wikidataMap[$user->id])) {
        $personSchema['sameAs'] = $wikidataMap[$user->id];
        $personSchema['knowsLanguage'] = ['ar', 'ur', 'fa', 'en'];
        $personSchema['hasOccupation'] = [
            '@type' => 'Occupation',
            'name' => 'Islamic Spiritual Leader, Scholar & Lineage Progenitor',
        ];
    }

    // Multilingual & Transliteration Metadata (Urdu script & Romanized variants)
    $alternateNames = \App\Helpers\TransliterationHelper::getAlternateNames($user->name, $user->nickname);
    if (!empty($alternateNames)) {
        $personSchema['alternateName'] = count($alternateNames) === 1 ? $alternateNames[0] : $alternateNames;
    }
    if ($user->dob) {
        $personSchema['birthDate'] = $user->dob;
    }
    if ($user->dod) {
        $personSchema['deathDate'] = $user->dod;
    }
    if ($user->photo_path && is_file(public_path('storage/' . $user->photo_path))) {
        $personSchema['image'] = asset('storage/' . $user->photo_path);
    } else {
        $personSchema['image'] = asset($user->gender_id == 2 ? 'images/avatar-female.svg' : 'images/avatar-male.svg');
    }
    $parents = [];
    if ($user->father) {
        $parents[] = [
            '@type' => 'Person',
            'name' => $user->father->name,
            'url' => route('users.show', $user->father),
        ];
    }
    if ($user->mother) {
        $parents[] = [
            '@type' => 'Person',
            'name' => $user->mother->name,
            'url' => route('users.show', $user->mother),
        ];
    }
    if (!empty($parents)) {
        $personSchema['parent'] = count($parents) === 1 ? $parents[0] : $parents;
    }
    if (isset($user->couples) && $user->couples->isNotEmpty()) {
        $spouses = [];
        foreach ($user->couples as $spouse) {
            $spouses[] = [
                '@type' => 'Person',
                'name' => $spouse->name,
                'url' => route('users.show', $spouse),
            ];
        }
        $personSchema['spouse'] = count($spouses) === 1 ? $spouses[0] : $spouses;
    }
    if ($user->childs && $user->childs->isNotEmpty()) {
        $children = [];
        foreach ($user->childs as $child) {
            $children[] = [
                '@type' => 'Person',
                'name' => $child->name,
                'url' => route('users.show', $child),
            ];
        }
        $personSchema['children'] = $children;
    }
    $siblings = $user->siblings();
    if ($siblings && $siblings->isNotEmpty()) {
        $siblingSchema = [];
        foreach ($siblings as $sib) {
            $siblingSchema[] = [
                '@type' => 'Person',
                'name' => $sib->name,
                'url' => route('users.show', $sib),
            ];
        }
        $personSchema['sibling'] = $siblingSchema;
    }

    if ($user->city) {
        $personSchema['homeLocation'] = [
            '@type' => 'Place',
            'name' => ucwords(strtolower($user->city)) . ', Sindh, Pakistan',
        ];
    }

    $personSchema['knowsAbout'] = [
        'Islamic Genealogy',
        'Zaidi Sadaat Lineage',
        'Family Lineage & Pedigree Records',
    ];

    if ($user->bio) {
        $personSchema['description'] = $user->bio;
    } else {
        $parentLabel = $user->father ? ' (child of ' . $user->father->name . ')' : '';
        $personSchema['description'] = "Genealogical lineage record for {$user->name}{$parentLabel} in the Shajjra digital archive. Download printable Shajra-e-Nasab (PDF).";
    }

    $personSchema['potentialAction'] = [
        '@type' => 'DownloadAction',
        'name' => 'Download Shajra-e-Nasab PDF',
        'target' => [
            '@type' => 'EntryPoint',
            'urlTemplate' => route('users.tree', $user),
            'actionPlatform' => [
                'http://schema.org/DesktopWebPlatform',
                'http://schema.org/MobileWebPlatform',
            ],
            'inLanguage' => ['en', 'ur'],
        ],
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => url('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Family Archive',
                'item' => route('users.search'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $user->name,
                'item' => route('users.show', $user),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($personSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('user-content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-4">
            @include('users.partials.modern-profile')
        </div>
        <div class="lg:col-span-8 space-y-6">
            @include('users.partials.modern-lineage-summary')
            @include('users.partials.modern-certificate-card')
            @if (\App\Services\AncestorMemorialService::isEligible($user))
                @include('users.partials.memorial-card', ['user' => $user])
            @endif
            @include('users.partials.modern-parent-spouse')
            @include('users.partials.modern-childs')
            @include('users.partials.modern-siblings')
            @include('users.partials.modern-related-guides-and-lineage')
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/plugins/jquery.datetimepicker.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/qrcode.min.js') }}"></script>
    <script src="{{ asset('js/plugins/select2.min.js') }}"></script>
    <script src="{{ asset('js/plugins/jquery.datetimepicker.js') }}"></script>
    <script>
    (function () {
        if (window.jQuery) {
            jQuery(function ($) {
                $('select').select2();
                $('input[name=marriage_date]').datetimepicker({
                    timepicker: false,
                    format: 'Y-m-d',
                    closeOnDateSelect: true,
                    scrollInput: false
                });
            });
        }
    })();
    </script>
@endpush

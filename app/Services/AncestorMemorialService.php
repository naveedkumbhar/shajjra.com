<?php

namespace App\Services;

use App\User;
use App\RestingPlace;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AncestorMemorialService
{
    /**
     * Determine if an archival user profile is eligible for Living Memorials (ایصالِ ثواب).
     *
     * Rules:
     * - Respect feature flag (config('memorials.enabled')).
     * - Must have verified deceased status:
     *   1. Verified historical persona / sacred Ahl al-Bayt forebear.
     *   2. Explicit dod (date of death) in the past.
     *   3. Explicit yod (year of death) <= current year.
     * - Reject living persons, contradictory dates, or future death dates.
     *
     * @param  \App\User  $user
     * @return bool
     */
    public static function isEligible(User $user): bool
    {
        if (!config('memorials.enabled', true)) {
            return false;
        }

        // 1. Curated / verified historical figures
        if (method_exists($user, 'isIndexableHistoricalFigure') && $user->isIndexableHistoricalFigure()) {
            return true;
        }

        $now = Carbon::now();

        // 2. Explicit Date of Death (dod)
        if (!empty($user->dod)) {
            try {
                $dodDate = Carbon::parse($user->dod);
                if ($dodDate->isFuture()) {
                    return false; // Contradictory / future date rejected
                }
                if (!empty($user->dob)) {
                    $dobDate = Carbon::parse($user->dob);
                    if ($dodDate->lt($dobDate)) {
                        return false; // Contradictory: death before birth
                    }
                }
                return true;
            } catch (\Exception $e) {
                // If parsing fails, proceed to yod check
            }
        }

        // 3. Explicit Year of Death (yod)
        if (!empty($user->yod)) {
            $yodInt = (int) $user->yod;
            $currentYear = (int) $now->format('Y');

            if ($yodInt > 0 && $yodInt <= $currentYear) {
                if (!empty($user->yob) && $yodInt < (int) $user->yob) {
                    return false; // Contradictory: death year before birth year
                }
                return true;
            }
        }

        // 4. Historical birth year (born > 110 years ago, i.e. <= 1915)
        if (!empty($user->yob)) {
            $yobInt = (int) $user->yob;
            if ($yobInt > 0 && $yobInt <= 1915) {
                return true;
            }
        }

        // If no verified historical status and no dod/yod, consider living/ineligible
        return false;
    }

    /**
     * Determine respectful Islamic honorific and prayer based on persona status and gender.
     *
     * @param  \App\User  $user
     * @return array
     */
    public static function getMemorialIdentity(User $user): array
    {
        $nameLower = mb_strtolower($user->name);
        $isFemale = (int) $user->gender_id === 2;

        // 1. Ahl al-Bayt / Infallible Imams / Prophets (A.S / S.A)
        $isAhlAlBayt = str_contains($nameLower, '(a.s)') ||
                       str_contains($nameLower, '(s.a)') ||
                       str_contains($nameLower, 'imam ali') ||
                       str_contains($nameLower, 'imam hussain') ||
                       str_contains($nameLower, 'imam hasan') ||
                       str_contains($nameLower, 'fatima') ||
                       str_contains($nameLower, 'zayn al-abidin') ||
                       str_contains($nameLower, 'al-baqir') ||
                       str_contains($nameLower, 'al-sadiq') ||
                       str_contains($nameLower, 'al-kazim') ||
                       str_contains($nameLower, 'al-rida') ||
                       str_contains($nameLower, 'al-jawad') ||
                       str_contains($nameLower, 'al-hadi') ||
                       str_contains($nameLower, 'al-askari');

        if ($isAhlAlBayt) {
            $arabicGreeting = $isFemale ? 'عَلَيْهَا ٱلسَّلَامُ' : 'عَلَيْهِ ٱلسَّلَامُ';
            return [
                'type' => 'ahl_al_bayt',
                'honorific' => $isFemale ? '(س)' : '(ع)',
                'arabic_prayer' => 'صَلَوَاتُ ٱللَّٰهِ وَسَلَامُهُ ' . ($isFemale ? 'عَلَيْهَا' : 'عَلَيْهِ'),
                'english_prayer' => 'Peace and blessings of Allah be upon ' . ($isFemale ? 'her' : 'him'),
                'heading_ur' => 'یادِ رفتگاں و درود و سلام',
                'heading_en' => 'In Revered Remembrance',
            ];
        }

        // 2. Sahaba / Companions (R.A)
        $isSahabi = str_contains($nameLower, '(r.a)') || str_contains($nameLower, 'razi allah');
        if ($isSahabi) {
            return [
                'type' => 'sahabi',
                'honorific' => $isFemale ? '(رض)' : '(رض)',
                'arabic_prayer' => $isFemale ? 'رَضِيَ ٱللَّٰهُ عَنْهَا وَأَرْضَاهَا' : 'رَضِيَ ٱللَّٰهُ عَنْهُ وَأَرْضَاهُ',
                'english_prayer' => 'May Allah be pleased with ' . ($isFemale ? 'her' : 'him'),
                'heading_ur' => 'ایصالِ ثواب و دعائے مغفرت',
                'heading_en' => 'In Sacred Remembrance',
            ];
        }

        // 3. Sufi Saints / Aulia (Rahmatullah Alayh)
        $isSaint = str_contains($nameLower, 'pir') ||
                   str_contains($nameLower, 'syed jalaluddin') ||
                   str_contains($nameLower, 'surkh-posh') ||
                   str_contains($nameLower, 'shah wilayat') ||
                   str_contains($nameLower, 'qadria') ||
                   str_contains($nameLower, 'bukhari');

        if ($isSaint) {
            return [
                'type' => 'saint',
                'honorific' => '(رح)',
                'arabic_prayer' => $isFemale ? 'رَحْمَةُ ٱللَّٰهِ عَلَيْهَا' : 'رَحْمَةُ ٱللَّٰهِ عَلَيْهِ',
                'english_prayer' => 'May Allah shower His mercy upon ' . ($isFemale ? 'her' : 'him'),
                'heading_ur' => 'ایصالِ ثواب و نذرانہ عقیدت',
                'heading_en' => 'In Blessed Remembrance',
            ];
        }

        // 4. Beloved Deceased Family Ancestor (Marhoom / Marhooma)
        return [
            'type' => 'ancestor',
            'honorific' => $isFemale ? '(مرحومہ)' : '(مرحوم)',
            'arabic_prayer' => $isFemale ? 'اللَّهُمَّ اغْفِرْ لَهَا وَارْحَمْهَا' : 'اللَّهُمَّ اغْفِرْ لَهُ وَارْحَمْهُ',
            'english_prayer' => $isFemale ? 'May Allah forgive her and have mercy upon her.' : 'May Allah forgive him and have mercy upon him.',
            'heading_ur' => 'ایصالِ ثواب و دعائے مغفرت',
            'heading_en' => 'In Loving Remembrance',
        ];
    }

    /**
     * Get authoritative tribute counter statistics for an ancestor.
     *
     * @param  string|int  $ancestorId
     * @return array
     */
    public static function getTributeStats($ancestorId): array
    {
        $keys = [
            'total'   => 'ancestor_' . $ancestorId,
            'durood'  => 'ancestor_' . $ancestorId . '_durood',
            'fatiha'  => 'ancestor_' . $ancestorId . '_fatiha',
            'yaseen'  => 'ancestor_' . $ancestorId . '_yaseen',
            'dua'     => 'ancestor_' . $ancestorId . '_dua',
        ];

        $results = DB::table('spiritual_counters')
            ->whereIn('counter_key', array_values($keys))
            ->pluck('counter_value', 'counter_key');

        $durood = (int) ($results[$keys['durood']] ?? 0);
        $fatiha = (int) ($results[$keys['fatiha']] ?? 0);
        $yaseen = (int) ($results[$keys['yaseen']] ?? 0);
        $dua    = (int) ($results[$keys['dua']] ?? 0);
        $legacyTotal = (int) ($results[$keys['total']] ?? 0);

        // Authoritative sum ensures consistency if recitations exceed legacy counter
        $calculatedSum = $durood + $fatiha + $yaseen + $dua;
        $effectiveTotal = max($legacyTotal, $calculatedSum);

        return [
            'total'  => $effectiveTotal,
            'durood' => $durood,
            'fatiha' => $fatiha,
            'yaseen' => $yaseen,
            'dua'    => $dua,
        ];
    }

    /**
     * Retrieve resting place information if linked or matched.
     *
     * @param  \App\User  $user
     * @return \App\RestingPlace|null
     */
    public static function getRestingPlace(User $user)
    {
        try {
            if (class_exists(RestingPlace::class)) {
                return RestingPlace::with('cemetery')
                    ->where('deceased_name', 'like', '%' . trim($user->name) . '%')
                    ->first();
            }
        } catch (\Exception $e) {
            // Safe fallback if resting place table not queryable
        }

        return null;
    }
}

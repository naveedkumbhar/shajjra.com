<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'birth_order',
        'nickname',
        'gender_id',
        'name',
        'email',
        'password',
        'address',
        'phone',
        'dob',
        'yob',
        'dod',
        'yod',
        'city',
        'father_id',
        'mother_id',
        'parent_id',
        'is_admin',
        'text_color',
        'bg_color',
        'bio',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $appends = [
        'gender',
    ];

    protected $casts = [
        'couples.pivot.id'  => 'string',
        'wifes.pivot.id'    => 'string',
        'husbands.pivot.id' => 'string',
    ];

    protected $keyType = 'string';

    public function getGenderAttribute()
    {
        return $this->gender_id == 1 ? trans('app.male_code') : trans('app.female_code');
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKey()
    {
        return $this->slug;
    }

    /**
     * Get the SEO-friendly URL slug for the user.
     *
     * @return string
     */
    public function getSlugAttribute()
    {
        $cleanName = Str::slug($this->name);
        return $cleanName ? $this->id . '-' . $cleanName : $this->id;
    }

    /**
     * Retrieve the model for a bound value (supports raw UUIDs and keyword slugs).
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if (is_string($value)) {
            // Support '1' alias for root progenitor (Ameer-Ul-Momineen Hazrat Imam Ali a.s)
            if ($value === '1') {
                $rootUser = $this->where('id', 'e30dd88e-f75a-422c-b32e-f6f44e85ea05')->first() 
                    ?? $this->whereNull('father_id')->first();
                if ($rootUser) {
                    return $rootUser;
                }
            }

            // 1. Standard 36-char UUID prefix matching (e.g. 12345678-1234-1234-1234-123456789abc-slug)
            if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $value, $matches)) {
                return $this->where('id', $matches[0])->firstOrFail();
            }

            // 2. Exact match by primary key id (e.g. 'x')
            $user = $this->where('id', $value)->first();
            if ($user) {
                return $user;
            }

            // 3. Prefix match before the first hyphen for non-standard IDs (e.g. 'x-syeda-sughra-begum')
            $firstPart = explode('-', $value, 2)[0] ?? null;
            if ($firstPart) {
                $user = $this->where('id', $firstPart)->first();
                if ($user) {
                    return $user;
                }
            }
        }

        return parent::resolveRouteBinding($value, $field);
    }

    public function setFather(User $father)
    {
        if ($father->gender_id == 1) {

            if ($father->exists == false) {
                $father->save();
            }

            $this->father_id = $father->id;
            $this->save();

            return $father;
        }

        return false;
    }

    public function setMother(User $mother)
    {
        if ($mother->gender_id == 2) {

            if ($mother->exists == false) {
                $mother->save();
            }

            $this->mother_id = $mother->id;
            $this->save();

            return $mother;
        }

        return false;
    }

    public function father()
    {
        return $this->belongsTo(User::class);
    }

    public function mother()
    {
        return $this->belongsTo(User::class);
    }

    public function childs()
    {
        if ($this->gender_id == 2) {
            return $this->hasMany(User::class, 'mother_id')->orderBy('birth_order');
        }

        return $this->hasMany(User::class, 'father_id')->orderBy('birth_order');
    }

    public function profileLink($type = 'profile')
    {
        $type = ($type == 'chart') ? 'chart' : 'show';
        return link_to_route('users.'.$type, $this->name, [$this]);
    }

    public function fatherLink()
    {
        return ($this->father_id && $this->father) ? link_to_route('users.show', $this->father->name, [$this->father]) : ($this->father ? $this->father->name : null);
    }

    public function motherLink()
    {
        return ($this->mother_id && $this->mother) ? link_to_route('users.show', $this->mother->name, [$this->mother]) : ($this->mother ? $this->mother->name : null);
    }

    public function wifes()
    {
        return $this->belongsToMany(User::class, 'couples', 'husband_id', 'wife_id')->using('App\CouplePivot')->withPivot(['id'])->withTimestamps()->orderBy('marriage_date');
    }

    public function addWife(User $wife, $marriageDate = null)
    {
        if ($this->gender_id == 1 && !$this->hasBeenMarriedTo($wife)) {
            $this->wifes()->save($wife, [
                'id'            => Uuid::uuid4()->toString(),
                'marriage_date' => $marriageDate,
                'manager_id'    => auth()->id(),
            ]);
            return $wife;
        }

        return false;
    }

    public function husbands()
    {
        return $this->belongsToMany(User::class, 'couples', 'wife_id', 'husband_id')->using('App\CouplePivot')->withPivot(['id'])->withTimestamps()->orderBy('marriage_date');
    }

    public function addHusband(User $husband, $marriageDate = null)
    {
        if ($this->gender_id == 2 && !$this->hasBeenMarriedTo($husband)) {
            $this->husbands()->save($husband, [
                'id'            => Uuid::uuid4()->toString(),
                'marriage_date' => $marriageDate,
                'manager_id'    => auth()->id(),
            ]);
            return $husband;
        }

        return false;
    }

    public function hasBeenMarriedTo(User $user)
    {
        return $this->couples->contains($user);
    }

    public function couples()
    {
        if ($this->gender_id == 1) {
            return $this->belongsToMany(User::class, 'couples', 'husband_id', 'wife_id')->using('App\CouplePivot')->withPivot(['id'])->withTimestamps()->orderBy('marriage_date');
        }

        return $this->belongsToMany(User::class, 'couples', 'wife_id', 'husband_id')->using('App\CouplePivot')->withPivot(['id'])->withTimestamps()->orderBy('marriage_date');
    }

    public function marriages()
    {
        if ($this->gender_id == 1) {
            return $this->hasMany(Couple::class, 'husband_id')->orderBy('marriage_date');
        }

        return $this->hasMany(Couple::class, 'wife_id')->orderBy('marriage_date');
    }

    public function siblings()
    {
        if (is_null($this->father_id) && is_null($this->mother_id) && is_null($this->parent_id)) {
            return collect([]);
        }

        return User::where('id', '!=', $this->id)
            ->where(function ($query) {
                if (!is_null($this->father_id)) {
                    $query->where('father_id', $this->father_id);
                }

                if (!is_null($this->mother_id)) {
                    $query->orWhere('mother_id', $this->mother_id);
                }

                if (!is_null($this->parent_id)) {
                    $query->orWhere('parent_id', $this->parent_id);
                }

            })
            ->orderBy('birth_order')->get();
    }

    public function parent()
    {
        return $this->belongsTo(Couple::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class);
    }

    public function managedUsers()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function managedCouples()
    {
        return $this->hasMany(Couple::class, 'manager_id');
    }

    public function getAgeAttribute()
    {
        $ageDetail = null;
        $yearOnlySuffix = Carbon::now()->format('-m-d');

        if ($this->dob && !$this->dod) {
            $ageDetail = Carbon::parse($this->dob)->diffInYears();
        }
        if (!$this->dob && $this->yob) {
            $ageDetail = Carbon::parse($this->yob.$yearOnlySuffix)->diffInYears();
        }
        if ($this->dob && $this->dod) {
            $ageDetail = Carbon::parse($this->dob)->diffInYears($this->dod);
        }
        if (!$this->dob && $this->yob && !$this->dod && $this->yod) {
            $ageDetail = Carbon::parse($this->yob.$yearOnlySuffix)->diffInYears($this->yod.$yearOnlySuffix);
        }
        if ($this->dob && $this->yob && $this->dod && $this->yod) {
            $ageDetail = Carbon::parse($this->dob)->diffInYears($this->dod);
        }

        return $ageDetail;
    }

    public function getAgeDetailAttribute()
    {
        $ageDetail = null;
        $yearOnlySuffix = Carbon::now()->format('-m-d');

        if ($this->dob && !$this->dod) {
            $ageDetail = Carbon::parse($this->dob)->timespan();
        }
        if (!$this->dob && $this->yob) {
            $ageDetail = Carbon::parse($this->yob.$yearOnlySuffix)->timespan();
        }
        if ($this->dob && $this->dod) {
            $ageDetail = Carbon::parse($this->dob)->timespan($this->dod);
        }
        if (!$this->dob && $this->yob && !$this->dod && $this->yod) {
            $ageDetail = Carbon::parse($this->yob.$yearOnlySuffix)->timespan($this->yod.$yearOnlySuffix);
        }
        if ($this->dob && $this->yob && $this->dod && $this->yod) {
            $ageDetail = Carbon::parse($this->dob)->timespan($this->dod);
        }

        return $ageDetail;
    }

    public function getAgeStringAttribute()
    {
        return '<div title="'.$this->age_detail.'">'.$this->age.' '.trans_choice('user.age_years', $this->age).'</div>';
    }

    public function getBirthdayAttribute()
    {
        if (!$this->dob) {
            return;
        }

        $birthdayDate = date('Y').substr($this->dob, 4);
        $birthdayDateClass = Carbon::parse($birthdayDate);

        if (Carbon::parse(date('Y-m-d').' 00:00:00')->gt($birthdayDateClass)) {
            return $birthdayDateClass->addYear();
        }

        return $birthdayDateClass;
    }

    public function getBirthdayRemainingAttribute()
    {
        if ($this->dob) {
            return Carbon::now()->diffInDays($this->birthday, false);
        }
    }

    public static function formatTitleName($str)
    {
        if (empty($str)) return $str;
        $str = trim($str);
        if (preg_match("/^[A-Z0-9\.\-_]+$/", $str) && strlen($str) <= 10 && strpos($str, ".") !== false) {
            return $str;
        }
        $parts = preg_split("/(\s+|-)/u", $str, -1, PREG_SPLIT_DELIM_CAPTURE);
        $formatted = "";
        foreach ($parts as $part) {
            if (trim($part) === "" || $part === "-") {
                $formatted .= $part;
                continue;
            }
            $lower = mb_strtolower($part, "UTF-8");
            if (in_array($lower, ["(a.s)", "(a.s.)", "(r.a)", "(r.a.)", "(s.a.w)", "(as)", "(ra)"])) {
                $formatted .= $lower;
            } elseif (in_array($part, ["II", "III", "IV", "VI", "VII", "VIII", "IX", "X"])) {
                $formatted .= $part;
            } elseif (in_array($lower, ["al", "el", "bin", "bint", "ibn", "ebn"])) {
                $formatted .= $lower;
            } elseif ($lower === "u" || $lower === "e") {
                $formatted .= $lower;
            } else {
                $formatted .= mb_convert_case($lower, MB_CASE_TITLE, "UTF-8");
            }
        }
        return $formatted;
    }

    public function setNameAttribute($value)
    {
        $this->attributes["name"] = self::formatTitleName($value);
    }

    public function setNicknameAttribute($value)
    {
        $this->attributes["nickname"] = self::formatTitleName($value);
    }

    /**
     * Calculate continuous generation depth from earliest recorded ancestor.
     *
     * @return int
     */
    public function getGenerationDepth(): int
    {
        $depth = 1;
        $curr = $this;
        $visited = [];

        while ($curr && $curr->father_id && !isset($visited[$curr->id])) {
            $visited[$curr->id] = true;
            $curr = self::find($curr->father_id);
            $depth++;
        }

        return $depth;
    }

    /**
     * Determine if this archival user profile qualifies for search engine indexation.
     * Only verified historical figures, deep forebears, or profiles with substantial
     * biographical documentation are indexed, while private/thin nodes remain noindexed.
     *
     * @return bool
     */
    public function isIndexableHistoricalFigure(): bool
    {
        // 1. Curated high-authority historical personas and sacred Ahl al-Bayt forebears
        $canonicalHistoricalSlugs = [
            'e30dd88e-f75a-422c-b32e-f6f44e85ea05-ameer-ul-momineen-hazrat-imam-ali-as',
            'b36ab413-f3a0-4c5a-9283-ff1016ed7a3e-hazrat-imam-hussain-as',
            '52a3c857-28c1-4836-8ddf-5cd229c699c7-syeda-murtazai-begum',
            '778bf2d9-c0f3-4f83-8cb1-c109b5ada6c9-syeda-murtazai-begum',
            '80bf4e3d-7a2f-40ac-9da5-b99d9e7b5c74-syed-baqar-hussain',
            '3b4d8067-357c-4d10-b32c-b7b1b407c48a-syed-jaffer-hussain',
        ];

        if (in_array($this->slug, $canonicalHistoricalSlugs, true)) {
            return true;
        }

        // 2. Verified historical figures with substantial biographical documentation
        if (!empty($this->bio) && mb_strlen(trim($this->bio)) >= 80) {
            return true;
        }

        // 3. Root forebear (no father recorded in patrilineal chain)
        if (empty($this->father_id)) {
            return true;
        }

        // 4. Prominent historical Ahl al-Bayt and classical patriarch keywords
        $nameLower = mb_strtolower($this->name);
        $historicalKeywords = [
            'imam ali',
            'imam hussain',
            'imam hasan',
            'zayn al-abidin',
            'al-baqir',
            'al-sadiq',
            'al-kazim',
            'al-rida',
            'al-jawad',
            'al-hadi',
            'al-askari',
            'surkh-posh',
            'jalaluddin bukhari',
            'shah wilayat',
            'maratib ali',
            'babar ali',
            'mubarak begum',
            'murtazai begum',
        ];

        foreach ($historicalKeywords as $kw) {
            if (str_contains($nameLower, $kw)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Retrieve or instantiate verified lineage certificate for this archival profile.
     *
     * @return \App\LineageCertificate
     */
    public function getOrCreateCertificate(): \App\LineageCertificate
    {
        $cert = \App\LineageCertificate::where('user_id', $this->id)->first();

        if (!$cert) {
            $name = $this->name;
            $father = $this->father ? $this->father->name : '';
            $branch = 'Zaidi Sadaat';
            $city = $this->city ? ucwords(strtolower($this->city)) . ', Sindh' : 'Talhar, District Badin, Sindh';
            $depth = $this->getGenerationDepth();
            $generation = $depth > 1 ? (string)$depth : '45';
            $code = \App\LineageCertificate::generateUniqueCode();

            $cert = \App\LineageCertificate::create([
                'code' => $code,
                'user_id' => $this->id,
                'name' => $name,
                'father_name' => $father,
                'branch' => $branch,
                'city' => $city,
                'generation' => $generation,
                'theme' => 'parchment',
            ]);
        }

        return $cert;
    }

    /**
     * Lineage Certificate relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function certificate()
    {
        return $this->hasOne(\App\LineageCertificate::class, 'user_id');
    }

    /**
     * Get the verified certificate unique code.
     *
     * @return string
     */
    public function getCertificateCodeAttribute(): string
    {
        if ($this->relationLoaded('certificate') && $this->certificate) {
            return $this->certificate->code;
        }
        return $this->getOrCreateCertificate()->code;
    }
}


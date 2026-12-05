<?php

namespace App\Http\Controllers;

use App\User;
use App\Services\AncestorMemorialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MemorialController extends Controller
{
    /**
     * Resolve ancestor by UUID, slug, or ID.
     *
     * @param  string  $id
     * @return \App\User|null
     */
    protected function findAncestor($id)
    {
        if (is_numeric($id) && (int)$id === 1) {
            return User::where('id', 'e30dd88e-f75a-422c-b32e-f6f44e85ea05')->first() ?: User::find($id);
        }

        if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $id, $matches)) {
            return User::where('id', $matches[0])->first();
        }

        $user = User::where('id', $id)->first();
        if ($user) {
            return $user;
        }

        $firstPart = explode('-', $id, 2)[0] ?? $id;
        return User::where('id', $firstPart)->first();
    }

    /**
     * Get authoritative tribute counter statistics for an ancestor.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStats(Request $request, $id)
    {
        $user = $this->findAncestor($id);

        if (!$user) {
            return response()->json(['error' => 'Ancestor profile not found'], 404);
        }

        if (!AncestorMemorialService::isEligible($user)) {
            return response()->json(['error' => 'Memorial is not active for this profile'], 403);
        }

        $stats = AncestorMemorialService::getTributeStats($user->id);

        return response()->json([
            'success'     => true,
            'ancestor_id' => $user->id,
            'name'        => $user->name,
            'stats'       => $stats,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Record a respectful recitation dedication for a deceased ancestor.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function recordTribute(Request $request, $id)
    {
        $user = $this->findAncestor($id);

        if (!$user) {
            return response()->json(['error' => 'Ancestor profile not found'], 404);
        }

        if (!AncestorMemorialService::isEligible($user)) {
            return response()->json(['error' => 'Memorial prayers are reserved for deceased forebears and verified historical figures.'], 403);
        }

        $allowedTypes = array_keys(config('memorials.recitations', [
            'durood' => true,
            'fatiha' => true,
            'yaseen' => true,
            'dua'    => true,
        ]));

        $validated = $request->validate([
            'recitation_type' => 'required|string|in:' . implode(',', $allowedTypes),
            'quantity'        => 'nullable|integer|min:1|max:' . config('memorials.max_contribution_quantity', 10),
            'idempotency_key' => 'nullable|string|max:64',
        ]);

        $type = $validated['recitation_type'];
        $qty = (int) ($validated['quantity'] ?? 1);
        $idempotencyKey = $validated['idempotency_key'] ?? (string) Str::uuid();

        // 1. Idempotency Check: prevent duplicate submission
        $existingLog = DB::table('ancestor_tribute_logs')
            ->where('idempotency_key', $idempotencyKey)
            ->first();

        if ($existingLog) {
            $stats = AncestorMemorialService::getTributeStats($user->id);
            return response()->json([
                'success'     => true,
                'cached'      => true,
                'ancestor_id' => $user->id,
                'name'        => $user->name,
                'stats'       => $stats,
            ]);
        }

        // 2. Hash IP for privacy and log rate-control
        $rawIp = $request->ip() ?: '127.0.0.1';
        $ipHash = hash('sha256', $rawIp . (config('app.key') ?: 'shajjra-salt'));

        // 3. Atomic counter updates
        $typeKey = 'ancestor_' . $user->id . '_' . $type;
        $legacyKey = 'ancestor_' . $user->id;
        $now = now();

        DB::transaction(function () use ($user, $type, $qty, $idempotencyKey, $ipHash, $request, $typeKey, $legacyKey, $now) {
            // Atomic update for specific recitation type
            DB::statement(
                "INSERT INTO spiritual_counters (counter_key, counter_value, created_at, updated_at)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE counter_value = counter_value + ?, updated_at = ?",
                [$typeKey, $qty, $now, $now, $qty, $now]
            );

            // Atomic update for cumulative legacy ancestor counter
            DB::statement(
                "INSERT INTO spiritual_counters (counter_key, counter_value, created_at, updated_at)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE counter_value = counter_value + ?, updated_at = ?",
                [$legacyKey, $qty, $now, $now, $qty, $now]
            );

            // Log entry
            DB::table('ancestor_tribute_logs')->insert([
                'ancestor_id'     => $user->id,
                'recitation_type' => $type,
                'quantity'        => $qty,
                'idempotency_key' => $idempotencyKey,
                'ip_hash'         => $ipHash,
                'user_agent'      => Str::limit($request->userAgent() ?: '', 250),
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);
        });

        $stats = AncestorMemorialService::getTributeStats($user->id);

        return response()->json([
            'success'         => true,
            'ancestor_id'     => $user->id,
            'name'            => $user->name,
            'recitation_type' => $type,
            'quantity'        => $qty,
            'stats'           => $stats,
            'message'         => 'جزاک اللہ خیراً۔ آپ کا ایصالِ ثواب ریکارڈ کر لیا گیا ہے۔',
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Public Memorial Directory (یادِ رفتگاں).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function directory(Request $request)
    {
        $search = trim($request->get('q', ''));
        $city = trim($request->get('city', ''));

        $query = User::query()
            ->where(function ($q) {
                $q->whereNotNull('dod')
                  ->orWhereNotNull('yod')
                  ->orWhere(function ($sub) {
                      $sub->whereNotNull('yob')
                          ->where('yob', '>', 0)
                          ->where('yob', '<=', 1915);
                  })
                  ->orWhereRaw('CHAR_LENGTH(TRIM(COALESCE(bio, ""))) >= 80')
                  ->orWhereNull('father_id')
                  ->orWhereIn('id', [
                      'e30dd88e-f75a-422c-b32e-f6f44e85ea05', // Imam Ali (a.s)
                      'b36ab413-f3a0-4c5a-9283-ff1016ed7a3e', // Imam Hussain (a.s)
                      '52a3c857-28c1-4836-8ddf-5cd229c699c7', // Syeda Murtazai Begum
                      '80bf4e3d-7a2f-40ac-9da5-b99d9e7b5c74', // Syed Baqar Hussain
                      '3b4d8067-357c-4d10-b32c-b7b1b407c48a', // Syed Jaffer Hussain
                  ]);
            });

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($city !== '') {
            $query->where('city', 'like', "%{$city}%");
        }

        $ancestors = $query->orderBy('name', 'asc')->paginate(24)->appends($request->query());

        // Attach tribute stats for each ancestor
        $ancestorIds = $ancestors->pluck('id')->all();
        $keys = [];
        foreach ($ancestorIds as $aid) {
            $keys[] = 'ancestor_' . $aid;
        }

        $counts = DB::table('spiritual_counters')
            ->whereIn('counter_key', $keys)
            ->pluck('counter_value', 'counter_key');

        return view('memorials.index', compact('ancestors', 'counts', 'search', 'city'));
    }
}

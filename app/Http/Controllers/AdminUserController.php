<?php

namespace App\Http\Controllers;

use App\Models\UsageLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount([
            'usageLogs as ai_tutor_count' => function ($q) {
                $q->where('feature', 'ai_tutor');
            },
            'usageLogs as games_count' => function ($q) {
                $q->where('feature', 'games');
            },
        ])->orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('country') && $request->country) {
            $query->where('country_code', $request->country);
        }

        if ($request->has('verified') && $request->verified === 'yes') {
            $query->whereNotNull('phone_verified_at');
        } elseif ($request->has('verified') && $request->verified === 'no') {
            $query->whereNull('phone_verified_at');
        }

        $users = $query->paginate(20)->withQueryString();

        $countries = User::whereNotNull('country_code')
            ->select('country_code')
            ->distinct()
            ->pluck('country_code');

        return view('admin.users.index', compact('users', 'countries'));
    }

    public function show(User $user)
    {
        $user->loadCount([
            'usageLogs as ai_tutor_count' => function ($q) {
                $q->where('feature', 'ai_tutor');
            },
            'usageLogs as games_count' => function ($q) {
                $q->where('feature', 'games');
            },
        ]);

        $recentUsage = UsageLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        $usageByFeature = UsageLog::where('user_id', $user->id)
            ->select('feature', DB::raw('count(*) as count'))
            ->groupBy('feature')
            ->get();

        $usageByDay = UsageLog::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.users.show', compact('user', 'recentUsage', 'usageByFeature', 'usageByDay'));
    }
}

<?php

namespace App\Http\Controllers\Public\GET;

use App\Enums\UserPosition;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Query\JoinClause;

class DoctorsPageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $doctors = User::query()
            ->where('users.position_en', UserPosition::DOCTOR->value)
            ->where('users.is_active', true)
            ->leftJoin('user_preferences', function (JoinClause $join) {
                $join->on('user_preferences.user_id', '=', 'users.id')
                    ->whereNull('user_preferences.deleted_at');
            })
            ->select('users.*')
            ->with([
                'preferences',
                'specializations' => fn($query) => $query->active(),
            ])
            ->orderByRaw('COALESCE(user_preferences.doctors_sort_order, 65535)')
            ->orderBy('users.id')
            ->get();

        return view('public.doctors', compact('doctors'));
    }
}

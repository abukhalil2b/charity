<?php

namespace App\Http\Controllers;

use App\Models\Ask;

use Illuminate\Support\Facades\DB;

class AdminAskController extends Controller
{

    public function rejectedIndex()
    {

        $loggedUser = auth()->user();

        $permissionIds = DB::table('ask_user_permissions')
        ->where('user_id', $loggedUser->id)
        ->whereNotNull('rejected_at')
        ->pluck('ask_id');

        $asks = Ask::select('asks.id', 'asks.title', 'asks.status', 'masjeds.name', 'masjeds.haser_number')
            ->join('masjeds', 'asks.masjed_id', '=', 'masjeds.id')
            ->whereIn('asks.id', $permissionIds)
            ->where('asks.status', 'rejected')
            ->get();

        return view('ask.rejected.index', compact('asks'));
    }

    public function rejectedActivate(Ask $ask)
    {

        $ask->update([
            'status' => 'going'
        ]);

        return back();
    }
}

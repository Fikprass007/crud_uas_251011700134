<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('admin.home', [
            'campaignCount' => Campaign::count(),
            'userCount' => User::count(),
            'totalBudget' => Campaign::sum('biaya'),
            'latestCampaigns' => Campaign::orderBy('campaign_code')->take(5)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Campaign;

class CampaignController extends Controller
{
    public function home()
    {
        $campaigns = Campaign::latest()->take(3)->get();

        return view('page.home', compact('campaigns'));
    }

    public function index()
    {
        $campaigns = Campaign::latest()->paginate(9);

        return view('page.campaign', compact('campaigns'));
    }
}

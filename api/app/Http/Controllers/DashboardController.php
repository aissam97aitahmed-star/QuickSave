<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $savedLinks = $request->user()
            ->savedLinks()
            ->latest()
            ->get();

        return view('dashboard', [
            'savedLinks' => $savedLinks,
        ]);
    }
}

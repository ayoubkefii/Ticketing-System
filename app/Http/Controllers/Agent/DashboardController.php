<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Article;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('agent.dashboard');
    }
}

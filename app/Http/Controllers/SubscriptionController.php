<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    // SUBSCRIPTION PLAN
    public function index()
    {
        $plans = SubscriptionPlan::where('status', 1)
            ->latest()
            ->get();

        return view('plan.index', compact('plans'));
    }
}

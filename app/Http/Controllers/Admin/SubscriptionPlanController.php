<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionPlanController extends Controller
{
    public function create()
    {
        return view('admin.subscription-plane.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:120|unique:subscription_plans,slug',
            'price' => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'features' => 'nullable|array',
            'features.*' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['name']
        );

        // Ensure generated slug is unique
        if (
            SubscriptionPlan::where('slug', $validated['slug'])->exists()
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'slug' => 'This slug is already in use.',
                ]);
        }

        $validated['features'] = array_values(
            array_filter($validated['features'] ?? [])
        );

        SubscriptionPlan::create($validated);

        return redirect()
            ->route('subscription-plans.create')
            ->with('success', 'Subscription plan created successfully.');
    }
}

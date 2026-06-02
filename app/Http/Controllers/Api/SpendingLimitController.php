<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SpendingLimit;
use Illuminate\Http\Request;

class SpendingLimitController extends Controller
{
    public function index()
    {
        $limit = SpendingLimit::first();
        if (!$limit) {
            $limit = SpendingLimit::create(['user_id' => 1, 'monthly_limit' => 5000000]);
        }
        return response()->json(['limit' => $limit->monthly_limit]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate(['limit' => 'required|numeric']);
        
        $limit = SpendingLimit::first();
        if (!$limit) {
            $limit = SpendingLimit::create(['user_id' => 1, 'monthly_limit' => $validated['limit']]);
        } else {
            $limit->update(['monthly_limit' => $validated['limit']]);
        }
        
        return response()->json(['limit' => $limit->monthly_limit]);
    }
}

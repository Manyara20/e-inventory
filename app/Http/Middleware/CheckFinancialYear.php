<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\FinancialYear;

class CheckFinancialYear
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip the middleware for the financial years index page or other routes for managing financial years
        if ($request->routeIs('financial-years.index') || $request->routeIs('financial-years.create')) {
            return $next($request);
        }

        $activeYear = FinancialYear::where('is_active', true)->first();
        if (!$activeYear) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'No active financial year. Please create and activate a financial year.'], 403);
            }

            // Set the error message in the session for Toastr
            session()->flash('error', 'No active financial year exists. Please create one.');
            return redirect()->route('financial-years.index');
        }
    }
}

// if (!$activeYear) {
        //     return response()->json(['error' => 'No active financial year. Please create and activate a financial year.'], 403);
        // }
        // if (!FinancialYear::activeYear()) {
        //     return redirect()->route('financial-years.index')->withErrors('No active financial year exists. Please create one.');
        // }

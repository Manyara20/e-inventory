<?php

namespace App\Http\Controllers\financial;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FinancialYear;
use App\Models\OpenPrevious;
use Illuminate\Support\Facades\Validator;
use DataTables;
use SweetAlert;
use Illuminate\Support\Facades\DB;

class FinancialYearController extends Controller
{
    //
        /**
     * Create a new financial year.wqe
     */
    public function index()
    {
        return view('settings/financial-year.index');
    }

    public function list(Request $request)
    {
        if ($request->ajax()) {
            // Query the FinancialYear model with delete_status = 'Active'
            $financialYears = FinancialYear::where('delete_status', 'Available')
                ->orderBy('financial_id', 'desc')  // Order by financial_id in descending order
                ->get();
    
            return DataTables::of($financialYears)
                ->addIndexColumn()  // Adds an index column
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-checkbox" data-financial-id="' . $row->financial_id . '">';
                })
                // ->addColumn('checkbox', function ($row) {
                //     // Add a checkbox for each row
                //     return '<input type="checkbox" name="financial_ids[]" value="'.$row->financial_id.'">';
                // })
                ->addColumn('start_date', function ($row) {
                    // Format start_date
                    return $row->start_date ? \Carbon\Carbon::parse($row->start_date)->format('F j, Y') : 'N/A';
                })
                ->addColumn('end_date', function ($row) {
                    // Format end_date
                    return $row->end_date ? \Carbon\Carbon::parse($row->end_date)->format('F j, Y') : 'N/A';
                })
                ->addColumn('status', function ($row) {
                    $now = now();
                    
                    // Check if the financial year is closed and reopened
                    $reopened = DB::table('open_previous')->where('financial_id', $row->financial_id)->exists();
                    
                    if ($row->end_date && \Carbon\Carbon::parse($row->end_date)->lt($now)) {
                        if ($reopened && $row->is_active) {
                            // Show 'Reopened' badge if the year is currently active after reopening
                            return '<span class="badge bg-warning text-dark">Reopened</span>
                                    <button class="btn btn-sm btn-danger close-btn" data-financial-id="' . $row->financial_id . '"><i class="fa-solid fa-times"></i> Close Again</button>';
                        }
                
                        // Show 'Closed' badge if the year has been closed
                        return '<span class="badge bg-danger">Closed</span>
                                <button class="btn btn-sm btn-warning reopen-btn" data-financial-id="' . $row->financial_id . '"><i class="fa-solid fa-redo"></i> Reopen</button>';
                    } elseif ($row->is_active) {
                        // If active, display the 'Disable' button
                        return '<span class="badge bg-success">Active</span>
                                <button class="btn btn-sm btn-secondary disable-btn" data-financial-id="' . $row->financial_id . '"><i class="fa-solid fa-ban"></i> Disable</button>';
                    } else {
                        // If inactive, display the 'Activate' button
                        return '<span class="badge bg-secondary">Inactive</span>
                                <button class="btn btn-sm btn-success activate-btn" data-financial-id="' . $row->financial_id . '"><i class="fa-solid fa-check"></i> Activate</button>';
                    }
                })                
                // ->addColumn('status', function ($row) {
                //     $now = now();
                //     // Check if the financial year is closed
                //     if ($row->end_date && \Carbon\Carbon::parse($row->end_date)->lt($now)) {
                //         return '<span class="badge bg-danger">Closed</span>
                //                 <button class="btn btn-sm btn-warning reopen-btn" data-financial-id="' . $row->financial_id . '"><i class="fa-solid fa-redo"></i> Reopen</button>';
                //     } elseif ($row->is_active) {
                //         // If active // If the status is 'Active', display the 'Deactivate' button
                //         return '<span class="badge bg-success">Active</span>
                //                 <button class="btn btn-sm btn-secondary disable-btn" data-financial-id="' . $row->financial_id . '"><i class="fa-solid fa-ban"></i> Disable</button>';
                //     } else {
                //         // If inactive // If the status is 'Inactive', display the 'Activate' button
                //         return '<span class="badge bg-secondary">Inactive</span>
                //                 <button class="btn btn-sm btn-success activate-btn" data-financial-id="' . $row->financial_id . '"><i class="fa-solid fa-check"></i> Activate</button>';
                //     }
                // })               
                ->addColumn('actions', function ($row) {
                    // Return action buttons for edit and delete
                    return '<button class="btn btn-sm btn-primary edit-btn" data-financial_id="'.$row->financial_id.'"><i class="fa-solid fa-pen-to-square"></i>Edit</button>
                            <button class="btn btn-sm btn-danger delete-btn" data-financial_id="'.$row->financial_id.'"><i class="fa-solid fa-trash-can"></i>Delete</button>';
                })
                ->rawColumns(['checkbox', 'status', 'actions'])  // Ensure the raw HTML in status and actions is rendered correctly
                ->make(true);
        }
    }
    
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'year_name' => 'required|string|max:255|unique:financial_years,year_name',
            //'year_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            //'end_date' => 'required|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        // Calculate end_date (1 year minus 1 day from start_date)
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = $startDate->copy()->addYear()->subDay();
          // Check if a financial year with the same start and end date already exists
        $existingFinancialYear = FinancialYear::where('start_date', $startDate)
        ->where('end_date', $endDate)
        ->first();

        if ($existingFinancialYear) {
            return response()->json([
                'success' => false,
                'message' => 'A financial year with the same start and end date already exists.',
            ], 422);
        }
        // Check if the current financial year has ended
        $activeFinancialYear = FinancialYear::where('is_active', true)
        ->where('end_date', '>=', now())
        ->first();

        if ($activeFinancialYear) {
        return response()->json([
            'success' => false,
            'message' => 'Cannot create a new financial year until the current financial year has ended.',
        ], 422);
        }

        //$financialYear = FinancialYear::create($request->only(['year_name', 'start_date', 'end_date']));

        $financialYear = FinancialYear::create([
            'year_name' => $request->year_name,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => false, // New years are inactive by default
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Financial year created successfully.',
            'data' => $financialYear,
        ]);
    }

    /**
     * Update an existing financial year.
     */
    public function edit(Request $request, $financial_id)
    {
        $financialYear = FinancialYear::find($financial_id);

        if ($financialYear) {
            return response()->json($financialYear);
        }

        return response()->json(['message' => 'Financial Year not found.'], 404);
    }

    public function update(Request $request, $financial_id)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'year_name' => 'required|string|max:255|unique:financial_years,year_name,' . $financial_id . ',financial_id',
            'start_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Parse start_date and calculate end_date
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = $startDate->copy()->addYear()->subDay();

        // Check if a financial year with the same start and end date already exists (excluding current record)
        $existingFinancialYear = FinancialYear::where('start_date', $startDate)
            ->where('end_date', $endDate)
            ->where('financial_id', '!=', $financial_id)
            ->first();

        if ($existingFinancialYear) {
            return response()->json([
                'success' => false,
                'message' => 'A financial year with the same start and end date already exists.',
            ], 422);
        }

        // Ensure the current financial year cannot overlap with other active years
        $activeFinancialYear = FinancialYear::where('is_active', true)
            ->where('end_date', '>=', now())
            ->where('financial_id', '!=', $financial_id)
            ->first();

        if ($activeFinancialYear) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot update to overlap with an active financial year.',
            ], 422);
        }

        // Find the financial year by ID
        $financialYear = FinancialYear::findOrFail($financial_id);

        // Update the financial year record
        $financialYear->update([
            'year_name' => $request->year_name,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Financial year updated successfully.',
            'data' => $financialYear,
        ]);
    }


    public function oldupdate(Request $request, $financial_id)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'year_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }
    
        // Find the financial year by ID
        $financialYear = FinancialYear::findOrFail($financial_id);
    
        // Update the financial year record
        $financialYear->update([
            'year_name' => $request->year_name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);
    
        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Financial year updated successfully.',
            'data' => $financialYear,
        ]);
    }
    

    /**
     * Activate a financial year.
     */
    public function activate($financial_id)
    {
        // Check if there is an active financial year
        $activeYear = FinancialYear::where('is_active', true)->first();

        if ($activeYear) {
            // Check if the active financial year is a previously closed year
            $wasReopened = DB::table('open_previous')
                ->where('financial_id', $activeYear->financial_id)
                ->exists();

            if ($wasReopened) {
                return response()->json([
                    'success' => false,
                    'message' => 'A previously closed financial year is currently active. Please close it and provide a reason before activating a new financial year.',
                ], 400);
            }

            // Check if the active financial year has not ended
            if ($activeYear->end_date && \Carbon\Carbon::now()->lt($activeYear->end_date)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot activate a new financial year while the current one has not ended.',
                ], 400);
            }

            // Deactivate the currently active financial year
            $activeYear->update(['is_active' => false]);
        }

        // Activate the selected financial year
        $year = FinancialYear::findOrFail($financial_id);

        // Check if the selected financial year is valid for activation
        if ($year->end_date && \Carbon\Carbon::now()->gt($year->end_date)) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot activate a financial year that has already ended.',
            ], 400);
        }

        $year->is_active = true;
        $year->save();

        return response()->json([
            'success' => true,
            'message' => 'Financial year activated successfully.',
        ]);
    }

    public function oldgoodactivate($financial_id)
    {
        // Check if there is an active financial year
        $activeYear = FinancialYear::where('is_active', true)->first();

        if ($activeYear) {
            // Check if the active financial year has ended
            if ($activeYear->end_date && \Carbon\Carbon::now()->lt($activeYear->end_date)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot activate a new financial year while the current one has not ended.',
                ], 400);
            }
        }

        // Deactivate the currently active financial year
        FinancialYear::where('is_active', true)->update(['is_active' => false]);

        // Activate the selected financial year
        $year = FinancialYear::findOrFail($financial_id);

        // Check if the selected financial year is valid for activation
        if ($year->end_date && \Carbon\Carbon::now()->gt($year->end_date)) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot activate a financial year that has already ended.',
            ], 400);
        }

        $year->is_active = true;
        $year->save();

        return response()->json([
            'success' => true,
            'message' => 'Financial year activated successfully.',
        ]);
    }

    /**
     * Disable a financial year.
     */
    public function disable($financial_id)
    {
        try {
            $year = FinancialYear::findOrFail($financial_id);
            $year->is_active = false;
            $year->save();
    
            return response()->json([
                'success' => true,
                'message' => 'Financial year disabled successfully.',
            ]);
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error disabling financial year: ' . $e->getMessage());
    
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while disabling the financial year.',
            ]);
        }
    }
    
    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;

        if (!empty($ids)) {
            FinancialYear::whereIn('financial_id', $ids)->update(['delete_status' => 'Deleted']);
            return response()->json(['message' => 'Selected financial years deleted successfully.']);
        }

        return response()->json(['message' => 'No financial years selected.'], 400);
    }


    public function destroy(Request $request, $financial_id)
    {
        $financialYear = FinancialYear::findOrFail($financial_id);
        //$financialYear = FinancialYear::find($financial_id);

        if (!$financialYear) {
            return response()->json(['message' => 'Financial year not found.'], 404);
        }

        $financialYear->delete_status = 'Deleted'; // Update the delete_status field
        $financialYear->save(); // Save the changes to the database

        return response()->json(['message' => 'Financial year marked as deleted successfully.']);
    }   
     //open a closed financial year
    public function getActive()
    {
        $activeYear = FinancialYear::where('is_active', true)->first();
        return response()->json(['active' => $activeYear]);
    }

    public function reopen(Request $request)
    {
        $request->validate([
            'financial_id' => 'required|exists:financial_years,financial_id',
            'reason' => 'required|string|max:255',
            'current_active' => 'nullable|exists:financial_years,financial_id',
        ]);

        DB::transaction(function () use ($request) {
            // Close the currently active financial year
            if ($request->current_active) {
                $currentActive = FinancialYear::find($request->current_active);
                $currentActive->update(['is_active' => false]);
            }

            // Reopen the selected financial year
            $financialYear = FinancialYear::find($request->financial_id);
            $financialYear->update(['is_active' => true]);

            // Log the reopen action
            DB::table('open_previous')->insert([
                'financial_id' => $financialYear->financial_id,
                'reason' => $request->reason,
                'reopened_at' => now(),
                'closed_financial_id' => $request->current_active,
            ]);
        });

        return response()->json(['message' => 'Financial year reopened successfully.']);
    }
    // close again an opened financial year
    public function closeAgain(Request $request)
    {
        $request->validate([
            'financial_id' => 'required|exists:financial_years,financial_id',
            'reason' => 'required|string|max:255',
        ]);

        // Find the financial year to close
        $financialYearToClose = FinancialYear::find($request->financial_id);

        if (!$financialYearToClose) {
            return response()->json(['message' => 'The specified financial year does not exist.'], 404);
        }

        if (!$financialYearToClose->is_active) {
            return response()->json(['message' => 'The specified financial year is already closed.'], 400);
        }

        DB::transaction(function () use ($financialYearToClose, $request) {
            // 1. Close the current active financial year if exists
            $currentActiveFinancialYear = FinancialYear::where('is_active', true)
                ->where('financial_id', '!=', $financialYearToClose->financial_id)
                ->first();

            if ($currentActiveFinancialYear) {
                // Close the currently active financial year
                $currentActiveFinancialYear->update(['is_active' => false, 'end_date' => now()]);

                // Log the closure of the active financial year
                DB::table('open_previous')->insert([
                    'financial_id' => $currentActiveFinancialYear->financial_id,
                    'reason' => 'Automatically closed to activate a different financial year',
                    'reopened_at' => null, // No reopening action here
                    'closed_financial_id' => $currentActiveFinancialYear->financial_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 2. Close the specified financial year
            $financialYearToClose->update(['is_active' => false, 'end_date' => now()]);

            // Log the closure of the specified financial year
            DB::table('open_previous')->insert([
                'financial_id' => $financialYearToClose->financial_id,
                'reason' => $request->reason,
                'reopened_at' => now(), // Log the time this financial year was closed again
                'closed_financial_id' => $financialYearToClose->financial_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 3. Reopen the most recently closed financial year (if any) that is not active
            $lastClosedFinancialYear = FinancialYear::where('is_active', false)
                ->orderBy('end_date', 'desc') // Get the most recently closed
                ->first();

            if ($lastClosedFinancialYear) {
                // Reopen the last closed financial year
                $lastClosedFinancialYear->update(['is_active' => true, 'start_date' => now()]);
            }
        });

        return response()->json(['message' => 'The financial year was successfully closed, and the previous year has been reopened.']);
    }

    public function old2closeAgain(Request $request)
    {
        $request->validate([
            'financial_id' => 'required|exists:financial_years,financial_id',
            'reason' => 'required|string|max:255',
        ]);
            // Find the financial year to close
        $financialYearToClose = FinancialYear::find($request->financial_id);

        if (!$financialYearToClose) {
            return response()->json(['message' => 'The specified financial year does not exist.'], 404);
        }

        if (!$financialYearToClose->is_active) {
            return response()->json(['message' => 'The specified financial year is already closed.'], 400);
        }


        DB::transaction(function () use ($financialYearToClose, $request) {
            // Find the currently active financial year that is not ending
            $currentActiveFinancialYear = FinancialYear::where('is_active', true)
                ->where('financial_id', '!=', $financialYearToClose->financial_id)
                ->first();

            if ($currentActiveFinancialYear) {
                // Close the currently active financial year
                $currentActiveFinancialYear->update(['is_active' => false, 'end_date' => now()]);

                // Log the closure of the active financial year
                DB::table('open_previous')->insert([
                    'financial_id' => $currentActiveFinancialYear->financial_id,
                    'reason' => 'Automatically closed to activate a different financial year',
                    'reopened_at' => null, // No reopening action here
                    'closed_financial_id' => $currentActiveFinancialYear->financial_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Close the specified financial year
            $financialYearToClose->update(['is_active' => false, 'end_date' => now()]);

            // Log the closure of the specified financial year
            DB::table('open_previous')->insert([
                'financial_id' => $financialYearToClose->financial_id,
                'reason' => $request->reason,
                'reopened_at' => now(), // Log the time this financial year was closed again
                'closed_financial_id' => $financialYearToClose->financial_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return response()->json(['message' => 'The financial year was successfully closed.']);
    }

    public function oldcloseAgain(Request $request)
    {
        $request->validate([
            'financial_id' => 'required|exists:financial_years,financial_id',
            'reason' => 'required|string|max:255',
        ]);

        $financialYear = FinancialYear::find($request->financial_id);

        if (!$financialYear || !$financialYear->is_active) {
            return response()->json(['message' => 'The financial year is not active or already closed.'], 400);
        }

        DB::transaction(function () use ($financialYear, $request) {
            // Update the financial year status to closed
            $financialYear->update(['is_active' => false, 'end_date' => now()]);

            // Log the closure
            DB::table('open_previous')->insert([
                'financial_id' => $financialYear->financial_id,
                'reason' => $request->reason,
                'reopened_at' => now(), // Optional: Use a custom column if needed
                'closed_financial_id' => $financialYear->financial_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return response()->json(['message' => 'Financial year closed successfully.']);
    }


    
}

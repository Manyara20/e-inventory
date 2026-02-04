<?php

namespace App\Http\Controllers\section;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\section;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;
use App\Rules\UpperCase;
use Illuminate\Support\Facades\Validator;

class SectionController extends Controller
{
    //
    public function index(Request $request)
    {
        // $data = [];
        // if($request->ajax()) {
        //     $data = section::all();
        //     return DataTables::of($data)
        //         ->addIndexColumn()
        //         ->addColumn('action', function ($row) {
        //             $btn = '<a href="javascript:void(0);" data-section_id="'.$row->section_id.'"  class="btn btn-warning btn-sm editsection">Edit</a> ';
        //             $btn .= '<a href="javascript:void(0);" data-section_id="'.$row->section_id.'" class="btn btn-danger btn-sm deletesection">Delete</a>';
        //             return $btn;
        //         })
        //         ->rawColumns(['action'])
        //         ->make(true);
        // }
        
        return view('inventory.Section.index');
    }
    public function addSection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'section_name' => 'required|string|max:255',
        ]);

        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        }

        $sectionName = strtoupper($request->section_name);

        // Check if section already exists (even if removed)
        $existing = Section::whereRaw('UPPER(section_name) = ?', [$sectionName])->first();

        if ($existing) {
            if ($existing->delete_section === 'Removed') {
                // Restore the previously deleted section
                $existing->delete_section = 'Available';
                $existing->user_id = Auth::user()->id; // update user
                $existing->save();

                return response()->json(['code' => 1, 'msg' => 'Previously deleted section has been restored']);
            } else {
                // Already exists and is active
                return response()->json(['code' => 0, 'error' => ['section_name' => 'This section already exists']]);
            }
        }

        // If no section exists, create new
        $section = new Section();
        $section->section_name = $sectionName;
        $section->user_id = Auth::user()->id;
        $section->delete_section = 'Available';

        if (!$section->save()) {
            return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
        }

        return response()->json(['code' => 1, 'msg' => 'New section has been successfully saved']);
    }

    public function oldaddSection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'section_name' => 'required|unique:Section',
            // If needed to check only available ones:
            // 'section_name' => 'required|unique:Section,section_name,NULL,id,delete_section,Available',
        ]);
    
        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        } else {
            $section = new Section();
            $section->section_name = strtoupper($request->section_name); // Convert to uppercase
            $section->user_id = Auth::user()->id;
            $section->delete_section = 'Available'; // Assuming logical delete flag
    
            if (!$section->save()) {
                return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
            } else {
                return response()->json(['code' => 1, 'msg' => 'New Section has been successfully saved']);
            }
        }
    }
    
    public function getSectionList(Request $request)
    {
        $sections = section::orderBy('section_id', 'DESC')
                    ->where('delete_section', 'Available')
                    ->get();
    
        return DataTables::of($sections)
            ->addIndexColumn()
            ->addColumn('actions', function ($row) {
                return '<div class="btn-group">
                            <button class="btn btn-sm btn-primary" data-id="'.$row['section_id'].'" id="editSectionBtn">Update</button>
                            <button class="btn btn-sm btn-danger" data-id="'.$row['section_id'].'" id="deleteSectionBtn">Delete</button>
                        </div>';
            })
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="section_checkbox" data-id="'.$row['section_id'].'"><label></label>';
            })
            ->rawColumns(['actions', 'checkbox'])
            ->make(true);
    }

    //get details 
    public function getSectionDetails(Request $request)
    {
        $section_id = $request->section_id;
        $sectionDetails = section::find($section_id);
        return response()->json(['details' => $sectionDetails]);
    }


    // update 
    public function updateSectionDetails(Request $request)
    {
        $section_id = $request->sid;

        $validator = Validator::make($request->all(), [
            'section_name' => 'required|unique:Section,section_name,' . $section_id . ',section_id',
        ]);

        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        } else {
            $section = section::find($section_id);
            $section->section_name = strtoupper($request->section_name);
            $section->user_id = auth()->user()->id;

            $query = $section->save();

            if ($query) {
                return response()->json(['code' => 1, 'msg' => 'Section details have been updated']);
            } else {
                return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
            }
        }
    }


    // delete single entry
    public function deleteSection(Request $request)
    {
        $section_id = $request->section_id;

        $section = section::findOrFail($section_id);
        $section->update(['delete_section' => 'Removed']);

        if ($section) {
            return response()->json(['code' => 1, 'msg' => 'Section has been deleted from the database']);
        } else {
            return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
        }
    }
       // delete multiple  entry
    public function deleteSelectedSection(Request $request)
    {
        $section_ids = $request->section_ids;

        section::whereIn('section_id', $section_ids)->update(['delete_section' => 'Removed']);

        return response()->json(['code' => 1, 'msg' => 'Selected sections have been deleted from the database']);
    }


}

<?php

namespace App\Http\Controllers\file;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\directorate;
use App\Models\department;
use App\Models\section;
use App\Models\AdditionalFieldsData;
use App\Models\assign;
use App\Models\AssignHistory;
use App\Models\DocumentLog;
use App\Models\ReturnHistory;
use App\Models\regions;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Picqer\Barcode\BarcodeGeneratorPNG;

class FileController extends Controller
{
    //
    // Function to generate the barcode with data inside
    public function generateBarcodeWithText($barcodeData)
    {
        // Generate Barcode using Picqer Barcode Generator
        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($barcodeData, BarcodeGeneratorPNG::TYPE_CODE_128);
    
        // Create image from barcode, this automatically sets a transparent background
        $barcodeImage = imagecreatefromstring($barcode);
    
        // Create a white background image with the same dimensions
        $imageWidth = imagesx($barcodeImage);
        $imageHeight = imagesy($barcodeImage);
        $whiteBackgroundImage = imagecreatetruecolor($imageWidth, $imageHeight);
    
        // Set the background color to white
        $white = imagecolorallocate($whiteBackgroundImage, 255, 255, 255); // RGB for white
        imagefill($whiteBackgroundImage, 0, 0, $white);
    
        // Copy the generated barcode image onto the white background
        imagecopy($whiteBackgroundImage, $barcodeImage, 0, 0, 0, 0, $imageWidth, $imageHeight);
    
        // Check if the font exists
        $fontPath = public_path('vendor/fonts/arial.ttf'); // Ensure the font file is available
        if (!is_file($fontPath)) {
            throw new Exception("Font file not found at: " . $fontPath);
        }
    
        // Define font size and color
        $fontSize = 10;
        $textColor = imagecolorallocate($whiteBackgroundImage, 0, 0, 0); // Black color for text
    
        // Get the bounding box of the text to calculate its width and height
        $boundingBox = imagettfbbox($fontSize, 0, $fontPath, $barcodeData);
        $textWidth = $boundingBox[2] - $boundingBox[0];
        $textHeight = $boundingBox[1] - $boundingBox[7];
    
        // Calculate space required below the barcode (increase this value if the text still overlaps)
        $textBelowBarcodeSpace = 25; // Adjust this value based on the font size
    
        // Position the text **below** the barcode with more space
        $x = (imagesx($whiteBackgroundImage) - $textWidth) / 2; // Center the text
        $y = imagesy($whiteBackgroundImage) + $textBelowBarcodeSpace; // Ensure text is well below the barcode
    
        // Write the text to the image
        imagettftext($whiteBackgroundImage, $fontSize, 0, $x, $y, $textColor, $fontPath, $barcodeData);
    
        // Output the image as a base64-encoded string
        ob_start();
        imagepng($whiteBackgroundImage);
        $barcodeWithText = base64_encode(ob_get_clean());
        imagedestroy($barcodeImage);
        imagedestroy($whiteBackgroundImage);
    
        // Return the barcode image with text
        return $barcodeWithText;
    }


    public function issuenote(Request $request, $product_id)
    {
        $assignHistory = DB::table('Assign')
            ->leftJoin('users', 'Assign.user_id', '=', 'users.id')
            ->join('products', 'Assign.product_id', '=', 'products.product_id') // INNER JOIN to ensure product exists
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id') // LEFT JOIN to include category even if null
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id') // LEFT JOIN to include make even if null
            ->select(
                'Assign.*',
                'products.model as product_name',
                'products.serial_No as serial',
                DB::raw("CONCAT(users.name, ' ', users.last_name) as user_name"),
                'categories.category_name as category_name',
                'makes.make_name as make_name',
                'products.availability',
                'Assign.status as current_status',
                DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location"),
                'Assign.assign_date as Product_assign_date'
            )
            ->where('Assign.product_id', $product_id)
            ->first();

        if (!$assignHistory) {
            abort(404, 'Assign History not found');
        }
        $additionalFields = AdditionalFieldsData::where('product_id', $product_id)->first();

        // Concatenate product_id and serial number to generate the first 12 digits for barcode
        $barcodeData = str_pad($assignHistory->product_id, 7, '0', STR_PAD_LEFT) 
            . str_pad($assignHistory->serial, 5, '0', STR_PAD_LEFT);

        // Generate the barcode
        $barcode = $this->generateBarcodeWithText($barcodeData);

        // Generate PDF and set file name as issue-Note.pdf
        $pdf = PDF::loadView('inventory/file/issue_note', [
            'assignHistory' => $assignHistory,
            'barcode' => $barcode,
            'barcodeData' => $barcodeData,
            'additionalFields' => $additionalFields
        ])->setPaper('a4', 'landscape');

        return $pdf->download('issue-Note.pdf');
    }

    // generate document
    public function generateDocument(Request $request, $product_id)
    {
        // Check for existing document within last 24 hours
        $latestDoc = DocumentLog::where('product_id', $product_id)
            ->where('created_at', '>=', Carbon::now()->subHours(24))
            ->latest()
            ->first();
    
        if ($latestDoc) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You already generated a document for this product within the last 24 hours.',
                    'error_type' => 'restriction'
                ], 403);
            }
    
            return redirect()->back()->withErrors([
                'document_limit' => 'You already generated a document for this product within the last 24 hours.'
            ]);
        }
    
        // Validation
        $validated = $request->validate([
            'document_title' => 'required|string|max:255',
            'document_type' => 'required|in:delivery,repair,transfer,inventory update',
            'reason' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'return_date' => 'nullable|date',
            'remarks' => 'required|string',
        ]);
    
        // Create document
        DocumentLog::create([
            'product_id'      => $product_id,
            'document_title'  => $validated['document_title'],
            'document_type'   => $validated['document_type'],
            'reason'          => $validated['reason'],
            'destination'     => $validated['destination'],
            'return_date'     => $validated['return_date'],
            'remarks'         => $validated['remarks'],
        ]);
    
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Document log saved successfully',
            ]);
        }
    
        // Fallback
    }

    public function good_generateDocument(Request $request, $product_id)
    {
        // Validate the form fields
        $validated = $request->validate([
            'document_title' => 'required|string|max:255',
            'document_type' => 'required|in:delivery,repair,transfer,inventory update',
            'reason' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'return_date' => 'nullable|date',
            'remarks' => 'required|string',
        ]);
    
        // Save the form data to the document_logs table
        $documentLog = DocumentLog::create([
            'product_id'      => $product_id,
            'document_title'  => $validated['document_title'],
            'document_type'   => $validated['document_type'],
            'reason'          => $validated['reason'],
            'destination'     => $validated['destination'],
            'return_date'     => $validated['return_date'],
            'remarks'         => $validated['remarks'],
        ]);
    
        // Fetch assignment and product details
        $assignHistory = DB::table('Assign')
            ->leftJoin('users', 'Assign.user_id', '=', 'users.id')
            ->join('products', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->select(
                'Assign.*',
                'products.model as product_name',
                'products.serial_No as serial',
                DB::raw("CONCAT(users.name, ' ', users.last_name) as user_name"),
                'categories.category_name',
                'makes.make_name',
                'products.availability',
                DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location")
            )
            ->where('Assign.product_id', $product_id)
            ->first();
    
        if (!$assignHistory) {
            abort(404, 'Assign History not found');
        }
    
        // Fetch additional fields and generate barcode
        $additionalFields = AdditionalFieldsData::where('product_id', $product_id)->first();
        $barcodeData = str_pad($assignHistory->product_id, 7, '0', STR_PAD_LEFT)
            . str_pad($assignHistory->serial, 5, '0', STR_PAD_LEFT);
        $barcode = $this->generateBarcodeWithText($barcodeData);
    
        // Generate PDF
        $view = 'inventory.file.partials.gate_pass_template';
        $pdf = PDF::loadView($view, [
            'assignHistory'    => $assignHistory,
            'barcode'          => $barcode,
            'barcodeData'      => $barcodeData,
            'additionalFields' => $additionalFields,
            'documentLog'      => $documentLog,
        ])->setPaper('a4', 'landscape');
    
        $filename = Str::slug($documentLog->document_title, '-') . '.pdf';
    
        return $pdf->stream($filename);
        //return $pdf->download($filename);
    }

    public function downloadDocument($product_id)
    {
        $documentLog = DocumentLog::where('product_id', $product_id)->firstOrFail();

        // Fetch the same info you used for generate
        $assignHistory = DB::table('Assign')
            ->leftJoin('users', 'Assign.user_id', '=', 'users.id')
            ->join('products', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->select(
                'Assign.*',
                'products.model as product_name',
                'products.serial_No as serial',
                DB::raw("CONCAT(users.name, ' ', users.last_name) as user_name"),
                'categories.category_name',
                'makes.make_name',
                'products.availability',
                DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location")
            )
            ->where('Assign.product_id', $product_id)
            ->first();

        $additionalFields = AdditionalFieldsData::where('product_id', $product_id)->first();

        $barcodeData = str_pad($assignHistory->product_id, 7, '0', STR_PAD_LEFT)
            . str_pad($assignHistory->serial, 5, '0', STR_PAD_LEFT);
        $barcode = $this->generateBarcodeWithText($barcodeData);

        $pdf = PDF::loadView('inventory.file.partials.gate_pass_template', [
            'assignHistory' => $assignHistory,
            'barcode' => $barcode,
            'barcodeData' => $barcodeData,
            'additionalFields' => $additionalFields,
            'documentLog' => $documentLog,
        ])->setPaper('a4', 'landscape');

        $filename = Str::slug($documentLog->document_title, '-') . '.pdf';

        return $pdf->download($filename);
    }

    
    public function old1generateDocument(Request $request, $product_id)
    {
        // Validate the form fields
        $validated = $request->validate([
            'document_title' => 'required|string|max:255',
            'document_type' => 'required|in:delivery,repair,transfer,inventory update',
            'reason' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'return_date' => 'nullable|date',
            'remarks' => 'required|string',
        ]);

        // Save the form data to the document_logs table
        $documentLog = DocumentLog::create([
            'product_id'      => $product_id,
            'document_title'  => $validated['document_title'],
            'document_type'   => $validated['document_type'],
            'reason'          => $validated['reason'],
            'destination'     => $validated['destination'],
            'return_date'     => $validated['return_date'],
            'remarks'         => $validated['remarks'],
        ]);

        // Fetch assignment and product details
        $assignHistory = DB::table('Assign')
            ->leftJoin('users', 'Assign.user_id', '=', 'users.id')
            ->join('products', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->select(
                'Assign.*',
                'products.model as product_name',
                'products.serial_No as serial',
                DB::raw("CONCAT(users.name, ' ', users.last_name) as user_name"),
                'categories.category_name',
                'makes.make_name',
                'products.availability',
                DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location")
            )
            ->where('Assign.product_id', $product_id)
            ->first();

        if (!$assignHistory) {
            abort(404, 'Assign History not found');
        }

        // Fetch additional fields and generate barcode
        $additionalFields = AdditionalFieldsData::where('product_id', $product_id)->first();
        $barcodeData = str_pad($assignHistory->product_id, 7, '0', STR_PAD_LEFT)
            . str_pad($assignHistory->serial, 5, '0', STR_PAD_LEFT);
        $barcode = $this->generateBarcodeWithText($barcodeData);

        // Generate PDF
        $view = 'inventory.file.partials.gate_pass_template';
        $pdf = PDF::loadView($view, [
            'assignHistory'    => $assignHistory,
            'barcode'          => $barcode,
            'barcodeData'      => $barcodeData,
            'additionalFields' => $additionalFields,
            'documentLog'      => $documentLog,
        ])->setPaper('a4', 'landscape');

        $filename = Str::slug($documentLog->document_title, '-') . '.pdf';

        return $pdf->stream($filename);
        //return $pdf->download($filename);
    }

    public function oldgenerateDocument(Request $request, $product_id)
    {
        $request->validate([
            'document_type' => 'required|in:delivery,repair',
        ]);

        $assignHistory = DB::table('Assign')
            ->leftJoin('users', 'Assign.user_id', '=', 'users.id')
            ->join('products', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->select(
                'Assign.*',
                'products.model as product_name',
                'products.serial_No as serial',
                DB::raw("CONCAT(users.name, ' ', users.last_name) as user_name"),
                'categories.category_name',
                'makes.make_name',
                'products.availability',
                DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location")
            )
            ->where('Assign.product_id', $product_id)
            ->first();

        if (!$assignHistory) {
            abort(404, 'Assign History not found');
        }
        //dd($assignHistory);
        $additionalFields = AdditionalFieldsData::where('product_id', $product_id)->first();

        $barcodeData = str_pad($assignHistory->product_id, 7, '0', STR_PAD_LEFT) 
            . str_pad($assignHistory->serial, 5, '0', STR_PAD_LEFT);
        $barcode = $this->generateBarcodeWithText($barcodeData);

        // Choose the correct view based on the selected document type
        // $view = $request->document_type === 'delivery'
        //     ? 'inventory.file.delivery_gate_pass'
        //     : 'inventory.file.repair_gate_pass';
        //    // dd($view);
        $view = 'inventory.file.partials.gate_pass_template';

        $documentTitle = $request->document_type === 'delivery'
            ? 'ICT Equipment Delivery Gate Pass'
            : 'ICT Equipment Repair Gate Pass';

        $pdf = PDF::loadView($view, [
            'assignHistory' => $assignHistory,
            'barcode' => $barcode,
            'barcodeData' => $barcodeData,
            'additionalFields' => $additionalFields,
            'documentType' => $request->document_type
        ])->setPaper('a4', 'landscape');
        //dd($pdf);
        $filename = $request->document_type === 'delivery'
            ? 'ICT-Delivery-GatePass.pdf'
            : 'ICT-Repair-GatePass.pdf';

        return $pdf->download($filename);
    }
    public function storeAndGenerate(Request $request, $product_id)
    {
        $validated = $request->validate([
            'document_title' => 'required|string|max:255',
            'document_type' => 'required|in:delivery,repair',
            'reason' => 'required|string|max:255',
            'destination' => 'nullable|string|max:255',
            'return_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        // Save document data
        $log = DocumentLog::create([
            'product_id' => $product_id,
            'document_title' => $validated['document_title'],
            'document_type' => $validated['document_type'],
            'reason' => $validated['reason'],
            'destination' => $validated['destination'],
            'return_date' => $validated['return_date'],
            'remarks' => $validated['remarks'],
        ]);

        // Append log to additionalFields and generate PDF
        $request->merge(['log_id' => $log->id]);

        return app()->call([$this, 'generateDocument'], [
            'request' => $request,
            'product_id' => $product_id
        ]);
    }
}

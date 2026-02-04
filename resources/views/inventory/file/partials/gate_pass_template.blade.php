@if($assignHistory)
<div class="invoice-box">
    {{-- Header --}}
    <div style="text-align: center; margin-top: 20px; margin-bottom: 20px;">
        <img src="{{ public_path('vendor/img/image.jfif') }}" height="60" width="60" style="display: block; margin: 0 auto;" />
        <h1 style="margin: 10px 0;">{{ $documentLog->document_title ?? 'ICT Equipment Gate Pass / Delivery Note' }}</h1>
        <span style="font-size: 18px; font-weight: bold;">{{ ucfirst($documentLog->document_type) ?? 'Delivery/Repair' }}</span>
    </div>    

    {{-- Movement Type and Barcode --}}
    <div class="row">
        <div class="col-sm-6">
            <strong>Movement Type:</strong> 
            <span>{{ $additionalFields->movement_type ?? 'Delivery/Repair' }}</span>
        </div>
        <div class="col-sm-6 text-center">
            <img src="data:image/png;base64,{{ $barcode }}" alt="Barcode" style="width: 300px; height: 20px;" />
            <div><strong>Barcode Ref:</strong> {{ $barcodeData }}</div>
        </div>
    </div>

    <hr>

    {{-- Equipment Details --}}
    <table>
        <thead>
            <tr class="heading"><td colspan="2">Equipment Details</td></tr>
        </thead>
        <tbody>
            <tr class="details"><td><strong>Category:</strong></td><td>{{ $assignHistory->category_name ?? 'N/A' }}</td></tr>
            <tr class="details"><td><strong>Make:</strong></td><td>{{ $assignHistory->make_name ?? 'N/A' }}</td></tr>
            <tr class="details"><td><strong>Model:</strong></td><td>{{ $assignHistory->product_name ?? 'N/A' }}</td></tr>
            <tr class="details"><td><strong>Serial Number:</strong></td><td>{{ $assignHistory->serial ?? 'N/A' }}</td></tr>
            <tr class="details"><td><strong>KFS Number:</strong></td><td>{{ $assignHistory->KFS_number ?? 'N/A' }}</td></tr>
            <tr class="details"><td><strong>Current Location:</strong></td><td>{{ $assignHistory->current_location ?? 'N/A' }}</td></tr>
        </tbody>
    </table>

    <hr>

    {{-- Movement Details --}}
    <table>
        <thead>
            <tr class="heading"><td colspan="2">Movement Details</td></tr>
        </thead>
        <tbody>
            <tr class="details"><td><strong>Destination Station / Repair Center:</strong></td><td>{{ $documentLog->destination ?? 'N/A' }}</td></tr>
            <tr class="details"><td><strong>Reason for Movement:</strong></td><td>{{ $documentLog->reason ?? 'Equipment Repair / Delivery' }}</td></tr>
            <tr class="details"><td><strong>Estimated Return Date (if any):</strong></td>
                <td>
                    @if(!empty($documentLog->return_date))
                        {{ \Carbon\Carbon::parse($documentLog->return_date)->format('F d, Y') }}
                    @else
                        N/A
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <hr>

    {{-- Issued by --}}
    <table>
        <tr>
            <td style="width: 50%;">
                <strong>Issued by:</strong> {{ $assignHistory->user_name ?? 'N/A' }}<br>
                <strong>Date:</strong> {{ now()->format('F d, Y') }}<br>
                <strong>Signature:</strong> _________________________
            </td>
            <td style="width: 50%;">
                <strong>Designation:</strong> _________________________<br>
                <strong>Contact:</strong> _________________________
            </td>
        </tr>
    </table>

    <hr>

    {{-- Approved by --}}
    <table>
        <tr>
            <td style="width: 50%;">
                <strong>Approved by:</strong> _________________________<br>
                <strong>Date:</strong> _________________________
            </td>
            <td style="width: 50%;">
                <strong>Signature:</strong> _________________________<br>
                <strong>Designation:</strong> _________________________
            </td>
        </tr>
    </table>

    <hr>

    {{-- Received at Destination --}}
    <table>
        <tr>
            <td style="width: 50%;">
                <strong>Received at Destination by:</strong> _________________________<br>
                <strong>Date:</strong> _________________________
            </td>
            <td style="width: 50%;">
                <strong>Signature:</strong> _________________________<br>
                <strong>Designation:</strong> _________________________
            </td>
        </tr>
    </table>

    {{-- Remarks --}}
    @if(!empty($documentLog->remarks))
        <hr>
        <table>
            <tr>
                <td><strong>Remarks:</strong></td>
                <td>{{ $documentLog->remarks }}</td>
            </tr>
        </table>
    @endif

</div>
@else
<div class="alert alert-danger">
    <strong>Whoops!</strong> Product not found.
</div>
@endif

{{-- Styles --}}
<style>
    .invoice-box {
        width: 100%;
        padding: 10px;
        margin: auto;
        border: 1px solid #eee;
        background: #fff;
        font-size: 12px;
        line-height: 1.3;
        font-family: 'Arial', sans-serif;
        page-break-inside: avoid;
    }

    .invoice-box h1 {
        font-size: 20px;
        margin: 10px 0;
    }

    .invoice-box table {
        width: 100%;
        border-collapse: collapse;
    }

    .invoice-box table td {
        padding: 8px;
        vertical-align: top;
    }

    .invoice-box table .heading td {
        background: #f8f9fa;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
    }

    .invoice-box table .details td {
        border-bottom: 1px solid #ddd;
    }

    .text-center {
        text-align: center;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            transform: rotate(-90deg);
        }

        .invoice-box {
            border: none;
            font-size: 10px;
        }

        hr {
            display: none;
        }
    }
</style>

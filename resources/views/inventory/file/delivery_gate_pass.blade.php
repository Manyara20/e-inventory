{{-- delivery_gate_pass --}}
{{-- @extends('layouts.app') --}}

@section('content')
    @include('inventory.file.partials.gate_pass_template', ['documentTitle' => 'ICT Equipment Delivery Gate Pass'])
@endsection


@if($assignHistory)
<div class="invoice-box">
    <div style="text-align: center;">
        <img src="{{ public_path('vendor/img/image.jfif') }}" height="60px" width="60px" />
        <h1>{{ $documentTitle ?? 'ICT Equipment Gate Pass / Delivery Note' }}</h1>
        <p><em>To be used for off-premise movement (e.g., repair, inter-station delivery)</em></p>
    </div>

    <div class="row">
        <div class="col-sm-6 text-left">
            <strong>Movement Type:</strong> 
            <span>{{ $additionalFields->movement_type ?? 'Delivery/Repair' }}</span>
        </div>
        <div class="col-sm-6 text-center">
            <img src="data:image/png;base64,{{ $barcode }}" alt="Barcode" style="width: 300px; height: 20px;" />
            <div><strong>Barcode Ref:</strong> {{ $barcodeData }}</div>
        </div>
    </div>

    <hr>

    <table>
        <tr class="heading"><td colspan="2">Equipment Details</td></tr>
        <tr class="details"><td><strong>Category:</strong></td><td>{{ $assignHistory->category_name }}</td></tr>
        <tr class="details"><td><strong>Make:</strong></td><td>{{ $assignHistory->make_name }}</td></tr>
        <tr class="details"><td><strong>Model:</strong></td><td>{{ $assignHistory->product_name }}</td></tr>
        <tr class="details"><td><strong>Serial Number:</strong></td><td>{{ $assignHistory->serial }}</td></tr>
        <tr class="details"><td><strong>KFS Number:</strong></td><td>{{ $assignHistory->KFS_number }}</td></tr>
        <tr class="details"><td><strong>Current Location:</strong></td><td>{{ $assignHistory->current_location }}</td></tr>
    </table>

    <hr>

    <table>
        <tr class="heading"><td colspan="2">Movement Details</td></tr>
        <tr class="details"><td><strong>Destination Station / Repair Center:</strong></td><td>{{ $additionalFields->destination ?? 'N/A' }}</td></tr>
        <tr class="details"><td><strong>Reason for Movement:</strong></td><td>{{ $additionalFields->reason ?? 'Equipment Repair / Delivery' }}</td></tr>
        <tr class="details"><td><strong>Estimated Return Date (if any):</strong></td><td>{{ $additionalFields->return_date ?? 'N/A' }}</td></tr>
    </table>

    <hr>

    <table>
        <tr>
            <td class="text-right" style="width: 50%;">
                <strong>Issued by:</strong> {{ $assignHistory->user_name }}<br>
                <strong>Date:</strong> {{ now()->format('F d, Y') }}<br>
                <strong>Signature:</strong> _________________________
            </td>
            <td class="text-left" style="width: 50%;">
                <strong>Designation:</strong> _________________________<br>
                <strong>Contact:</strong> _________________________
            </td>
        </tr>
    </table>

    <hr>

    <table>
        <tr>
            <td class="text-right" style="width: 50%;">
                <strong>Approved by:</strong> _________________________<br>
                <strong>Date:</strong> _________________________
            </td>
            <td class="text-left" style="width: 50%;">
                <strong>Signature:</strong> _________________________<br>
                <strong>Designation:</strong> _________________________
            </td>
        </tr>
    </table>

    <hr>

    <table>
        <tr>
            <td class="text-right" style="width: 50%;">
                <strong>Received at Destination by:</strong> _________________________<br>
                <strong>Date:</strong> _________________________
            </td>
            <td class="text-left" style="width: 50%;">
                <strong>Signature:</strong> _________________________<br>
                <strong>Designation:</strong> _________________________
            </td>
        </tr>
    </table>

    @if($additionalFields && !empty($additionalFields->data))
        @php
            $decodedData = json_decode($additionalFields->data, true);
            $remarks = collect($decodedData)->first(fn ($val, $key) => strtolower($key) === 'remarks');
        @endphp
        @if(!empty($remarks))
            <hr>
            <table>
                <tr>
                    <td><strong>Remarks:</strong></td>
                    <td>{{ $remarks }}</td>
                </tr>
            </table>
        @endif
    @endif
</div>
@else
<div class="alert alert-danger">
    <strong>Whoops!</strong> Product not found.
</div>
@endif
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

    .invoice-box table tr.heading td {
        background: #f8f9fa;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
        text-align: left;
    }

    .invoice-box table tr.details td {
        border-bottom: 1px solid #ddd;
        text-align: left;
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
            -webkit-transform: rotate(-90deg);
            -moz-transform: rotate(-90deg);
            -ms-transform: rotate(-90deg);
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

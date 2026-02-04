@if($assignHistory)
<div class="invoice-box">
    <div style="text-align: center;">
        <img src="{{ public_path('vendor/img/image.jfif') }}" height="60px" width="60px" />
    </div>
    <div class="row">
        <div class="col-sm-6 text-left">
            <h1 class="text-center">ICT Equipments Issue Note Details</h1>
        </div>
        <div class="col-sm-6 text-center">
            <img src="data:image/png;base64,{{ $barcode }}" alt="Barcode" style="width: 300px; height: 20px;" />
            <div><strong>{{ $barcodeData }}:</strong> </div>
        </div>
    </div>
    <hr>
    <table>
        <tr class="information">
            <td colspan="2">
                <table>
                    <tr>
                        <td>
                            <strong>Category Details:</strong> {{ $assignHistory->category_name }}<br>
                            <strong>Manufacture:</strong> {{ $assignHistory->make_name }}<br>
                            <strong>Model:</strong> {{ $assignHistory->product_name }}<br>
                            <strong>Product Serial Number:</strong> {{ $assignHistory->serial }}<br>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr class="heading">
            <td>Details</td>
            <td>Value</td>
        </tr>
        <tr class="details">
            <td>Assigned To</td>
            <td>{{ $assignHistory->staff_name }}</td>
        </tr>
        <tr class="details">
            <td>KFS Number</td>
            <td>{{ $assignHistory->KFS_number }}</td>
        </tr>
        <tr class="details">
            <td>Location</td>
            <td>{{ $assignHistory->current_location }}</td>
        </tr>
    </table>
    <hr>
    <table>
        <tr>
            <td class="table-primary text-right" style="width: 50%;">
                <strong>Issued by:</strong> {{ $assignHistory->user_name }}<br>
                <span style="display: block; height: 15px;"></span>
                <strong>Issue Date:</strong> {{ \Carbon\Carbon::now()->format('F d, Y') }}<br>
            </td>
            <td class="table-primary text-left" style="width: 50%;">
                <strong>Signature:</strong> ______________________________<br>
                <span style="display: block; height: 15px;"></span>
                <strong>Designation #:</strong> __________________________<br>
            </td>
        </tr>
    </table>
        <hr>
    <table>
        <tr>
            <td class="table-primary text-right" style="width: 50%;">
                <strong>Approved by:</strong> __________________________<br>
                <span style="display: block; height: 15px;"></span>
                <strong>Date:</strong> __________________________________<br>
            </td>
            <td class="table-primary text-left" style="width: 50%;">
                <strong>Signature:</strong> ______________________________<br>
                <span style="display: block; height: 15px;"></span>
                <strong>Designation #:</strong> __________________________<br>
            </td>
        </tr>
    </table>
        <hr>
    <table>
        <tr>
            <td class="table-primary text-right" style="width: 50%;">
                <strong>Received by:</strong> _________________________<br>
                <span style="display: block; height: 15px;"></span>
                <strong>Date:</strong> ________________________________<br>
            </td>
            <td class="table-primary text-left" style="width: 50%;">
                <strong>Signature:</strong> ______________________________<br>
                <span style="display: block; height: 15px;"></span>
                <strong>Designation #:</strong> __________________________<br>
            </td>
        </tr>        
    </table>
    {{-- <hr> --}}
    @if($additionalFields && !empty($additionalFields->data))
        @php
            $decodedData = json_decode($additionalFields->data, true);  // ✅ Decode first
            $remarks = null;

            if (is_array($decodedData)) {
                $remarks = collect($decodedData)->first(function ($value, $key) {
                    return strtolower($key) === 'remarks';  // ✅ Case-insensitive search
                });
            }
        @endphp

        @if(!empty($remarks))
            <hr>
            <table>
                <tr class="details">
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



    {{-- @if($additionalFields && !empty($additionalFields->data))
        @php $decodedData = json_decode($additionalFields->data, true); @endphp
        @if(is_array($decodedData))
            <hr>
            <h4>Additional Product Details</h4>
            <table>
                @foreach($decodedData as $key => $value)
                    <tr class="details">
                        <td><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong></td>
                        <td>{{ $value }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    @endif --}}

@php
    // ====== Apnar Settings table-er column naam onujayi ei 5 ta line change korun ======
    $companyName = $setting->company_name ?? ($setting->name ?? 'Company Name');
    $companyAddress = $setting->address ?? '';
    $companyPhone = $setting->phone ?? '';
    $companyEmail = $setting->email ?? '';
    $logoFile = $setting->logo ?? null; // jemon: uploads/setting/logo.png
    // ================================================================================

    // PDF-e local file path lage, browser print-e URL lage
    $logoSrc = null;
    if ($logoFile) {
        if ($isPdf) {
            $path = public_path($logoFile);
            $logoSrc = file_exists($path) ? $path : null;
        } else {
            $logoSrc = asset($logoFile);
        }
    }

    $typeText = ['' => 'All', '1' => 'Normal Package', '2' => 'Customize Package'];
    $payText = ['' => 'All', '0' => 'Unpaid', '1' => 'Paid'];
    $statusText = ['' => 'All', '0' => 'Pending', '1' => 'Confirmed', '2' => 'Cancelled'];
@endphp
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Order List Report</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 10mm 14mm 10mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 8px;
            color: #000;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* ===== Header ===== */
        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo {
            max-height: 50px;
            max-width: 110px;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 2px;
        }

        .company-info {
            font-size: 8px;
            line-height: 1.5;
        }

        .header-line {
            border: 0;
            border-top: 1.5px solid #000;
            margin: 8px 0 6px;
        }

        /* ===== Report title ===== */
        .report-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 4px 0 2px;
        }

        .report-period {
            text-align: center;
            font-size: 9px;
            margin-bottom: 6px;
        }

        .filter-box {
            border: 1px solid #000;
            padding: 3px 6px;
            margin-bottom: 8px;
            font-size: 8px;
        }

        /* ===== Data table (shada-kala) ===== */
        .data-table th,
        .data-table td {
            border: 1px solid #000;
            padding: 3px 4px;
            text-align: left;
        }

        .data-table th {
            font-size: 8px;
            font-weight: bold;
            text-align: center;
        }

        .data-table tfoot td {
            font-weight: bold;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .r {
            text-align: right !important;
        }

        .c {
            text-align: center !important;
        }

        /* ===== Signature ===== */
        .sign-table {
            margin-top: 40px;
            page-break-inside: avoid;
        }

        .sign-table td {
            border: none;
            width: 33%;
            text-align: center;
            padding: 0 15px;
        }

        .sign-line {
            border-top: 1px solid #000;
            padding-top: 3px;
            font-size: 8px;
        }

        /* ===== Footer ===== */
        .footer {
            position: fixed;
            bottom: -8mm;
            left: 0;
            right: 0;
            font-size: 7px;
            border-top: 1px solid #000;
            padding-top: 3px;
        }

        .footer table td {
            border: none;
            padding: 0;
        }
    </style>
</head>

<body>

    {{-- Footer (har page-e) --}}
    <div class="footer">
        <table>
            <tr>
                <td>Printed on: {{ now()->format('d-m-Y h:i A') }}</td>
                <td class="r">{{ $companyName }}</td>
            </tr>
        </table>
    </div>

    {{-- Header: Logo + Company info --}}
    <table class="header-table">
        <tr>
            <td style="width:120px;">

            </td>
            <td class="c">
                @if ($logoSrc)
                    <img src="{{ $logoSrc }}" class="logo" alt="Logo">
                @endif
                <div class="company-info">
                    @if ($companyAddress)
                        {{ $companyAddress }}<br>
                    @endif
                    @if ($companyPhone)
                        Phone: {{ $companyPhone }}
                    @endif
                    @if ($companyPhone && $companyEmail)
                        &nbsp;|&nbsp;
                    @endif
                    @if ($companyEmail)
                        Email: {{ $companyEmail }}
                    @endif
                </div>
            </td>
            <td style="width:120px;"></td>
        </tr>
    </table>

    <hr class="header-line">

    {{-- Title --}}
    <div class="report-title">Order List Report</div>
    <div class="report-period">
        Period: {{ \Carbon\Carbon::parse($from)->format('d-m-Y') }}
        to {{ \Carbon\Carbon::parse($to)->format('d-m-Y') }}
    </div>



    {{-- Data table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:3%">#</th>
                <th>Order No</th>
                <th>Type</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Subtotal</th>
                <th>Discount</th>
                <th>Card Chg.</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $r)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>{{ $r->quick_no }}</td>
                    <td>{{ $r->order_type == 2 ? 'Customize' : 'Normal' }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->date)->format('d-m-Y') }}</td>
                    <td>{{ $r->customer->name ?? 'N/A' }}</td>
                    <td>{{ $r->customer->phone ?? 'N/A' }}</td>
                    <td class="r">{{ number_format($r->display_subtotal, 2) }}</td>
                    <td class="r">{{ number_format($r->discount, 2) }}</td>
                    <td class="r">{{ number_format($r->card_charge, 2) }}</td>
                    <td class="r">{{ number_format($r->total_amount, 2) }}</td>
                    <td class="c">{{ (int) $r->payment_status === 1 ? 'Paid' : 'Unpaid' }}</td>
                    <td class="c">
                        @if ((int) $r->status === 1)
                            Confirmed
                        @elseif ((int) $r->status === 2)
                            Cancelled
                        @else
                            Pending
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="c">No data found!</td>
                </tr>
            @endforelse
        </tbody>
        @if ($rows->count())
            <tfoot>
                <tr>
                    <td colspan="6" class="r">Grand Total</td>
                    <td class="r">{{ number_format($totals['subtotal'], 2) }}</td>
                    <td class="r">{{ number_format($totals['discount'], 2) }}</td>
                    <td class="r">{{ number_format($totals['card_charge'], 2) }}</td>
                    <td class="r">{{ number_format($totals['total'], 2) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        @endif
    </table>

    {{-- Signature --}}
    <table class="sign-table">
        <tr>
            <td>
                <div class="sign-line">Prepared By</div>
            </td>
            <td>
                <div class="sign-line">Checked By</div>
            </td>
            <td>
                <div class="sign-line">Approved By</div>
            </td>
        </tr>
    </table>

    {{-- PDF-e page number (shudhu PDF-e kaj kore) --}}
    @if ($isPdf)
        <script type="text/php">
            if (isset($pdf)) {
                $font = $fontMetrics->get_font("DejaVu Sans", "normal");
                $pdf->page_text($pdf->get_width() - 80, $pdf->get_height() - 22, "Page {PAGE_NUM} of {PAGE_COUNT}", $font, 7, [0, 0, 0]);
            }
        </script>
    @endif
    @if (!$isPdf)
        <script>
            // Print dialog bondho hole (Print ba Cancel, duitai) tab close hobe
            window.addEventListener('afterprint', function() {
                window.close();
            });

            window.addEventListener('load', function() {
                // Logo load howar por print dialog kholo
                setTimeout(function() {
                    window.print();
                }, 300);
            });
        </script>
    @endif
</body>

</html>

@php
    $due = $order->total_amount - $paidAmount;

    // Settings
    $logoPath = $setting->logo ?? null;
    $logoUrl = $logoPath ? asset($logoPath) : null;

    $hotline = collect([
        $setting->contact_number_one ?? null,
        $setting->contact_number_two ?? null,
        $setting->contact_number_three ?? null,
    ])
        ->filter()
        ->implode(' | ');
    $siteEmail = $setting->email ?? 'contact@grameenkalyan.com';
    $website = $setting->website ?? 'www.grameenkalyan.com';
    $siteAddress =
        $setting->address ?? '5th Floor, Grameen Telecom Bhaban, 53/1 Box Nagar, Mirpur 1, Dhaka 1216, Bangladesh';

    $cardCharge = (float) ($order->card_charge ?? 0);

    // Original (regular) cost of a package = sum of its individual test prices.
    // If test prices are missing, fall back to the package price (no strikethrough).
    $originalOf = function ($d) {
        $tests = optional($d->package)->details ? $d->package->details->map(fn($pd) => $pd->test)->filter() : collect();
        return max((float) $tests->sum('price'), (float) $d->price);
    };

    $originalTotal = $order->details->sum(fn($d) => $originalOf($d));
    $totalCost = $originalTotal + $cardCharge;
    $saved = $totalCost - $order->total_amount;
@endphp

<style>
    @page {
        size: A4;
        margin: 0;
    }

    .gk-wrap {
        font-family: Arial, Helvetica, sans-serif;
        color: #333;
        background: #fff;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    @media print {

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
        }

        .gk-wrap {
            min-height: 296mm;
            display: flex;
            flex-direction: column;
        }

        .gk-body {
            flex: 1;
        }
    }

    /* Header */
    .gk-head {
        background: #0d5f2e;
        border-bottom: 6px solid #c4943a;
        padding: 28px 14mm;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .gk-head img {
        max-height: 48px;
    }

    .gk-sub {
        color: #f1d48a;
        font-weight: 700;
        font-size: 14px;
        margin-top: 14px;
    }

    .gk-inv-title {
        font-size: 34px;
        font-weight: 700;
        color: #fff;
        text-align: right;
        line-height: 1.1;
    }

    .gk-inv-no {
        color: #f1d48a;
        font-weight: 700;
        font-size: 14px;
        text-align: right;
        margin-top: 8px;
    }

    .gk-inv-date {
        color: #fff;
        font-size: 14px;
        text-align: right;
        margin-top: 6px;
    }

    .gk-body {
        padding: 28px 10mm 10px;
    }

    /* Cards */
    .gk-cards {
        display: flex;
        gap: 24px;
        margin-bottom: 28px;
        align-items: stretch;
    }

    .gk-card {
        flex: 1;
        background: #eaf5ee;
        border: 1px solid #cfe3d6;
        border-left: 5px solid #c4943a;
        border-radius: 10px;
        padding: 18px 22px;
    }

    .gk-card h6 {
        margin: 0 0 8px;
        font-size: 11px;
        text-transform: uppercase;
        color: #c4943a;
        letter-spacing: .3px;
    }

    .gk-card .name {
        font-size: 18px;
        font-weight: 700;
        color: #111;
        margin-bottom: 8px;
    }

    .gk-card p {
        margin: 0 0 5px;
        font-size: 13px;
        color: #666;
    }

    /* Package table */
    .gk-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }

    .gk-table thead th {
        background: #0d5f2e;
        color: #fff;
        font-size: 12px;
        text-transform: uppercase;
        padding: 14px 12px;
        text-align: left;
    }

    .gk-table thead th:first-child {
        border-radius: 10px 0 0 10px;
    }

    .gk-table thead th:last-child {
        border-radius: 0 10px 10px 0;
    }

    .gk-table thead th.c {
        text-align: center;
    }

    .gk-table thead th.r {
        text-align: right;
    }

    .gk-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #d6e6dc;
        vertical-align: top;
    }

    .gk-table tbody tr.pkg-row td {
        background: #eaf5ee;
    }

    .gk-table tbody tr.fee-row td {
        background: #fff;
    }

    .gk-table .idx {
        color: #c4943a;
        font-weight: 700;
    }

    .gk-table .pkg {
        color: #0d5f2e;
        font-weight: 700;
        font-size: 16px;
    }

    .gk-table .inc {
        font-size: 11px;
        color: #777;
        margin-top: 6px;
        line-height: 1.5;
    }

    .gk-table .c {
        text-align: center;
    }

    .gk-table .r {
        text-align: right;
    }

    .gk-amt {
        font-weight: 700;
        color: #111;
    }

    .gk-strike {
        text-decoration: line-through;
        color: #888;
        font-weight: 400;
        font-size: 13px;
    }

    /* Bottom */
    .gk-bottom {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .gk-next {
        width: 50%;
        padding-right: 30px;
    }

    .gk-next h6 {
        margin: 0 0 8px;
        font-size: 12px;
        text-transform: uppercase;
        color: #c4943a;
    }

    .gk-next p {
        margin: 0;
        font-size: 13px;
        color: #777;
        line-height: 1.6;
    }

    .gk-note {
        margin-top: 10px !important;
    }

    .gk-sum-wrap {
        width: 45%;
    }

    .gk-sum {
        width: 100%;
        border-collapse: collapse;
    }

    .gk-sum td {
        padding: 6px 8px;
        font-size: 14px;
        color: #777;
    }

    .gk-sum td.r {
        text-align: right;
    }

    .gk-sum .save td {
        color: #0d5f2e;
        font-weight: 700;
    }

    .gk-total {
        background: #0d5f2e;
        border-left: 5px solid #c4943a;
        border-radius: 10px;
        padding: 18px 20px;
        margin-top: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .gk-total .l {
        color: #f1d48a;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
    }

    .gk-total .v {
        color: #fff;
        font-weight: 700;
        font-size: 24px;
    }

    .gk-pay {
        font-size: 12px;
        margin-top: 8px;
        width: 100%;
        border-collapse: collapse;
    }

    .gk-pay td {
        padding: 4px 8px;
        color: #666;
    }

    .gk-pay .l {
        color: #0d5f2e;
        font-weight: 700;
    }

    .gk-thanks {
        text-align: center;
        color: #0d5f2e;
        font-weight: 700;
        font-size: 16px;
        margin: 30px 0;
    }

    /* Footer */
    .gk-foot {
        padding: 0 14mm 20px;
        text-align: center;
        font-size: 11px;
        color: #777;
    }

    .gk-foot .small {
        margin-bottom: 8px;
        font-size: 10px;
    }

    .gk-foot .line {
        border-top: 2px solid #c4943a;
        padding-top: 10px;
        font-size: 12px;
        line-height: 1.7;
    }
</style>

<div class="gk-wrap">

    {{-- Header --}}
    <div class="gk-head">
        <div>
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo">
            @endif
            <div class="gk-sub">Healthcare Package Booking</div>
        </div>
        <div>
            <div class="gk-inv-title">INVOICE</div>
            <div class="gk-inv-no">No: {{ $order->quick_no }}</div>
            <div class="gk-inv-date">Date: {{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</div>
        </div>
    </div>

    <div class="gk-body">

        {{-- Billed To + Health Center --}}
        <div class="gk-cards">
            <div class="gk-card">
                <h6>Billed To</h6>
                <div class="name">{{ $order->patient_name ?? ($order->customer->name ?? '-') }}</div>
                @if ($order->gender || $order->age)
                    <p>
                        @if ($order->gender)
                            Gender: {{ ucfirst($order->gender) }}
                        @endif
                        @if ($order->gender && $order->age)
                            |
                        @endif
                        @if ($order->age)
                            Age: {{ $order->age }} yrs
                        @endif
                    </p>
                @endif
                @if ($order->blood_group)
                    <p>Blood Group: {{ $order->blood_group }}</p>
                @endif
                @if ($order->customer?->name)
                    <p>Booked by: {{ $order->customer->name }}</p>
                @endif
                <p>Phone: {{ $order->customer->phone ?? '-' }}</p>
                @if ($order->customer?->email)
                    <p>Email: {{ $order->customer->email }}</p>
                @endif
                @if ($order->preferred_date)
                    <p>Preferred Date: {{ \Carbon\Carbon::parse($order->preferred_date)->format('d M Y') }}</p>
                @endif
            </div>

            <div class="gk-card">
                <h6>Social Business Primary Healthcare Center</h6>
                <div class="name">{{ $order->healthCenter->name ?? '-' }}</div>
                @if ($order->healthCenter?->address)
                    <p>{{ $order->healthCenter->address }}</p>
                @endif
                @if ($order->healthCenter?->phone)
                    <p>Contact: {{ $order->healthCenter->phone }}</p>
                @endif
            </div>
        </div>

        {{-- Package table --}}
        <table class="gk-table">
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>Package</th>
                    <th class="c" style="width:70px">Tests</th>
                    <th class="r" style="width:120px">Total Cost</th>
                    <th class="r" style="width:120px">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($order->details as $d)
                    @php
                        $tests = optional($d->package)->details
                            ? $d->package->details->map(fn($pd) => $pd->test)->filter()
                            : collect();
                        $includes = $tests->pluck('name')->push('Health Center Doctor Consultation (MBBS)');
                        $original = $originalOf($d);
                    @endphp
                    <tr class="pkg-row">
                        <td class="idx">{{ $loop->iteration }}</td>
                        <td>
                            <div class="pkg">{{ $d->package->name ?? '-' }}</div>
                            @if ($tests->count())
                                <div class="inc">Includes: {{ $includes->implode(', ') }}</div>
                            @endif
                        </td>
                        <td class="c">{{ $tests->count() ?: '-' }}</td>
                        <td class="r">
                            @if ($d->price)
                                <span class="gk-strike">BDT {{ number_format($d->price) }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="r gk-amt">BDT {{ number_format($d->final_price) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No package found!</td>
                    </tr>
                @endforelse

                {{-- Health card registration fee (card charge) --}}
                @if ($cardCharge > 0)
                    <tr class="fee-row">
                        <td class="idx">{{ $order->details->count() + 1 }}</td>
                        <td>
                            <div class="pkg">Health Card Registration (one-time fee)</div>
                            <div class="inc">Charged only once for all packages booked within 6 months.</div>
                        </td>
                        <td class="c">-</td>
                        <td class="r">-</td>
                        <td class="r gk-amt">BDT {{ number_format($cardCharge) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        {{-- Next step + Summary --}}
        <div class="gk-bottom">
            <div class="gk-next">
                <h6>Next Step</h6>
                <p>This invoice confirms your booking request. Our team will contact you shortly.
                    Please carry this invoice to the selected Social business healthcare center.</p>
                @if ($order->note)
                    <p class="gk-note"><b>Note:</b> {{ $order->note }}</p>
                @endif
            </div>

            <div class="gk-sum-wrap">
                <table class="gk-sum">
                    <tr>
                        <td>Total Cost</td>
                        <td class="r">
                            @if ($saved > 0)
                                <span class="gk-strike">BDT {{ number_format($totalCost) }}</span>
                            @else
                                BDT {{ number_format($totalCost) }}
                            @endif
                        </td>
                    </tr>
                    @if ($saved > 0)
                        <tr class="save">
                            <td>You Save</td>
                            <td class="r">BDT {{ number_format($saved) }}</td>
                        </tr>
                    @endif
                </table>

                <div class="gk-total">
                    <span class="l">Total Amount</span>
                    <span class="v">BDT {{ number_format($order->total_amount) }}</span>
                </div>

                @if ($paidAmount > 0)
                    <table class="gk-pay">
                        <tr>
                            <td class="l">Paid</td>
                            <td style="text-align:right">BDT {{ number_format($paidAmount) }}</td>
                        </tr>
                        <tr>
                            <td class="l">Due</td>
                            <td style="text-align:right"><b>BDT {{ number_format($due) }}</b></td>
                        </tr>
                    </table>
                @endif
            </div>
        </div>

        <div class="gk-thanks">Thank you for choosing Grameen Kalyan.</div>
    </div>

    {{-- Footer --}}
    <div class="gk-foot">
        <div class="small">Computer-generated invoice, no signature required. Ref: {{ $order->quick_no }} |
            Total: BDT {{ number_format($order->total_amount) }}. Please verify with Grameen Kalyan if altered.</div>
        <div class="line">
            Hotline: {{ $hotline }}<br>
            Email: {{ $siteEmail }} | Website: {{ $website }}<br>
            {{ $siteAddress }}
        </div>
    </div>
</div>

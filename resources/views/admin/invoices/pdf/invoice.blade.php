<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ make8digits($data->id) }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#000; }
        .text-center { text-align:center; }
        .text-right  { text-align:right; }
        .text-left   { text-align:left; }
        .font-bold   { font-weight:bold; }

        /* Header */
        .company-name { font-size:22px; font-style:italic; font-weight:bold; text-align:center; margin-bottom:2px; }
        .company-addr { font-size:10px; text-align:center; margin-bottom:2px; }
        .doc-title    { font-size:12px; text-align:center; text-decoration:underline; font-style:italic; margin-bottom:2px; }
        .doc-sub      { font-size:10px; text-align:center; margin-bottom:6px; }

        /* Info table */
        .info-table   { width:100%; margin-bottom:8px; }
        .info-table td { padding:2px 4px; font-size:10px; vertical-align:top; }
        .customer-block { width:55%; }
        .invoice-meta   { width:45%; text-align:right; }
        .meta-box { border:1px solid #000; padding:2px 8px; display:inline-block; min-width:80px; text-align:right; }

        /* Items table */
        .items-table { width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10px; }
        .items-table th {
            border:1px solid #000; padding:4px 5px; text-align:center;
            background:#f5f5f5; font-weight:bold; font-size:10px;
        }
        .items-table td { border:1px solid #ccc; padding:3px 5px; }
        .items-table td.right { text-align:right; }
        .items-table td.center { text-align:center; }
        .free-row { background:#fffde7; }
        .free-badge { font-size:8px; font-weight:bold; color:#e65100; }

        /* Summary */
        .summary-table { width:100%; border-collapse:collapse; margin-bottom:8px; }
        .summary-table td { padding:3px 6px; font-size:11px; }
        .summary-row td { border-top:1px solid #ddd; }
        .total-row td { border-top:2px solid #000; font-weight:bold; font-size:12px; }

        /* Right-side financial summary */
        .finance-wrap { width:100%; }
        .finance-left  { width:55%; vertical-align:top; }
        .finance-right { width:45%; vertical-align:top; }

        .finance-box { border:1px solid #ccc; border-collapse:collapse; width:100%; font-size:11px; }
        .finance-box td { padding:3px 8px; }
        .finance-box .label { text-align:right; width:60%; }
        .finance-box .value { text-align:right; border-left:1px solid #ccc; min-width:80px; font-weight:bold; }
        .finance-divider { border-top:1px solid #ccc; }

        /* Category breakdown */
        .cat-table { border-collapse:collapse; width:100%; font-size:10px; margin-top:6px; }
        .cat-table td { padding:2px 8px; }
        .cat-table .cat-label { text-align:right; }
        .cat-table .cat-value { text-align:right; border-left:1px solid #ccc; min-width:80px; }
        .cat-total td { border-top:1px solid #000; font-weight:bold; }

        /* Footer notes */
        .footer-note { border:1px solid #ccc; padding:4px 8px; font-size:9px; margin-top:4px; }

        .show-on-print { display:block; position:fixed; bottom:0; left:50%; transform:translateX(-50%); }
    </style>
</head>
<body>

@php
    /* ── Category totals ────────────────────────────── */
    $categoryTotals = [];
    foreach ($data->items as $item) {
        if ($item->is_free) continue;
        $catName = $item->product?->category?->name ?? 'Others';
        $categoryTotals[$catName] = ($categoryTotals[$catName] ?? 0) + (float)$item->sub_total;
    }

    /* ── Customer & balance ─────────────────────────── */
    $customer       = $data->customerInfo;
    $balancePaid    = $data->payments->where('payment_type', 'balance')->sum('amount');
    $due            = max(0, $data->total - $data->total_paid);
    $preBalance     = $customer ? (float)($customer->opening_balance) + (float)$balancePaid + (float)$due : null;

    /* ── Customer display name ──────────────────────── */
    $billingName    = $data->billing_info['name'] ?? null;
    $customerName   = $billingName ?: ($customer?->full_name ?? __('custom.walk_in_customer'));
    $customerPhone  = $data->billing_info['phone'] ?? $customer?->phone ?? '';
    $customerAddr   = $data->billing_info['address_line_1'] ?? $customer?->address_line_1 ?? '';
@endphp

{{-- ── HEADER ─────────────────────────────────────────────────── --}}
<div class="company-name">{{ config('site_title') ?? config('app.name') }}</div>
@if(config('store_address'))
<div class="company-addr">{{ config('store_address') }}</div>
@endif
<div class="doc-title">Delivery Challan with Invoice</div>
@if(config('store_mobile') || config('store_website'))
<div class="doc-sub">
    @if(config('store_mobile')) Mob. : {{ config('store_mobile') }} @endif
    @if(config('store_website')) &nbsp;|&nbsp; {{ config('store_website') }} @endif
</div>
@endif

{{-- ── CUSTOMER + DATE BLOCK ───────────────────────────────────── --}}
<table class="info-table">
    <tr>
        <td class="customer-block">
            <div style="font-size:11px;">
                <strong>{{ $customerName }}</strong><br>
                @if($customerAddr) {{ $customerAddr }}<br> @endif
                @if($customerPhone) Mobile : {{ $customerPhone }} @endif
            </div>
        </td>
        <td class="invoice-meta">
            <table style="margin-left:auto; border-collapse:collapse;">
                <tr>
                    <td style="padding:2px 6px; text-align:right;">Date :</td>
                    <td><span class="meta-box">{{ \Carbon\Carbon::parse($data->date)->format('d-m-y') }}</span></td>
                </tr>
                <tr>
                    <td style="padding:2px 6px; text-align:right;">SI No :</td>
                    <td><span class="meta-box" style="font-weight:bold; font-size:13px;">{{ make8digits($data->id) }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

{{-- ── ITEMS TABLE ─────────────────────────────────────────────── --}}
<table class="items-table">
    <thead>
        <tr>
            <th style="width:8%;">CODE</th>
            <th style="width:28%; text-align:left;">Name of the Item</th>
            <th style="width:5%;">Ctr</th>
            <th style="width:5%;">Pc</th>
            <th style="width:6%;">Total</th>
            <th style="width:6%;">Free</th>
            <th style="width:10%;">Price</th>
            <th style="width:12%; text-align:right;">Total</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($data->items as $index => $item)
        @php
            $code    = $item->product?->parts_no ?: ($item->sku ?? '—');
            $carton  = $item->product?->carton;
            $qpc     = $carton ? (int)$carton->qty_per_carton : 0;
            $ctr     = ($qpc > 0) ? floor($item->quantity / $qpc) : '';
            $pc      = ($qpc > 0) ? $qpc : $item->quantity;
            $total   = $item->quantity;
        @endphp
        <tr @if($item->is_free) class="free-row" @endif>
            <td class="center">{{ $code }}</td>
            <td>
                {{ $item->product_name }}
                @if($item->is_free) <span class="free-badge">[FREE]</span> @endif
                @if($item->product?->is_variant && isset($item->productStock))
                    <small>({{ optional($item->productStock->variation)->name ?? '' }})</small>
                @endif
            </td>
            <td class="center">{{ $ctr }}</td>
            <td class="center">{{ $pc }}</td>
            <td class="center">{{ $total }}</td>
            <td class="center">@if($item->is_free){{ $item->quantity }}@endif</td>
            <td class="right">@if(!$item->is_free){{ make2decimal($item->price) }}@endif</td>
            <td class="right">@if(!$item->is_free){{ make2decimal($item->sub_total) }}@endif</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="7" style="border:1px solid #ccc; text-align:right; padding:4px 8px; font-weight:bold;">Total</td>
            <td style="border:1px solid #ccc; text-align:right; padding:4px 8px; font-weight:bold;">{{ make2decimal($data->total) }}</td>
        </tr>
    </tfoot>
</table>

{{-- ── FINANCIAL SUMMARY + CATEGORY BREAKDOWN ─────────────────── --}}
<table style="width:100%; margin-top:6px;">
    <tr>
        {{-- Left: notes / signature area --}}
        <td style="width:52%; vertical-align:top; padding-right:10px;">
            @if($data->notes)
            <div style="font-size:9px; color:#555; margin-top:4px;">
                {!! nl2br(e($data->notes)) !!}
            </div>
            @endif
        </td>

        {{-- Right: Payment / Pre. Balance / Net Balance --}}
        <td style="width:48%; vertical-align:top;">
            <table style="width:100%; border-collapse:collapse; font-size:11px;">
                <tr>
                    <td style="text-align:right; padding:3px 6px; width:55%;">Payment :</td>
                    <td style="border:1px solid #000; text-align:right; padding:3px 8px; min-width:80px; font-weight:bold;">
                        {{ make2decimal($data->total_paid) }}
                    </td>
                </tr>
                @if($preBalance !== null)
                <tr>
                    <td style="text-align:right; padding:3px 6px;">Pre. Balance :</td>
                    <td style="border:1px solid #000; text-align:right; padding:3px 8px; font-weight:bold;">
                        @if($preBalance > 0)
                            ({{ make2decimal($preBalance) }})
                        @elseif($preBalance < 0)
                            {{ make2decimal(abs($preBalance)) }}
                        @else
                            0.00
                        @endif
                    </td>
                </tr>
                @endif
                <tr>
                    <td style="text-align:right; padding:3px 6px; font-weight:bold;">Net Balance :</td>
                    <td style="border:1px solid #000; text-align:right; padding:3px 8px; font-weight:bold;">
                        {{ make2decimal(calculateDue($data->total, $data->total_paid)) }}
                    </td>
                </tr>
            </table>

            {{-- Category breakdown — same style as Payment/Pre.Balance/Net Balance --}}
            @if(count($categoryTotals) > 0)
            <table style="width:100%; border-collapse:collapse; font-size:11px; margin-top:10px;">
                @foreach($categoryTotals as $catName => $catTotal)
                <tr>
                    <td style="text-align:right; padding:3px 6px; width:55%;">{{ $catName }} :</td>
                    <td style="border:1px solid #000; text-align:right; padding:3px 8px; min-width:80px;">
                        {{ make2decimal($catTotal) }}
                    </td>
                </tr>
                @endforeach
                <tr>
                    <td style="text-align:right; padding:3px 6px; font-weight:bold;">Total :</td>
                    <td style="border:1px solid #000; text-align:right; padding:3px 8px; font-weight:bold;">
                        {{ make2decimal(array_sum($categoryTotals)) }}
                    </td>
                </tr>
            </table>
            @endif
        </td>
    </tr>
</table>

{{-- ── FOOTER NOTES ────────────────────────────────────────────── --}}
@if(config('terms_and_conditions'))
<div class="footer-note" style="margin-top:8px;">
    {!! config('terms_and_conditions') !!}
</div>
@endif

<div class="show-on-print">
    <p>{{ config('invoice_footer') }}</p>
</div>

</body>
</html>

@extends('layout.app')

@section('title', 'Purchase Details')

@section('content')
<style>
    .details td {
        vertical-align: middle !important
    } 
    .invoice-box {
            overflow-x: auto;
        }

        .invoice-box table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-box table td {
            white-space: nowrap;
        }

        .mobile-purchase-cards {
            display: none;
        }

        /* Adjust columns for mobile, keep same layout */
        @media (max-width: 767px) {
            .content {
                padding: 12px 10px 95px !important;
            }

            .card .card-body {
                padding: 12px !important;
            }

            .page-header {
                margin-bottom: 12px !important;
            }

            .page-header .page-title h4 {
                font-size: 18px !important;
                margin-bottom: 0 !important;
            }

            .page-btn a {
                padding: 8px 14px !important;
                font-size: 12px !important;
                border-radius: 8px !important;
                min-height: 36px;
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
            }

            .invoice-box {
                overflow-x: visible !important;
                margin: 8px auto !important;
            }

            .info-cards-row {
                display: grid !important;
                grid-template-columns: 1fr auto;
                width: 100% !important;
            }

            .info-cards-row > td.info-card-col {
                grid-column: 1 / -1;
                display: block !important;
                width: 100% !important;
                padding: 8px 10px !important;
                margin-bottom: 6px !important;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                white-space: normal !important;
                word-break: break-word !important;
            }

            .info-cards-row > td.info-card-invoice-labels,
            .info-cards-row > td.info-card-invoice-vals {
                display: block !important;
                padding: 8px 10px !important;
                margin-bottom: 6px !important;
                background: #f8fafc;
                border-top: 1px solid #e2e8f0;
                border-bottom: 1px solid #e2e8f0;
                white-space: normal !important;
            }

            .info-cards-row > td.info-card-invoice-labels {
                grid-column: 1;
                border-left: 1px solid #e2e8f0;
                border-radius: 10px 0 0 10px;
            }

            .info-cards-row > td.info-card-invoice-vals {
                grid-column: 2;
                border-right: 1px solid #e2e8f0;
                border-radius: 0 10px 10px 0;
                text-align: right !important;
            }

            .invoice-box table tr.heading,
            .invoice-box table tr.details {
                display: none !important;
            }

            .mobile-purchase-cards {
                display: block !important;
                margin: 10px 0 14px;
            }

            .mobile-purchase-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                padding: 10px 12px;
                margin-bottom: 10px;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            }

            .mobile-purchase-top {
                display: flex;
                align-items: flex-start;
                gap: 10px;
            }

            .mobile-purchase-img {
                width: 44px;
                height: 44px;
                border-radius: 8px;
                object-fit: cover;
                flex-shrink: 0;
                border: 1px solid #e2e8f0;
            }

            .mobile-purchase-label {
                display: block;
                font-size: 10.5px;
                font-weight: 600;
                color: #64748b;
                line-height: 1.2;
                margin-bottom: 2px;
            }

            .mobile-purchase-title {
                font-size: 13px;
                font-weight: 600;
                color: #1e293b;
                line-height: 1.3;
                word-break: break-word;
            }

            .mobile-purchase-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 6px 10px;
                margin-top: 8px;
                padding-top: 8px;
                border-top: 1px dashed #e2e8f0;
            }

            .mobile-purchase-field {
                min-width: 0;
            }

            .mobile-purchase-val {
                display: block;
                font-size: 12px;
                font-weight: 600;
                color: #1e293b;
                line-height: 1.3;
                word-break: break-word;
            }

            .mobile-purchase-bottom {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-top: 8px;
                padding-top: 6px;
                border-top: 1px dashed #e2e8f0;
                font-size: 12px;
            }

            .mobile-purchase-total {
                font-size: 14px;
                font-weight: 700;
                color: #1b2850;
            }

            .summary-spacer-col {
                display: none !important;
            }

            .card-sales-split {
                flex-direction: row;
            }
            .row {
                display: flex;
                flex-wrap: wrap;
            }

            .col-lg-6.table_view {
                flex: 0 0 50%;
                max-width: 50%;
            }

            .col-lg-6.total-order {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .invoice-box,
            .invoice-box table,
            .invoice-box td,
            .invoice-box h4,
            .invoice-box h5 {
                font-size: 12px;
                line-height: 1.35;
            }

            .total-order {
                margin-top: 0 !important;
                margin-bottom: 12px !important;
            }

            .total-order ul {
                margin: 0 !important;
                padding: 0 !important;
            }

            .total-order ul li {
                padding: 7px 10px !important;
                margin-bottom: 0 !important;
                min-height: auto !important;
                justify-content: space-between !important;
                align-items: center !important;
            }

            .total-order ul li h4,
            .total-order ul li h5 {
                font-size: 13px !important;
                padding: 0 !important;
                margin: 0 !important;
                line-height: 1.35 !important;
                background: transparent !important;
                width: auto !important;
            }

            .thank-you-box {
                margin-top: 24px !important;
                margin-bottom: 10px !important;
            }

            .thank-you-box h2 {
                font-size: 18px !important;
            }

            .thank-you-box p {
                font-size: 13px !important;
            }

            font {
                line-height: 19px !important;
            }

            :root[data-theme="dark"] .info-cards-row > td.info-card-col,
            :root[data-theme="dark"] .info-cards-row > td.info-card-invoice-labels,
            :root[data-theme="dark"] .info-cards-row > td.info-card-invoice-vals,
            :root[data-theme="dark"] .mobile-purchase-card {
                background: #1e293b !important;
                border-color: #334155 !important;
            }

            :root[data-theme="dark"] .mobile-purchase-title,
            :root[data-theme="dark"] .mobile-purchase-val,
            :root[data-theme="dark"] .mobile-purchase-total {
                color: #f8fafc !important;
            }

            :root[data-theme="dark"] .mobile-purchase-label {
                color: #94a3b8 !important;
            }
        }
</style>
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Purchase Details</h4>
            <!-- <h6>View Purchase details</h6> -->
        </div>

        <div class="page-btn">
            <a href="{{ route('purchase.lists') }}" class="btn btn-added">
                Back
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="download_pdf">
                <div class="invoice-box table-height"
                    style="max-width: 1600px;width:100%;margin:15px auto;padding: 0;font-size: 14px;line-height: 24px;color: #555;">
                    <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">
                        <tbody id="product-details">

                            <tr class="top">
                                <td colspan="6" style="padding: 5px;vertical-align: top;">
                                    <table style="width: 100%;line-height: inherit;text-align: left;"
                                        class="product-list">

                                        <!-- <hr> -->
                                        <td colspan="6" style="padding: 5px;vertical-align: top;">
                                            <table style="width: 100%;line-height: inherit;text-align: left;"
                                                class="product-list">
                                                <tbody>
                                                    <tr class="info-cards-row">
                                                        <td class="info-card-col"
                                                            style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font
                                                                    style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">
                                                                    Vendor Info</font>
                                                            </font><br>
                                                            <font>
                                                                <font class="customer-name">{{ $vendor->name ?? '--' }}
                                                                </font>
                                                            </font><br>
                                                            <font>
                                                                <font>{{ $vendor->email ?? '--' }}</font>
                                                            </font><br>
                                                            <font>
                                                                <font class="customer-phone">
                                                                    {{ $vendor->phone ?? '--' }}
                                                                </font>
                                                            </font><br>
                                                            <font>
                                                                <font class="customer-phone">
                                                                   <strong>GST No :</strong> {{ $vendor->gst_number ?? '--' }}
                                                                </font>
                                                            </font><br>
                                                            <font>
                                                                <font class="customer-phone">
                                                                   <strong>PAN No :</strong> {{ $vendor->pan_number ?? '--' }}
                                                                </font>
                                                            </font><br>

                                                        </td>

                                                        <td class="info-card-col"
                                                            style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font
                                                                    style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">
                                                                    Company Info</font>
                                                            </font><br>
                                                            <font>
                                                                <font>{{ $compenyinfo->name ?? '--' }}</font>
                                                            </font><br>
                                                            <font>
                                                                <font>{{ $compenyinfo->email ?? '--' }}</font>
                                                            </font><br>
                                                            <font>
                                                                <font>{{ $compenyinfo->phone ?? '--' }}</font>
                                                            </font><br>
                                                            <font>
                                                                <font>{{ $compenyinfo->address ?? '--' }}</font>
                                                            </font><br>
                                                            <font>
                                                                <font><strong>GST No :</strong> {{ $compenyinfo->gst_num ?? '--' }}</font>
                                                            </font><br>
                                                        </td>

                                                        <td class="info-card-invoice-labels"
                                                            style="padding:5px;vertical-align:top;text-align:left;padding-bottom:20px">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font
                                                                    style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">
                                                                    Invoice Info</font>
                                                            </font><br>
                                                            <font>
                                                                <font>Invoice Number</font>
                                                            </font><br>
                                                            <font>
                                                                <font>Payment Status</font>
                                                            </font><br>
                                                            <font>
                                                                <font>Order Status</font>
                                                            </font><br>
                                                        </td>

                                                        <td class="info-card-invoice-vals"
                                                            style="padding:5px;vertical-align:top;text-align:right;padding-bottom:20px">
                                                            <font style="vertical-align: inherit;margin-bottom:25px;">
                                                                <font
                                                                    style="vertical-align: inherit;font-size:14px;color:#7367F0;font-weight:600;line-height: 35px;">
                                                                    &nbsp;</font>
                                                            </font><br>
                                                            <font>
                                                                <font class="invoice-id">{{ $invoice->invoice_number }}
                                                                </font>
                                                            </font><br>
                                                            <font>
                                                                <font class="payment-status">
                                                                    {{ $invoice->paid ? 'Paid' : 'Unpaid' }}
                                                                </font>
                                                            </font><br>
                                                            <font>
                                                                <font class="order-status">
                                                                    {{ ucfirst($invoice->status) }}
                                                                </font>
                                                            </font><br>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </table>
                                </td>
                            </tr>

                            <tr class="heading" style="background: #F3F2F7;">
                                <td style="padding: 10px;">Product Name</td>
                                <td style="padding: 10px;">Price</td>
                                <td style="padding: 10px;">QTY</td>
                                <td style="padding: 10px;">Subtotal</td>
                            </tr>

                            @foreach($invoice->products as $product)
                            <tr class="details" style="border-bottom:1px solid #E9ECEF;">
                                <td style="padding: 10px; vertical-align: top;">
                                    <a href="{{ url('/product-view/' . $product['product_id']) }}"
                                        style="display: flex; align-items: center; text-decoration: none; color: inherit;">
                                        <img src="{{ $product['product_image'] }}" alt="img" class="me-2"
                                            style="width:40px; height:40px; object-fit: cover; border-radius: 4px;">
                                        {{ $product['product_name'] }}
                                    </a>
                                </td>

                                <td>
                                    @if ($currencyPosition === 'right')
                                    {{ number_format($product['price'], 2) }}{{ $currencySymbol }}
                                    @else
                                    {{ $currencySymbol }}{{ number_format($product['price'], 2) }}
                                    @endif
                                </td>
                                <td>{{ $product['quantity'] }}</td>
                                <td style="padding: 10px;">
                                    @if ($currencyPosition === 'right')
                                    {{ number_format($product['total'], 2) }}{{ $currencySymbol }}
                                    @else
                                    {{ $currencySymbol }}{{ number_format($product['total'], 2) }}
                                    @endif
                                </td>
                            </tr>

                            @endforeach
                        </tbody>
                    </table>

                    <!-- Mobile App-Style Purchase Item Cards -->
                    <div class="mobile-purchase-cards">
                        <div style="font-size: 13px; font-weight: 700; color: #7367F0; margin-bottom: 8px;">
                            Items ({{ count($invoice->products) }})
                        </div>
                        @foreach($invoice->products as $product)
                            <div class="mobile-purchase-card">
                                <div class="mobile-purchase-top">
                                    <img src="{{ $product['product_image'] }}" alt="img" class="mobile-purchase-img">
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <span class="mobile-purchase-label">Product Name</span>
                                        <a href="{{ url('/product-view/' . $product['product_id']) }}" class="text-decoration-none">
                                            <div class="mobile-purchase-title">{{ $product['product_name'] }}</div>
                                        </a>
                                    </div>
                                </div>
                                <div class="mobile-purchase-grid">
                                    <div class="mobile-purchase-field">
                                        <span class="mobile-purchase-label">Price</span>
                                        <span class="mobile-purchase-val">
                                            @if ($currencyPosition === 'right')
                                                {{ number_format($product['price'], 2) }}{{ $currencySymbol }}
                                            @else
                                                {{ $currencySymbol }}{{ number_format($product['price'], 2) }}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="mobile-purchase-field">
                                        <span class="mobile-purchase-label">Qty</span>
                                        <span class="mobile-purchase-val">{{ $product['quantity'] }}</span>
                                    </div>
                                </div>
                                <div class="mobile-purchase-bottom">
                                    <span class="mobile-purchase-label mb-0">Total</span>
                                    <div class="mobile-purchase-total">
                                        @if ($currencyPosition === 'right')
                                            {{ number_format($product['total'], 2) }}{{ $currencySymbol }}
                                        @else
                                            {{ $currencySymbol }}{{ number_format($product['total'], 2) }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 summary-spacer-col"></div>
                    <div class="col-lg-6">
                        <div class="total-order w-100 max-widthauto m-auto mb-4">
                            <ul>
                                <li>
                                    <h4>Subtotal</h4>
                                    <h5>
                                        @if($currencyPosition === 'right')
                                        {{ number_format($invoice->total_amount, 2) }}{{ $currencySymbol }}
                                        @else
                                        {{ $currencySymbol }}{{ number_format($invoice->total_amount, 2) }}
                                        @endif
                                    </h5>
                                </li>

                                {{-- Taxes --}}
                                @if(!empty($invoice->taxes) && is_array($invoice->taxes))
                                @foreach($invoice->taxes as $tax)
                                <li>
                                    <h4>{{ $tax['name'] ?? 'Tax' }}
                                        @if(isset($tax['rate']))
                                        ({{ $tax['rate'] }}%)
                                        @endif
                                    </h4>
                                    <h5>
                                        @if($currencyPosition === 'right')
                                        {{ number_format($tax['amount'] ?? 0, 2) }}{{ $currencySymbol }}
                                        @else
                                        {{ $currencySymbol }}{{ number_format($tax['amount'] ?? 0, 2) }}
                                        @endif
                                    </h5>
                                </li>
                                @endforeach
                                @endif

                                <li>
                                    <h4>Shipping</h4>
                                    <h5>
                                        @if($currencyPosition === 'right')
                                        {{ number_format($invoice->shipping, 2) }}{{ $currencySymbol }}
                                        @else
                                        {{ $currencySymbol }}{{ number_format($invoice->shipping, 2) }}
                                        @endif
                                    </h5>
                                </li>
                                <li class="total">
                                    <h4>Total</h4>
                                    <h5>
                                        @if($currencyPosition === 'right')
                                        {{ number_format($invoice->grand_total, 2) }}{{ $currencySymbol }}
                                        @else
                                        {{ $currencySymbol }}{{ number_format($invoice->grand_total, 2) }}
                                        @endif
                                    </h5>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="thank-you-box" style="text-align: center; margin-top: 100px;">
                    <h2 style="color: #7367F0; font-size: 24px; margin-bottom: 10px;">Thank You for Your Business!</h2>
                    <p style="font-size: 16px; color: #555;">We appreciate your business and hope to serve you again soon.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
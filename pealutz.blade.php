{{--
    InvoiceShelf invoice template, modeled on the Harvest layout and the Kimai
    templates, in pealutz.me colors.

    Quantity and rate columns are hidden. Set $showQuantity to true to show them.

    Total hours comes from the time entries linked to the invoice in the Tasks
    and Projects module, and is left out when there are none.
--}}
@php
    $showQuantity = false;
    $currency     = $invoice->customer->currency;
    $isCreditNote = $invoice->isCreditNote();
    $isPaid       = ! $isCreditNote && \App\Domains\Sales\Models\Invoice::STATUS_PAID === $invoice->paid_status;
    $subject      = $invoice->getFormattedCustomFieldValueBySlug('CUSTOM_INVOICE_SUBJECT');

    $creditedTotal = $invoice->relationLoaded('creditNotes') ? -(int) $invoice->creditNotes->sum('total') : 0;
    $amountPaid    = (int) $invoice->total - (int) $invoice->due_amount - $creditedTotal;

    $totalMinutes = 0;
    if (\Illuminate\Support\Facades\Schema::hasTable('tp_time_entries')) {
        $totalMinutes = (int) \Illuminate\Support\Facades\DB::table('tp_time_entries')
            ->where('invoice_id', $invoice->id)
            ->sum('duration_minutes');
    }
    $totalHours = number_format($totalMinutes / 60, 2);
@endphp
<!DOCTYPE html>
<html>

<head>
    <title>@lang($isCreditNote ? 'pdf_credit_note_label' : 'pdf_invoice_label') - {{ $invoice->invoice_number }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

@include("app.pdf.partials.fonts")

    <style type="text/css">
        body {
            margin: 0;
            padding: 36px 40px;
            font-size: 12px;
            line-height: 16px;
            color: #111111;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            vertical-align: top;
            padding: 0;
        }

        h3 {
            margin: 0 0 4px 0;
            font-size: 14px;
        }

        /* -- Masthead -- */

        .logo {
            height: 56px;
            margin-bottom: 8px;
        }

        .title {
            font-size: 34px;
            line-height: 40px;
            color: #CC0000;
            text-transform: uppercase;
        }

        .stamp {
            display: inline-block;
            margin-top: 14px;
            padding: 5px 12px;
            border: 3px solid #17702C;
            border-radius: 4px;
            color: #17702C;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            transform: rotate(-14deg);
        }

        /* -- Label and value pairs -- */

        .label {
            color: #666666;
            text-align: right;
            padding: 3px 12px 3px 0;
            white-space: nowrap;
        }

        .value {
            border-left: 1px solid #999999;
            padding: 3px 0 3px 10px;
        }

        .strong {
            font-weight: bold;
            font-size: 14px;
        }

        /* -- Line items -- */

        .items {
            margin-top: 36px;
        }

        .items th {
            color: #CC0000;
            font-size: 10px;
            text-align: left;
            padding: 0 6px 5px 6px;
            border-bottom: 1px solid #999999;
        }

        .items td {
            padding: 8px 6px;
            border-bottom: 1px solid #BBBBBB;
        }

        .items tr {
            page-break-inside: avoid;
        }

        .items tr.alternate td {
            background-color: #F2F2F2;
        }

        .items .divider {
            border-right: 1px solid #999999;
        }

        .items .number {
            text-align: right;
            white-space: nowrap;
            width: 70px;
        }

        .items .amount {
            font-weight: bold;
        }

        .item-description {
            color: #666666;
            font-size: 10px;
            line-height: 14px;
        }

        /* -- Totals -- */

        .summary {
            margin-top: 20px;
            page-break-inside: avoid;
        }

        .total-label {
            color: #666666;
            text-align: right;
            padding: 3px 28px 3px 0;
        }

        .total-value {
            font-weight: bold;
            text-align: right;
            padding: 3px 6px 3px 0;
            width: 100px;
        }

        .due-label {
            color: #CC0000;
            font-weight: bold;
            font-size: 15px;
            padding-top: 16px;
        }

        .due-value {
            color: #111111;
            font-size: 17px;
            padding-top: 16px;
        }

        .total-hours {
            font-size: 14px;
            vertical-align: bottom;
        }

        /* -- Notes -- */

        .notes {
            margin-top: 40px;
            border-top: 1px solid #999999;
            padding-top: 10px;
            page-break-inside: avoid;
        }

        .notes-label {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 6px;
        }
    </style>
</head>

<body>
    @include('app.pdf.partials.credit-note-banner')

    {{-- Masthead: logo and title, paid stamp, sender --}}
    <table>
        <tr>
            <td style="width: 36%;">
                @if ($logo)
                    <img class="logo" src="{{ \App\Platform\Pdf\Rendering\ImageUtils::toBase64Src($logo) }}" alt="Logo">
                @endif
                <div class="title">@lang($isCreditNote ? 'pdf_credit_note_label' : 'pdf_invoice_label')</div>
            </td>
            <td style="width: 22%; text-align: center;">
                @if ($isPaid)
                    <div class="stamp">Paid</div>
                @endif
            </td>
            <td style="width: 42%;">
                <table>
                    <tr>
                        <td class="label" style="width: 50px;">From</td>
                        <td class="value">{!! $company_address !!}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Customer and invoice details --}}
    <table style="margin-top: 36px;">
        <tr>
            <td style="width: 55%;">
                <table>
                    <tr>
                        <td class="label" style="width: 70px; text-align: left;">Invoice For</td>
                        <td class="value">
                            <div class="strong">{{ $invoice->customer->name }}</div>
                            @if ($invoice->customer->contact_name)
                                <div>{{ $invoice->customer->contact_name }}</div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 45%;">
                <table>
                    <tr>
                        <td class="label">@lang($isCreditNote ? 'pdf_credit_note_number' : 'pdf_invoice_number')</td>
                        <td class="value strong">{{ $invoice->invoice_number }}</td>
                    </tr>
                    <tr>
                        <td class="label">@lang($isCreditNote ? 'pdf_credit_note_date' : 'pdf_invoice_date')</td>
                        <td class="value">{{ $invoice->formattedInvoiceDate }}</td>
                    </tr>
                    @unless ($isCreditNote)
                        <tr>
                            <td class="label">@lang('pdf_invoice_due_date')</td>
                            <td class="value">{{ $invoice->formattedDueDate }}</td>
                        </tr>
                    @endunless
                </table>
            </td>
        </tr>
    </table>

    @if (filled($subject))
        <table style="margin-top: 28px;">
            <tr>
                <td class="label" style="width: 70px; text-align: left;">Subject</td>
                <td class="value">{{ $subject }}</td>
            </tr>
        </table>
    @endif

    {{-- Line items --}}
    <table class="items">
        <thead>
            <tr>
                <th class="divider">Description</th>
                @if ($showQuantity)
                    <th class="number divider">@lang('pdf_quantity_label')</th>
                    <th class="number divider">@lang('pdf_price_label')</th>
                @endif
                <th class="number">@lang('pdf_amount_label')</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr class="{{ $loop->even ? 'alternate' : '' }}">
                    <td class="divider">
                        {!! nl2br(e($item->name)) !!}
                        @if ($item->description)
                            <div class="item-description">{!! nl2br(e($item->description)) !!}</div>
                        @endif
                    </td>
                    @if ($showQuantity)
                        <td class="number divider">{{ $item->quantity }}</td>
                        <td class="number divider">{!! format_money_pdf($item->price, $currency) !!}</td>
                    @endif
                    <td class="number amount">{!! format_money_pdf($item->total, $currency) !!}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals --}}
    <table class="summary">
        <tr>
            <td class="total-hours" style="width: 45%;">
                @if ($totalMinutes > 0)
                    Total hours: <strong>{{ $totalHours }}</strong>
                @endif
            </td>
            <td>
                <table>
                    <tr>
                        <td class="total-label">@lang('pdf_subtotal')</td>
                        <td class="total-value">{!! format_money_pdf($invoice->sub_total, $currency) !!}</td>
                    </tr>
                    @if ($invoice->discount_val > 0)
                        <tr>
                            <td class="total-label">@lang('pdf_discount_label')</td>
                            <td class="total-value">-{!! format_money_pdf($invoice->discount_val, $currency) !!}</td>
                        </tr>
                    @endif
                    @foreach ($invoice->taxes as $tax)
                        <tr>
                            <td class="total-label">{{ $tax->name }}</td>
                            <td class="total-value">{!! format_money_pdf($tax->amount, $currency) !!}</td>
                        </tr>
                    @endforeach
                    @if ($creditedTotal > 0)
                        <tr>
                            <td class="total-label">@lang('pdf_amount_credited')</td>
                            <td class="total-value">-{!! format_money_pdf($creditedTotal, $currency) !!}</td>
                        </tr>
                    @endif
                    @if (! $isCreditNote && $amountPaid > 0)
                        <tr>
                            <td class="total-label">Payments</td>
                            <td class="total-value">-{!! format_money_pdf($amountPaid, $currency) !!}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="total-label due-label">{{ $isCreditNote ? 'Total' : 'Amount Due' }}</td>
                        <td class="total-value due-value">{!! format_money_pdf($isCreditNote ? $invoice->total : $invoice->due_amount, $currency) !!}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="notes">
        @if ($notes)
            <div class="notes-label">@lang('pdf_notes')</div>
            {!! $notes !!}
        @endif

        @include('app.pdf.partials.payment-link')
    </div>
</body>

</html>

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

    @include('pdf_templates::partials.pealutz-styles')
</head>

<body>
    @include('pdf_templates::partials.pealutz-footer', [
        'companyId' => $invoice->company_id,
        'noteType'  => 'Invoice',
    ])
    @include('app.pdf.partials.credit-note-banner')

    {{-- Masthead: logo and title, paid stamp, sender --}}
    @include('pdf_templates::partials.pealutz-masthead', [
        'mastheadTitle' => __($isCreditNote ? 'pdf_credit_note_label' : 'pdf_invoice_label'),
        'showPaidStamp' => $isPaid,
    ])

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
                        {!! nl2br(e(preg_replace('/^#\d+\s+/', '', $item->name))) !!}
                        @if ($item->description)
                            @include('pdf_templates::partials.pealutz-line-description', ['description' => $item->description])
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
</body>

</html>

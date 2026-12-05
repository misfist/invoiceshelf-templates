{{--
    InvoiceShelf payment receipt, matching the pealutz invoice template.

    Each invoice the payment is applied to is shown with its line items, this
    payment and the remaining balance.
--}}
@php
    $currency = $payment->customer->currency;
    $isPaid   = $payment->allocations->isNotEmpty();

    foreach ($payment->allocations as $allocation) {
        if (\App\Domains\Sales\Models\Invoice::STATUS_PAID !== $allocation->invoice?->paid_status) {
            $isPaid = false;
        }
    }

    $unappliedAmount = (int) $payment->amount - (int) $payment->allocations->sum('amount');
@endphp
<!DOCTYPE html>
<html>

<head>
    <title>@lang('pdf_payment_label') - {{ $payment->payment_number }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    @include('pdf_templates::partials.pealutz-styles')

    <style type="text/css">
        .items {
            margin-top: 28px;
        }
    </style>
</head>

<body>
    @include('pdf_templates::partials.pealutz-footer', [
        'companyId' => $payment->company_id,
        'noteType'  => 'Payment',
    ])

    {{-- Masthead: logo and title, paid stamp, sender --}}
    @include('pdf_templates::partials.pealutz-masthead', [
        'mastheadTitle' => 'Receipt',
        'showPaidStamp' => $isPaid,
    ])

    {{-- Customer and payment details --}}
    <table style="margin-top: 36px;">
        <tr>
            <td style="width: 55%;">
                <table>
                    <tr>
                        <td class="label" style="width: 70px; text-align: left;">Receipt For</td>
                        <td class="value">
                            <div class="strong">{{ $payment->customer->name }}</div>
                            @if ($payment->customer->contact_name)
                                <div>{{ $payment->customer->contact_name }}</div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 45%;">
                <table>
                    <tr>
                        <td class="label">@lang('pdf_payment_number')</td>
                        <td class="value strong">{{ $payment->payment_number }}</td>
                    </tr>
                    <tr>
                        <td class="label">@lang('pdf_payment_date')</td>
                        <td class="value">{{ $payment->formattedPaymentDate }}</td>
                    </tr>
                    <tr>
                        <td class="label">@lang('pdf_payment_mode')</td>
                        <td class="value">{{ $payment->paymentMethod?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">@lang('pdf_payment_amount_received_label')</td>
                        <td class="value strong">{!! format_money_pdf($payment->amount, $currency) !!}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Each invoice this payment is applied to --}}
    @foreach ($payment->allocations as $allocation)
        @continue(null === $allocation->invoice)

        @php
            $invoice = $allocation->invoice;
            $invoice->loadMissing(['items', 'taxes', 'creditNotes']);

            $subject       = $invoice->getFormattedCustomFieldValueBySlug('CUSTOM_INVOICE_SUBJECT');
            $creditedTotal = -(int) $invoice->creditNotes->sum('total');
            $otherPayments = (int) $invoice->total - (int) $invoice->due_amount - $creditedTotal - (int) $allocation->amount;
        @endphp

        <table style="margin-top: 36px;">
            <tr>
                <td class="label" style="width: 70px; text-align: left;">Invoice</td>
                <td class="value">
                    <div class="strong">{{ $invoice->invoice_number }}</div>
                    <div>{{ $invoice->formattedInvoiceDate }}</div>
                    @if (filled($subject))
                        <div>{{ $subject }}</div>
                    @endif
                </td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th class="divider">Description</th>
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
                        <td class="number amount">{!! format_money_pdf($item->total, $currency) !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="summary">
            <tr>
                <td style="width: 45%;"></td>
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
                        <tr>
                            <td class="total-label">Invoice Total</td>
                            <td class="total-value">{!! format_money_pdf($invoice->total, $currency) !!}</td>
                        </tr>
                        @if ($creditedTotal > 0)
                            <tr>
                                <td class="total-label">@lang('pdf_amount_credited')</td>
                                <td class="total-value">-{!! format_money_pdf($creditedTotal, $currency) !!}</td>
                            </tr>
                        @endif
                        @if ($otherPayments > 0)
                            <tr>
                                <td class="total-label">Other Payments</td>
                                <td class="total-value">-{!! format_money_pdf($otherPayments, $currency) !!}</td>
                            </tr>
                        @endif
                        <tr>
                            <td class="total-label">This Payment</td>
                            <td class="total-value">-{!! format_money_pdf($allocation->amount, $currency) !!}</td>
                        </tr>
                        <tr>
                            <td class="total-label due-label">Balance Due</td>
                            <td class="total-value due-value">{!! format_money_pdf($invoice->due_amount, $currency) !!}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    @endforeach

    @if ($unappliedAmount > 0)
        <table class="summary">
            <tr>
                <td class="total-label">Unapplied Credit</td>
                <td class="total-value">{!! format_money_pdf($unappliedAmount, $currency) !!}</td>
            </tr>
        </table>
    @endif
</body>

</html>

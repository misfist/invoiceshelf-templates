{{--
    Logo and title, paid stamp and sender, shared by the pealutz templates.

    Expects $mastheadTitle (string) and $showPaidStamp (bool). $logo and
    $company_address come from InvoiceShelf.
--}}
<table>
    <tr>
        <td style="width: 36%;">
            @if ($logo)
                <img class="logo" src="{{ \App\Platform\Pdf\Rendering\ImageUtils::toBase64Src($logo) }}" alt="Logo">
            @endif
            <div class="title">{{ $mastheadTitle }}</div>
        </td>
        <td style="width: 22%; text-align: center;">
            @if ($showPaidStamp)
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

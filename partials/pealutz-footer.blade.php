{{--
    The document's note, pinned to the bottom of every page. Shared by the
    pealutz templates.

    $notes comes from InvoiceShelf. The room it has is set by the @page and
    .footer rules in the styles partial.
--}}
@if ($notes)
    <div class="footer">
        {!! $notes !!}
    </div>
@endif

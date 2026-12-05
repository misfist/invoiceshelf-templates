{{--
    The note pinned to the bottom of every page. Shared by the pealutz templates.

    Prints the document's own note. When it has none, prints the record note
    marked "Select by default" for that document type.

    Expects $companyId (int) and $noteType (string, such as 'Invoice'). $notes
    comes from InvoiceShelf. The room the note has is set by the @page and
    .footer rules in the styles partial.
--}}
@php
    $footerNote = $notes;

    if (! $footerNote) {
        $footerNote = \App\Domains\Metadata\Models\Note::query()
            ->where('company_id', $companyId)
            ->where('type', $noteType)
            ->where('is_default', true)
            ->value('notes');
    }
@endphp

@if ($footerNote)
    <div class="footer">
        {!! $footerNote !!}
    </div>
@endif

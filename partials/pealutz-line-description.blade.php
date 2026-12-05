{{--
    A line item's description, with time entries laid out in columns.

    The Tasks and Projects module writes "## Project" headings and one line per
    time entry, such as "2026-11-03  2.00 h  What was done". Anything that does
    not match is printed as ordinary text.

    Expects $description (string).
--}}
@php
    $entryPattern   = '/^(\d{4}-\d{2}-\d{2})(?:\s+\d{2}:\d{2}-\d{2}:\d{2})?\s+(\d+\.\d{2}) h(?:\s+(.*))?$/';
    $summaryPattern = '/^and \d+ more entr(y|ies)$/';
    $rows           = [];

    foreach (preg_split('/\R/', trim($description)) as $line) {
        $line = trim($line);

        if ('' === $line) {
            continue;
        }

        $lastRow = array_key_last($rows);

        if (str_starts_with($line, '## ')) {
            $rows[] = ['type' => 'heading', 'text' => substr($line, 3)];
        } elseif (1 === preg_match($entryPattern, $line, $matches)) {
            $rows[] = [
                'type'  => 'entry',
                'date'  => date('M j', strtotime($matches[1])),
                'hours' => $matches[2],
                'text'  => $matches[3] ?? '',
            ];
        } elseif (null !== $lastRow && 'entry' === $rows[$lastRow]['type'] && 0 === preg_match($summaryPattern, $line)) {
            // A second line of the entry above.
            $rows[$lastRow]['text'] .= "\n" . $line;
        } else {
            $rows[] = ['type' => 'text', 'text' => $line];
        }
    }
@endphp
<table class="entries">
    @foreach ($rows as $row)
        @if ('entry' === $row['type'])
            <tr>
                <td class="entry-date">{{ $row['date'] }}</td>
                <td class="entry-hours">{{ $row['hours'] }}</td>
                <td>{!! nl2br(e($row['text'])) !!}</td>
            </tr>
        @else
            <tr>
                <td colspan="3" class="entry-{{ $row['type'] }}">{{ $row['text'] }}</td>
            </tr>
        @endif
    @endforeach
</table>

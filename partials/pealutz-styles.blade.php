{{-- Fonts and styles shared by the pealutz templates. --}}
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

        /* -- Time entries inside a line item -- */

        .items table.entries {
            margin-top: 4px;
        }

        .items table.entries tr td {
            padding: 1px 0;
            border: 0;
            background-color: transparent;
            color: #666666;
            font-size: 10px;
            line-height: 14px;
        }

        .items table.entries tr td.entry-date {
            width: 48px;
            white-space: nowrap;
        }

        .items table.entries tr td.entry-hours {
            width: 30px;
            padding-right: 12px;
            text-align: right;
            white-space: nowrap;
        }

        .items table.entries tr td.entry-heading {
            color: #111111;
            font-weight: bold;
            padding-bottom: 4px;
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

        /* -- Footer -- */

        @page {
            margin-bottom: 150px;
        }

        .footer {
            position: fixed;
            bottom: -130px;
            left: 40px;
            right: 40px;
            border-top: 1px solid #999999;
            padding-top: 10px;
        }
    </style>

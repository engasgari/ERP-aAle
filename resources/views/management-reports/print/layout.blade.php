<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $reportTitle }} - {{ config('app.name', 'ERP') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #e5e7eb;
            color: #111827;
            font-family: Vazirmatn, Tahoma, Arial, sans-serif;
            font-size: 12px;
            line-height: 1.7;
        }

        .print-toolbar {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 16px;
        }

        .print-toolbar a,
        .print-toolbar button {
            border: 0;
            border-radius: 6px;
            padding: 8px 14px;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
        }

        .print-toolbar button {
            background: #2563eb;
        }

        .print-toolbar a {
            background: #4b5563;
        }

        .print-page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 24px;
            background: #fff;
            padding: 14mm;
            box-shadow: 0 18px 44px rgba(15, 23, 42, 0.16);
        }

        .print-header {
            display: grid;
            grid-template-columns: 72px 1fr auto;
            align-items: center;
            gap: 16px;
            border-bottom: 2px solid #111827;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .print-logo {
            width: 64px;
            height: 64px;
            object-fit: contain;
        }

        .company-name {
            margin: 0;
            font-size: 20px;
            font-weight: 900;
        }

        .report-title {
            margin: 2px 0 0;
            color: #374151;
            font-size: 15px;
            font-weight: 800;
        }

        .report-meta {
            display: grid;
            gap: 3px;
            min-width: 140px;
            color: #374151;
            text-align: left;
            direction: rtl;
            font-size: 11px;
        }

        .report-meta strong {
            color: #111827;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 14px;
        }

        .summary-grid.cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .summary-card,
        .print-note {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 8px;
            background: #fff;
        }

        .summary-label {
            color: #6b7280;
            font-size: 10px;
            font-weight: 700;
        }

        .summary-value {
            margin-top: 2px;
            font-size: 12px;
            font-weight: 900;
        }

        .print-note {
            margin-bottom: 12px;
            color: #92400e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }

        thead {
            display: table-header-group;
            background: #f3f4f6;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        th,
        td {
            border: 1px solid #9ca3af;
            padding: 5px 6px;
            vertical-align: top;
            text-align: right;
        }

        th {
            color: #111827;
            font-size: 10px;
            font-weight: 900;
        }

        td {
            font-size: 10px;
        }

        tfoot td {
            font-weight: 900;
            background: #f9fafb;
        }

        .text-left {
            text-align: left;
        }

        .font-bold {
            font-weight: 900;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            body {
                background: #fff;
            }

            .print-toolbar {
                display: none !important;
            }

            .print-page {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <button type="button" onclick="window.print()">پرینت</button>
        <a href="{{ $backRoute }}">بازگشت به گزارش</a>
    </div>

    <main class="print-page">
        @include('management-reports.print.partials.header')
        @yield('content')
    </main>
</body>
</html>

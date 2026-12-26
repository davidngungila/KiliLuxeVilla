@php
    $brand = config('site.brand');
    $contact = config('site.contact');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', $brand['name'])</title>
    <style>
        @page { margin: 0 0 18mm 0; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'DejaVu Sans', sans-serif; color: #16251d; font-size: 13px; line-height: 1.55; }
        .sheet { padding-bottom: 10mm; }

        /* ===== Letterhead ===== */
        table.lh { width: 100%; border-collapse: collapse; }
        table.lh td { vertical-align: top; padding: 8mm 10mm; border-bottom: 4px solid #c9a24b; }
        table.lh td.l { width: 56%; background: #0b2a1d; }
        table.lh td.r { width: 44%; background: #14452f; text-align: right; }
        .mark { font-family: 'DejaVu Serif', serif; font-size: 28px; font-weight: bold; color: #ebd599; letter-spacing: 1px; line-height: 1; }
        .doc-title { font-family: 'DejaVu Serif', serif; font-size: 26px; color: #ffffff; margin: 0; line-height: 1.15; }
        .doc-meta { font-size: 11.5px; color: #dbe6df; margin-top: 6px; }

        /* ===== Body ===== */
        .bd { padding: 7mm 10mm 0; }
        h2 { font-family: 'DejaVu Serif', serif; font-size: 18px; color: #14452f; border-left: 4px solid #c9a24b; padding-left: 9px; margin: 18px 0 8px; }
        p { margin: 6px 0; }
        .muted { color: #5c6b62; }
        .note { font-size: 11.5px; color: #5c6b62; }

        /* ===== Key / value ===== */
        table.kv { width: 100%; border-collapse: collapse; }
        table.kv td { width: 46%; padding: 5px 0; border-bottom: 1px solid #d8e2da; vertical-align: bottom; font-size: 13px; }
        table.kv .k { color: #5c6b62; font-size: 11px; text-transform: uppercase; letter-spacing: 0.6px; }
        table.kv .v { font-weight: bold; color: #16251d; }
        td.gap, td.kv-gap { border: none; width: 8%; }

        /* ===== Data tables ===== */
        table.items { width: 100%; border-collapse: collapse; margin: 6px 0; font-size: 13px; }
        table.items th { background: #14452f; color: #fff; text-align: left; padding: 8px 9px; font-weight: normal; }
        table.items td { border: 1px solid #d8e2da; padding: 8px 9px; vertical-align: top; }
        table.items tr.alt td { background: #f4f7f3; }
        table.items tfoot td { font-weight: bold; background: #fbf9f4; }
        td.num, th.num { text-align: right; }
        td.total { background: #f7efd9; font-weight: bold; }

        /* ===== Totals ===== */
        table.totals { width: 46%; margin-left: 54%; border-collapse: collapse; margin-top: 10px; }
        table.totals td { padding: 5px 0; font-size: 13px; }
        table.totals .lbl { color: #5c6b62; }
        table.totals .val { text-align: right; font-weight: bold; }
        table.totals tr.grand td { font-size: 15px; color: #14452f; border-top: 2px solid #14452f; padding-top: 7px; }

        .status { display: inline-block; padding: 3px 11px; background: #f7efd9; border: 1px solid #c9a24b; color: #14452f; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .box { border: 1px solid #d8e2da; padding: 14px; margin-top: 14px; }

        /* ===== Signatures ===== */
        table.sg { width: 100%; border-collapse: collapse; margin-top: 30px; }
        table.sg td { width: 46%; border-top: 1px solid #16251d; padding-top: 5px; font-size: 11px; color: #5c6b62; }
        td.sg-gap { border: none; width: 8%; }

        /* ===== Letterhead info (left) ===== */
        .lh-info { margin-top: 8px; }
        .lh-info div { font-size: 13px; color: #cfd9d2; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="sheet">
        <table class="lh">
            <tr>
                <td class="l">
                    <div class="mark">{{ strtoupper($brand['name']) }}</div>
                    <div class="lh-info">
                        <div>{{ $contact['address'] }}, {{ $contact['city'] }}</div>
                        <div>{{ $contact['phone'] }} · {{ $contact['email'] }}</div>
                        <div>kililuxevilla.com</div>
                    </div>
                </td>
                <td class="r">
                    <div class="doc-title">@yield('doc-title', 'Document')</div>
                    @hasSection('doc-number')<div class="doc-meta">No: @yield('doc-number')</div>@endif
                    @hasSection('doc-date')<div class="doc-meta">Date: @yield('doc-date')</div>@endif
                </td>
            </tr>
        </table>

        <div class="bd">
            @yield('content')
        </div>
    </div>

    {{-- Repeating footer with page numbers — only when the document spans more than one page --}}
    <script type="text/php">
        if (isset($pdf) && $PAGE_COUNT > 1) {
            $ftFont = $fontMetrics->getFont('DejaVu Sans', 'normal');
            $ftColor = [0.36, 0.42, 0.38];
            $ftY = $pdf->get_height() - 34;
            $ftWidth = $pdf->get_width();
            $pdf->line(36, $ftY - 12, $ftWidth - 36, $ftY - 12, [0.79, 0.63, 0.29], 1);
            $pdf->text(36, $ftY, 'Kili Luxe Villa · kililuxevilla.com', $ftFont, 8, $ftColor);
            $ftLabel = 'Page ' . $PAGE_NUM . ' of ' . $PAGE_COUNT;
            $ftLabelWidth = $fontMetrics->getTextWidth($ftLabel, $ftFont, 8);
            $pdf->text($ftWidth - 36 - $ftLabelWidth, $ftY, $ftLabel, $ftFont, 8, $ftColor);
        }
    </script>
</body>
</html>

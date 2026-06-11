<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>Ewidencja Sprzedaży - {{ $periodName }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
            margin: 15px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .font-bold {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #777;
            padding: 4px 5px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        th {
            background-color: #f3f4f6;
            font-size: 9px;
            text-align: center;
        }

        col.col-lp {
            width: 8%;
        }

        col.col-date {
            width: 20%;
        }

        col.col-doc {
            width: 34%;
        }

        col.col-amount {
            width: 19%;
        }

        col.col-running {
            width: 19%;
        }

        .signature-box {
            margin-top: 50px;
            width: 100%;
        }

        .signature-line {
            border-top: 1px solid #777;
            width: 200px;
            text-align: center;
            padding-top: 5px;
            font-size: 10px;
            display: inline-block;
            margin: 0 40px;
        }
    </style>
</head>

<body>

    <div class="text-center mb-4">
        <h2>Uproszczona Ewidencja Sprzedaży</h2>
        <p>za okres: <span class="font-bold">{{ $periodName }}</span></p>
    </div>

    <div class="mb-4">
        <p><span class="font-bold">Podatnik:</span> {{ $user->name }}</p>
        <p><span class="font-bold">Adres:</span>
            {{ $user->address ?? '......................................................' }}</p>
    </div>

    <table>
        <colgroup>
            <col class="col-lp">
            <col class="col-date">
            <col class="col-doc">
            <col class="col-amount">
            <col class="col-running">
        </colgroup>
        <thead>
            <tr>
                <th>Lp.</th>
                <th>Data<br>sprzedaży</th>
                <th>Nr dokumentu</th>
                <th class="text-right">Kwota<br>(PLN)</th>
                <th class="text-right">Narastająco</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($incomes as $index => $income)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($income->sale_date)->format('d.m.Y') }}</td>
                    <td>{{ $income->document_number ?? 'Brak numeru' }}</td>
                    <td class="text-right">{{ number_format($income->total_amount, 2, ',', ' ') }}</td>
                    <td class="text-right">{{ number_format($income->running_total, 2, ',', ' ') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Brak sprzedaży w wybranym okresie.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right font-bold">Suma w okresie:</td>
                <td class="text-right font-bold">{{ number_format($totalInPeriod, 2, ',', ' ') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="text-center signature-box">
        <div class="signature-line">(miejscowość, data)</div>
        <div class="signature-line">(podpis podatnika)</div>
    </div>

</body>

</html>

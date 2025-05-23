<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Report - {{ $year }}{{ $month ? ' / Month: ' . $month : '' }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin: auto;
        }
        th, td {
            border: 1px solid #777;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background: #555;
            color: white;
        }
        tbody tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Invoice Report - {{ $year }}{{ $month ? ' / Month: ' . $month : '' }}</h2>
    <table>
        <thead>
            <tr>
                <th>{{ $month ? 'Day' : 'Month' }}</th>
                <th>Total Invoices</th>
                <th>Paid</th>
                <th>Unpaid</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item['label'] }}</td>
                <td>{{ $item['invoiceCount'] }}</td>
                <td>{{ $item['paidCount'] }}</td>
                <td>{{ $item['dueCount'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

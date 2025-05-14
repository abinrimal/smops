<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_no }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            width: 100%;
            height: auto;
            margin-bottom: 20px;
        }
        .header::after {
            content: "";
            display: table;
            clear: both;
        }
        .left {
            float: left;
            width: 70%;
        }
        .right {
            float: right;
            width: 50%;
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        table, th, td {
            border: 1px solid #444;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .amount-right {
            text-align: right;
        }
        .no-border {
            border: none !important;
        }
    </style>
</head>
<body>

    <h1 style="text-align: center;">#INVOICE</h1>

    <div class="header" style=" margin-bottom: 20px;">
        <div class="left">
            <p><strong style="margin-bottom: 10px;">From </strong>{{ $invoice->user->profile->company_name ?? 'N/A' }}</p>
            <p><strong>ABN </strong> {{ $invoice->user->profile->abn ?? 'N/A' }}<br/>
            <p><strong>Mobile </strong> {{ $invoice->user->profile->phone ?? 'N/A' }}<br/>
            <p><strong>Email </strong> {{ $invoice->user->profile->email ?? 'N/A' }}</p>

            <p style="margin-top: 30px;"><strong>Bill To </strong>{{ $invoice->client->company }}</p>
            <p><strong>ABN </strong> {{ $invoice->client->abn }}</p>
            <p><strong>Address </strong> {{ $invoice->client->address }}</p>
            <p><strong>Mobile </strong> {{ $invoice->client->phone }}</p>
            <p><strong>Email </strong> {{ $invoice->client->email }}</p>
        </div>
        <div>
            <p><strong>#{{ $invoice->invoice_no }}</strong></p>
            <p><strong>Invoice Date:</strong> {{ $invoice->invoice_date }}</p>
            <p><strong>Due Date:</strong> {{ $invoice->due_date }}</p>
        </div>
    </div>

    <!-- Computer and Time Period Fields -->
<p><strong>Period:</strong> 
    @if($invoice->period_from && $invoice->period_to)
        {{ \Carbon\Carbon::parse($invoice->period_from)->format('Y-m-d') }} to {{ \Carbon\Carbon::parse($invoice->period_to)->format('Y-m-d') }}
    @else
        -
    @endif
</p>

    <!-- Table for Invoice Items -->
    <table>
        <thead>
            <tr>
                <th>Description/Location</th>
                <th>Name</th>
                <th>Date</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Total Hours</th>
                <th>Rate</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                <td>{{ $item->description }}</td>
                <td>{{ $item->name }}</td>
                <td>
                    @if($item->date)
                        {{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($item->start_time)
                        {{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($item->end_time)
                        {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($item->total_hours)
                        {{ $item->total_hours }}
                    @else
                        -
                    @endif
                </td>
                <td class="amount-right">
                    @if($item->rate)
                        {{ $item->rate }}
                    @else
                        -
                    @endif
                </td>
                <td class="amount-right">
                    @if($item->amount)
                        $ {{ number_format($item->amount, 2) }}
                    @else
                        $ 0.00
                    @endif
                </td>
            </tr>

            @endforeach
            <tr>
                <td class="no-border" colspan="7" style="text-align: right;"><strong>Sub Total:</strong></td>
                <td class="amount-right">$ {{ number_format($invoice->sub_total, 2) }}</td>
            </tr>
            <tr>
                <td class="no-border" colspan="7" style="text-align: right;"><strong>GST ({{ $invoice->tax_rate }}%) :</strong></td>
                <td class="amount-right">$ {{ number_format($invoice->tax_amount, 2) }}</td>
            </tr>
            <tr>
                <td class="no-border" colspan="7" style="text-align: right;"><strong>Total:</strong></td>
                <td class="amount-right"><strong>$ {{ number_format($invoice->total, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p style="text-decoration: underline;"><strong>Banking Details</strong></p>
    <p style="margin-top: 30px;"><strong>Account Name:</strong> {{ $invoice->user->profile->account_name ?? 'N/A' }}</p>
    <p style="margin-top: 10px;"><strong>BSB:</strong> {{ $invoice->user->profile->bsb ?? 'N/A' }}</p>
    <p style="margin-top: 10px;"><strong>Account Number:</strong> {{ $invoice->user->profile->account_number ?? 'N/A' }}</p>

    <p style="margin-top: 30px;"><strong>Invoice Note:</strong> {{ $invoice->note }}</p>

</body>
</html>

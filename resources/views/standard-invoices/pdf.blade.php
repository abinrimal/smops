<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Invoice {{ $invoice->invoice_no }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; }
        h1 { text-align: center; margin-bottom: 24px; }
        .columns { width: 100%; margin-bottom: 24px; }
        .columns::after { content: ''; display: table; clear: both; }
        .column { float: left; width: 48%; }
        .column.right { float: right; text-align: right; }
        .company-logo { max-width: 180px; max-height: 90px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #444; padding: 8px; }
        th { background: #f1f1f1; text-align: left; }
        .right-align { text-align: right; }
        .totals { width: 45%; margin-left: auto; margin-top: 16px; }
        .totals td { border: 0; padding: 5px 8px; }
        .total-row td { border-top: 1px solid #444; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
   
    
    <div class="columns">
         @if ($profileLogo)
        <img src="{{ public_path('storage/' . ltrim(preg_replace('#^public/#', '', $profileLogo), '/')) }}" alt="Business logo" class="company-logo">
    @endif
        <div class="column right">
            <p>{{ $invoice->user->profile->company_name ?? $invoice->user->name }}</p>
            <p>ABN: {{ $invoice->user->profile->abn ?? 'N/A' }}</p>
            <p>Phone: {{ $invoice->user->profile->phone ?? $invoice->user->phone ?? 'N/A' }}</p>
            <p>Email: {{ $invoice->user->profile->email ?? $invoice->user->email }}</p>
        </div>
    </div>
    <div class="columns">    
        <div class="column">
            <p><strong>Bill To</strong></p>
            <p>{{ $invoice->client->company }}</p>
            <p>Contact: {{ $invoice->client->contact_person }}</p>
            <p>ABN: {{ $invoice->client->abn }}</p>
            <p>{{ $invoice->client->address ?? 'N/A' }}</p>
            <p>{{ $invoice->client->email ?? 'N/A' }} | {{ $invoice->client->phone ?? 'N/A' }}</p>
        </div>
        <div class="column right">
            <h3> Tax Invoice</h1>
            <p><strong>{{ $invoice->invoice_no }}</strong></p>
            <p>Invoice Date: {{ $invoice->invoice_date?->format('Y-m-d') }}</p>
            <p>Due Date: {{ $invoice->due_date?->format('Y-m-d') ?? '-' }}</p>
            <p>Status: {{ ucfirst($invoice->status) }}</p>
        </div>
    </div>
    <table>
        <thead>
            <tr><th>Description</th><th class="right-align">Quantity</th><th class="right-align">Rate</th><th class="right-align">Amount</th></tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="right-align">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td class="right-align">$ {{ number_format((float) $item->rate, 2) }}</td>
                    <td class="right-align">$ {{ number_format((float) $item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td class="right-align">$ {{ number_format((float) $invoice->sub_total, 2) }}</td></tr>
        <tr><td>GST ({{ number_format((float) $invoice->tax_rate, 2) }}%)</td><td class="right-align">$ {{ number_format((float) $invoice->tax_amount, 2) }}</td></tr>
        <tr class="total-row"><td>Total</td><td class="right-align">$ {{ number_format((float) $invoice->total, 2) }}</td></tr>
    </table>

    @if ($invoice->note)
        <p style="margin-top: 28px;"><strong>Note:</strong> {{ $invoice->note }}</p>
    @endif

    <p style="margin-top: 28px;"><strong>Banking Details</strong></p>
    <p>Account Name: {{ $invoice->user->profile->account_name ?? 'N/A' }}</p>
    <p>BSB: {{ $invoice->user->profile->bsb ?? 'N/A' }}</p>
    <p>Account Number: {{ $invoice->user->profile->account_number ?? 'N/A' }}</p>
</body>
</html>

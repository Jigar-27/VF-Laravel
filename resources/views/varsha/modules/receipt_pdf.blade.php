<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $record->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #ddd; padding-bottom: 15px; }
        .logo { font-size: 28px; font-weight: bold; color: #696cff; }
        .title { font-size: 20px; font-weight: bold; margin-top: 5px; color: #555; }
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { width: 50%; padding: 5px; vertical-align: top; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .details-table th, .details-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .details-table th { background-color: #f8f9fa; font-weight: bold; color: #555; text-transform: uppercase; font-size: 12px; }
        .status { padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .status.Paid { color: #fff; background-color: #71dd37; }
        .status.Pending { color: #fff; background-color: #ffab00; }
        .footer { text-align: center; margin-top: 50px; font-size: 12px; color: #777; border-top: 1px solid #ddd; padding-top: 15px; }
        .total-row th, .total-row td { background-color: #f8f9fa; font-size: 16px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">VARSHA FASHION</div>
        <div class="title">Official Transaction Receipt</div>
    </div>

    <table class="info-table">
        <tr>
            <td>
                <strong>Billed To:</strong><br>
                {{ $moduleUser->name }}<br>
                {{ $moduleConfig['record_title'] }}<br>
                User ID: #{{ $moduleUser->u_id }}
            </td>
            <td style="text-align: right;">
                <strong>Receipt No:</strong> #{{ str_pad($record->id, 6, "0", STR_PAD_LEFT) }}<br>
                <strong>Date:</strong> {{ date('F j, Y', strtotime($record->date ?? now())) }}<br>
                <strong>Status:</strong> 
                <span class="status {{ $record->status }}">{{ $record->status }}</span>
            </td>
        </tr>
    </table>

    <table class="details-table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($moduleConfig['fields'] as $field)
                @if ($field['name'] === 'status' || $field['name'] === 'date')
                    @continue
                @endif
                <tr>
                    <td>{{ $field['label'] }}</td>
                    <td>
                        @if ($field['name'] === 'price' || $field['name'] === 'salary')
                            Rs. {{ number_format($record->{$field['name']} ?? 0, 2) }}
                        @else
                            {{ $record->{$field['name']} }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td style="text-align: right;">Total Amount</td>
                <td>
                    @php
                        $amountField = ($moduleKey === 'employee') ? 'salary' : 'price';
                    @endphp
                    Rs. {{ number_format($record->$amountField ?? 0, 2) }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>This is a computer-generated receipt and does not require a physical signature.</p>
        <p>Thank you for doing business with Varsha Fashion!</p>
    </div>
</body>
</html>

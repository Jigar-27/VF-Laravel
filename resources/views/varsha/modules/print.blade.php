<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statement - {{ $moduleUser->name }} | Varsha Fashion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { font-size: 14px; color: #333; padding: 30px; }
        .header { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .company-name { font-size: 24px; font-weight: bold; color: #696cff; }
        .statement-title { font-size: 18px; font-weight: bold; margin-top: 5px; }
        .stats-box { background: #f8f9fa; border: 1px solid #dee2e6; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header d-flex justify-content-between align-items-center">
        <div>
            <div class="company-name">Varsha Fashion</div>
            <div class="statement-title">{{ $moduleConfig['record_title'] }} Statement</div>
        </div>
        <div class="text-end">
            <div><strong>Date:</strong> {{ date('d-m-Y') }}</div>
            <button onclick="window.print()" class="btn btn-sm btn-primary no-print mt-2 btn-print">Print / Save as PDF</button>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <div class="stats-box">
                <strong>Name:</strong> {{ $moduleUser->name }}<br>
                <strong>Mobile:</strong> {{ $moduleUser->mobile_no }}<br>
                <strong>Role:</strong> {{ config('varsha.roles')[$moduleConfig['role']] }}
            </div>
        </div>
        <div class="col-6">
            <div class="stats-box text-end">
                <strong>Period:</strong> {{ $filters['start_date'] ?? 'All Time' }} to {{ $filters['end_date'] ?? 'Present' }}<br>
                <strong>Current Status:</strong> {{ $filters['status'] ?? 'All' }}<br>
                <h4 class="mt-2 text-success">Total Payable: ₹{{ number_format($totalPayable) }}</h4>
            </div>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                @foreach ($moduleConfig['table_columns'] as $col)
                    <th>{{ $col['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    @foreach ($moduleConfig['table_columns'] as $col)
                        <td>{{ $record->{$col['name']} ?? '' }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($moduleConfig['table_columns']) }}" class="text-center">No records found for this period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-5 text-center text-muted">
        <small>This is a computer generated statement from Varsha Fashion Management System.</small>
    </div>

    <script>
        // Auto trigger print dialog on load
        window.addEventListener('load', () => {
            // Uncomment the line below to auto-open print dialog when page loads
            // window.print();
        });
    </script>
</body>
</html>

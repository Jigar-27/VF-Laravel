@extends('varsha.layouts.app')

@section('title', 'Dashboard | Varsha Fashion')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar avatar-md bg-label-primary p-2 rounded">
                        <i class="bx bx-stats bx-sm"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">
                            Business Overview 
                            <span class="badge bg-danger ms-2" style="font-size: 0.9em;">🔥 JIGAR</span>
                        </h5>
                        <small class="text-muted">Financial summary & analytics</small>
                    </div>
                </div>
                
                <form method="GET" action="{{ route('varsha.dashboard') }}" class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <label class="form-label mb-0 small text-nowrap" for="fixed_period">Period:</label>
                        <select name="period" id="fixed_period" class="form-select form-select-sm border-0 shadow-none bg-label-primary" style="width: auto;" onchange="this.form.submit()">
                            <option value="">Custom Range</option>
                            <option value="1" {{ ($filters['period'] ?? '') == '1' ? 'selected' : '' }}>Last 1 Month</option>
                            <option value="2" {{ ($filters['period'] ?? '') == '2' ? 'selected' : '' }}>Last 2 Months</option>
                            <option value="3" {{ ($filters['period'] ?? '') == '3' ? 'selected' : '' }}>Last 3 Months</option>
                            <option value="6" {{ ($filters['period'] ?? '') == '6' ? 'selected' : '' }}>Last 6 Months</option>
                            <option value="12" {{ ($filters['period'] ?? '') == '12' ? 'selected' : '' }}>Last 1 Year</option>
                        </select>
                    </div>

                    @if (empty($filters['period']))
                        <div class="d-flex align-items-center gap-2">
                            <input type="date" name="start_date" id="dash_start_date" class="form-control form-control-sm border-0 shadow-none bg-label-secondary" style="width: auto;" value="{{ $filters['start_date'] ?? '' }}">
                            <span class="small text-muted">to</span>
                            <input type="date" name="end_date" id="dash_end_date" class="form-control form-control-sm border-0 shadow-none bg-label-secondary" style="width: auto;" value="{{ $filters['end_date'] ?? '' }}">
                            <button type="submit" class="btn btn-sm btn-primary shadow-none"><i class="bx bx-check"></i></button>
                        </div>
                    @endif

                    @if (!empty($filters['period']) || !empty($filters['start_date']))
                        <a href="{{ route('varsha.dashboard') }}" class="btn btn-sm btn-icon btn-label-secondary shadow-none" title="Clear Filters">
                            <i class="bx bx-rotate-left"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Financial Summary Section -->
<div class="row g-4 mb-4">
    @php
        $realProfit = $financials['income_paid'] - $financials['expense_paid'];
        $expectedProfit = ($financials['income_paid'] + $financials['income_pending']) - ($financials['expense_paid'] + $financials['expense_pending']);
    @endphp

    <!-- EXPECTED PROFIT CARD -->
    <div class="col-md-6">
        <div class="card bg-label-warning border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-warning mb-2 text-white">EXPECTED PROFIT</span>
                        <h2 class="mb-0 text-warning">₹{{ number_format($expectedProfit) }}</h2>
                        <small class="text-muted">Final profit if all pending collection and payments are done</small>
                    </div>
                    <div class="avatar bg-white p-2 rounded shadow-sm">
                        <i class="bx bx-calculator bx-md text-warning"></i>
                    </div>
                </div>
                
                <div class="row mt-4 g-2">
                    <div class="col-6">
                        <div class="bg-white p-2 rounded shadow-none border-start border-success border-3">
                            <small class="text-muted d-block mb-1">Total Income</small>
                            <h5 class="mb-0 text-success">₹{{ number_format($financials['income_paid'] + $financials['income_pending']) }}</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white p-2 rounded shadow-none border-start border-danger border-3">
                            <small class="text-muted d-block mb-1">Total Expense</small>
                            <h5 class="mb-0 text-danger">₹{{ number_format($financials['expense_paid'] + $financials['expense_pending']) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- REAL PROFIT CARD -->
    <div class="col-md-6">
        <div class="card bg-label-primary border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-primary mb-2">REAL PROFIT</span>
                        <h2 class="mb-0 text-primary">₹{{ number_format($realProfit) }}</h2>
                        <small class="text-muted">Direct net profit from already paid/received records</small>
                    </div>
                    <div class="avatar bg-white p-2 rounded shadow-sm">
                        <i class="bx bx-check-double bx-md text-primary"></i>
                    </div>
                </div>

                <div class="row mt-4 g-2">
                    <div class="col-6">
                        <div class="bg-white p-2 rounded shadow-none border-start border-success border-3">
                            <small class="text-muted d-block mb-1">Received</small>
                            <h5 class="mb-0 text-success">₹{{ number_format($financials['income_paid']) }}</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white p-2 rounded shadow-none border-start border-danger border-3">
                            <small class="text-muted d-block mb-1">Paid Out</small>
                            <h5 class="mb-0 text-danger">₹{{ number_format($financials['expense_paid']) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-2">
    <div class="col-12">
        <h5 class="fw-bold text-muted">User & Record Stats</h5>
    </div>
</div>

<div class="row g-4">
    @php
        $roleColors = [
            1 => ['bg' => 'bg-label-primary', 'text' => 'text-primary', 'icon' => 'bx-crown'],
            2 => ['bg' => 'bg-label-info', 'text' => 'text-info', 'icon' => 'bx-user-pin'],
            3 => ['bg' => 'bg-label-success', 'text' => 'text-success', 'icon' => 'bx-user'],
            4 => ['bg' => 'bg-label-warning', 'text' => 'text-warning', 'icon' => 'bx-group'],
            5 => ['bg' => 'bg-label-secondary', 'text' => 'text-secondary', 'icon' => 'bx-package'],
            6 => ['bg' => 'bg-label-primary', 'text' => 'text-primary', 'icon' => 'bx-shield-quarter'],
        ];
    @endphp
    @foreach ($roles as $roleId => $roleName)
        @php $conf = $roleColors[$roleId] ?? $roleColors[2]; @endphp
        <div class="col-md-4">
            <div class="card {{ $conf['bg'] }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-medium d-block {{ $conf['text'] }}">{{ $roleName }}</span>
                        <i class="bx {{ $conf['icon'] }} {{ $conf['text'] }} bx-sm"></i>
                    </div>
                    <h4 class="card-title mb-1 {{ $conf['text'] }}">{{ $roleCounts[$roleId] ?? 0 }}</h4>
                    <small class="text-muted">Total users</small>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4 mt-1">
    @php
        $moduleColors = [
            'employee' => ['bg' => 'bg-label-info', 'text' => 'text-info', 'btn' => 'btn-info'],
            'customer' => ['bg' => 'bg-label-success', 'text' => 'text-success', 'btn' => 'btn-success'],
            'partner'  => ['bg' => 'bg-label-warning', 'text' => 'text-warning', 'btn' => 'btn-warning'],
            'supplier' => ['bg' => 'bg-label-secondary', 'text' => 'text-secondary', 'btn' => 'btn-secondary'],
        ];
    @endphp
    @foreach ($modules as $key => $module)
        @php $conf = $moduleColors[$key] ?? $moduleColors['employee']; @endphp
        <div class="col-md-6 col-xl-3">
            <div class="card {{ $conf['bg'] }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="d-block {{ $conf['text'] }}">{{ $module['label'] }}</span>
                        <i class="bx {{ $module['icon'] }} {{ $conf['text'] }} bx-sm"></i>
                    </div>
                    <h4 class="card-title mb-1 {{ $conf['text'] }}">{{ $recordCounts[$key] ?? 0 }}</h4>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">Total records</small>
                        <a href="{{ route('varsha.modules.users', ['module' => $key]) }}" class="btn btn-xs {{ $conf['btn'] }}">Open</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Charts Section -->
<div class="row mt-4">
    <!-- User Distribution Chart -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">User Roles Distribution</h5>
                </div>
            </div>
            <div class="card-body mt-4">
                <canvas id="userRolesChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Module Records Chart -->
    <div class="col-md-6 col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Records by Module</h5>
                </div>
            </div>
            <div class="card-body mt-4">
                <canvas id="moduleRecordsChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Financial Trends Chart -->
<div class="row mt-4">
    <div class="col-12 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Monthly Cash Flow (Last 6 Months)</h5>
                </div>
            </div>
            <div class="card-body mt-4">
                <canvas id="financialTrendsChart" style="max-height: 350px;"></canvas>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Theme Colors configuration
        let textColor = '#697a8d';
        let gridColor = '#ebedf2';
        
        if (document.documentElement.getAttribute('data-bs-theme') === 'dark') {
            textColor = '#a1b0cb';
            gridColor = '#434968';
        }

        Chart.defaults.color = textColor;
        Chart.defaults.scale.grid.color = gridColor;

        // User Roles Data
        const roleLabels = {!! json_encode(array_values($roles)) !!};
        const roleCountsMap = {!! json_encode($roleCounts) !!};
        const roleKeys = {!! json_encode(array_keys($roles)) !!};
        const roleData = roleKeys.map(key => roleCountsMap[key] || 0);
        
        const ctxRoles = document.getElementById('userRolesChart').getContext('2d');
        new Chart(ctxRoles, {
            type: 'doughnut',
            data: {
                labels: roleLabels,
                datasets: [{
                    data: roleData,
                    backgroundColor: ['#696cff', '#71dd37', '#03c3ec', '#8592a3', '#ff3e1d'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Module Records Data
        const moduleLabels = {!! json_encode(array_column($modules, 'record_title')) !!};
        const moduleCountsMap = {!! json_encode($recordCounts) !!};
        const moduleKeys = {!! json_encode(array_keys($modules)) !!};
        const moduleData = moduleKeys.map(key => moduleCountsMap[key] || 0);

        const ctxRecords = document.getElementById('moduleRecordsChart').getContext('2d');
        new Chart(ctxRecords, {
            type: 'bar',
            data: {
                labels: moduleLabels,
                datasets: [{
                    label: 'Total Records',
                    data: moduleData,
                    backgroundColor: 'rgba(105, 108, 255, 0.85)',
                    borderColor: '#696cff',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // Financial Trends Data
        const monthlyFinancials = {!! json_encode($monthlyFinancials) !!};
        const monthKeys = Object.keys(monthlyFinancials);
        const monthLabels = monthKeys.map(key => {
            const date = new Date(key + '-01');
            return date.toLocaleString('default', { month: 'short', year: 'numeric' });
        });
        const incomeData = monthKeys.map(key => monthlyFinancials[key].income);
        const expenseData = monthKeys.map(key => monthlyFinancials[key].expense);

        const ctxTrends = document.getElementById('financialTrendsChart').getContext('2d');
        new Chart(ctxTrends, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [
                    {
                        label: 'Income (Paid)',
                        data: incomeData,
                        backgroundColor: 'rgba(113, 221, 55, 0.85)',
                        borderColor: '#71dd37',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Expense (Paid)',
                        data: expenseData,
                        backgroundColor: 'rgba(255, 62, 29, 0.85)',
                        borderColor: '#ff3e1d',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                },
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    });
</script>
@endpush

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Overview</h1>
</div>

<!-- Stats Cards -->
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-4">
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Total Members</h6>
                        <h3 class="card-title">{{ number_format($totalMembers) }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-users text-primary fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Total Contributions</h6>
                        <h3 class="card-title">TSH {{ number_format($totalContributions) }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-hand-holding-dollar text-success fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Total Loans</h6>
                        <h3 class="card-title">TSH {{ number_format($totalLoans ?? 0) }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="fas fa-money-bill-wave text-warning fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div> 

    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Total Penalties</h6>
                        <h3 class="card-title">TSH {{ number_format($totalPenalties ?? 0) }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                        <i class="fas fa-exclamation-triangle text-danger fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Link to Transactions Page -->
<div class="mb-4">
    <a href="{{ route('transactions.index') }}" class="btn btn-primary">
        View All Transactions
    </a>
</div>

<!-- Charts Row -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Monthly Contributions</h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                            data-bs-toggle="dropdown">
                        This Year
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                        <li><a class="dropdown-item" href="#">Last Year</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body" style="position: relative; height: 400px;">
                <canvas id="contributionsChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">Recent Transactions</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentTransactions as $transaction)
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-primary rounded-circle">
                                        {{ substr($transaction->member->name, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $transaction->member->name }}</h6>
                                    <small class="text-muted">{{ $transaction->payment_method }}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <strong class="d-block">TSH {{ number_format($transaction->amount) }}</strong>
                                <small class="text-muted">{{ $transaction->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="#" class="btn btn-sm btn-link">View All Transactions</a>
            </div>
        </div>
    </div>
</div>

<!-- Members Table -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Latest Members</h6>
        <a href="{{ route('members.index') }}" class="btn btn-sm btn-primary">View All</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>Member ID</th>
                        <th>Name</th>
                        <th class="d-none d-md-table-cell">Phone</th>
                        <th class="d-none d-sm-table-cell">Join Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentMembers as $member)
                    <tr>
                        <td>{{ $member->member_number }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-2 d-none d-sm-block">
                                    <span class="avatar-title bg-primary rounded-circle">
                                        {{ substr($member->name, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $member->name }}</h6>
                                    <small class="text-muted d-md-none">{{ $member->phone }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell">{{ $member->phone }}</td>
                        <td class="d-none d-sm-table-cell">{{ $member->join_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $member->status == 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('members.show', $member->id) }}" class="btn btn-outline-primary" 
                                        data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('members.edit', $member->id) }}" class="btn btn-outline-secondary"
                                        data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Contributions Chart
    const ctx = document.getElementById('contributionsChart').getContext('2d');
    const contributionsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Total Contributions (TSH)',
            data: [
                @foreach($monthlyContributionsFull as $month => $total)
                    {{ $total }},
                @endforeach
            ],
            backgroundColor: 'rgba(78, 115, 223, 0.8)',
            borderColor: 'rgba(78, 115, 223, 1)',
            borderWidth: 1,
            borderRadius: 5,
            maxBarThickness: 40,
        }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 10,
                    bottom: 10,
                    left: 10,
                    right: 10
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'TSH ' + (value / 1000000).toLocaleString() + 'M';
                        },
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        color: '#e9ecef'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'TSH ' + context.raw.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection

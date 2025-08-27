@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Welcome Arise Family</h1>
        <p class="lead text-secondary">Manage your members, contributions, and transactions efficiently.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="card-title fw-bold">Members</h5>
                    <p class="card-text text-muted">View and manage all Arise members.</p>
                    <a href="/members" class="btn btn-primary">Go to Members</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <i class="fas fa-coins fa-3x text-primary mb-3"></i>
                    <h5 class="card-title fw-bold">Contributions</h5>
                    <p class="card-text text-muted">Track and manage member contributions.</p>
                    <a href="/contributions" class="btn btn-primary">Go to Contributions</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                    <h5 class="card-title fw-bold">Reports</h5>
                    <p class="card-text text-muted">View detailed reports and analytics.</p>
                    <a href="/reports" class="btn btn-primary">Go to Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

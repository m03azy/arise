@extends('layouts.app')

@section('content')
<h1 class="mb-4">Contributions</h1>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Member</th>
            <th>Amount (TSH)</th>
            <th>Date</th>
            <th>Payment Method</th>
        </tr>
    </thead>
    <tbody>
        @foreach($contributions as $contribution)
        <tr>
            <td>{{ $contribution->id }}</td>
            <td>{{ $contribution->member->name ?? 'N/A' }}</td>
            <td>{{ number_format($contribution->amount) }}</td>
            <td>{{ $contribution->created_at->format('d M Y') }}</td>
            <td>{{ $contribution->payment_method }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $contributions->links() }}

@endsection

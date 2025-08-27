@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Member Details</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $member->name }}</h5>
            <p class="card-text"><strong>Member ID:</strong> {{ $member->member_number }}</p>
            <p class="card-text"><strong>Phone:</strong> {{ $member->phone }}</p>
            <p class="card-text"><strong>Join Date:</strong> {{ $member->join_date->format('d M Y') }}</p>
            <p class="card-text"><strong>Status:</strong> {{ ucfirst($member->status) }}</p>
        </div>
    </div>
    <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#editMemberModal">
    Edit Member
</button>

@include('members.partials.edit-member-modal')


    <a href="{{ route('members.index') }}" class="btn btn-secondary mt-3">Back to Members List</a>
</div>
@endsection

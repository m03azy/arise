@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Member</h2>
    
    <form method="POST" action="{{ route('members.update', $member->id) }}">
        @csrf
        @method('PUT')
        
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="full_name" class="form-label">Full Name*</label>
                <input type="text" class="form-control" id="full_name" 
                       name="name" value="{{ old('name', $member->name) }}" required>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="phone" class="form-label">Phone Number*</label>
                <input type="tel" class="form-control" id="phone" 
                       name="phone" value="{{ old('phone', $member->phone) }}" required>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" 
                       name="email" value="{{ old('email', $member->email) }}">
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="join_date" class="form-label">Join Date*</label>
                <input type="date" class="form-control" id="join_date" 
                       name="join_date" value="{{ old('join_date', $member->join_date) }}" required>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Member</button>
    </form>
</div>
@endsection

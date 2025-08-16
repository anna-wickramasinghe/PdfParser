@extends('layout')

@section('content')
<form action="{{ route('members.update', $member) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control" value="{{ $member->first_name }}">
    </div>
    <div class="mb-3">
        <label>Last Name *</label>
        <input type="text" name="last_name" class="form-control" value="{{ $member->last_name }}" required>
    </div>
    <div class="mb-3">
        <label>Summary</label>
        <textarea name="summery" class="form-control">{{ $member->summery }}</textarea>
    </div>
    <div class="mb-3">
        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control" value="{{ $member->date_of_birth }}">
    </div>
    <div class="mb-3">
        <label>DS Division</label>
        <select name="ds_division" class="form-control">
            <option value="">-- Select --</option>
            @foreach($ds_divisions as $ds)
                <option value="{{ $ds }}" {{ $member->ds_division == $ds ? 'selected' : '' }}>
                    {{ $ds }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-success">Update</button>
    <a href="{{ route('members.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection

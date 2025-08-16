@extends('layout')

@section('content')
<form action="{{ route('members.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control">
    </div>
    <div class="mb-3">
        <label>Last Name *</label>
        <input type="text" name="last_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Summary</label>
        <textarea name="summery" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control">
    </div>
    <div class="mb-3">
        <label>DS Division</label>
        <select name="ds_division" class="form-control">
            <option value="">-- Select --</option>
            @foreach($ds_divisions as $ds)
                <option value="{{ $ds }}">{{ $ds }}</option>
            @endforeach
        </select>
    </div>
    <a href="{{ route('members.index') }}" class="btn btn-link text-secondary text-decoration-none">< Back</a>
    <button type="reset" class="btn btn-primary">Reset</button>
    <button class="btn btn-success">Save</button>
</form>
@endsection

@extends('layout')

@section('content')
<a href="{{ route('members.create') }}" class="btn btn-primary mb-3">Add New Member</a>

<form method="GET" action="{{ route('members.index') }}" class="mb-3">
    <input type="text" name="search" class="form-control" placeholder="Search by Last Name" value="{{ request('search') }}">
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Summary</th>
            <th>Date of Birth</th>
            <th>DS Division</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($members as $member)
        <tr>
            <td>{{ $member->first_name }}</td>
            <td>{{ $member->last_name }}</td>
            <!-- showing the whole summary when hovered over -->
            <td title="{{ $member->summery }}">
                {{ \Illuminate\Support\Str::limit($member->summery, 25) }}
            </td>
            <td>{{ $member->date_of_birth }}</td>
            <td>{{ $member->ds_division }}</td>
            <td>
                <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">No members found</td></tr>
    @endforelse
    </tbody>
</table>

{{ $members->links() }}

@endsection

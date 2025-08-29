@extends('layout')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">PDF Extractor</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pdf.parse') }}" method="POST" enctype="multipart/form-data" class="card p-3">
        @csrf
        <div class="mb-3">
            <label for="pdf" class="form-label">Choose a PDF</label>
            <input type="file" class="form-control" id="pdf" name="pdf" accept="application/pdf" required>
        </div>
        <button type="submit" class="btn btn-primary">Extract</button>
    </form>
</div>
@endsection

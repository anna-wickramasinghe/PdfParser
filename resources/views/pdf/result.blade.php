@extends('layout')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Extraction Result</h1>

    <div class="mb-3">
        <a href="{{ route('pdf.form') }}" class="btn btn-secondary">← New Extraction</a>
        <a href="{{ route('pdf.downloadText', ['path' => $txtPath]) }}" class="btn btn-success">Download Text</a>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-bold">Metadata</div>
        <div class="card-body">
            @if(!empty($metadata))
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Key</th>
                                <th>Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($metadata as $k => $v)
                                <tr>
                                    <td>{{ $k }}</td>
                                    <td>
                                        @if (is_array($v))
                                            {{ implode(', ', $v) }}
                                        @else
                                            {{ $v }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <em>No metadata found.</em>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-bold">Full Text</div>
        <div class="card-body">
            <pre class="mb-0" style="white-space: pre-wrap">{{ $text }}</pre>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">Pages</div>
        <div class="card-body">
            @forelse ($pages as $pageNum => $pageText)
                <div class="mb-3">
                    <h5 class="mb-2">Page {{ $pageNum }}</h5>
                    <pre style="white-space: pre-wrap">{{ $pageText }}</pre>
                </div>
            @empty
                <em>No page content found.</em>
            @endforelse
        </div>
    </div>
</div>
@endsection

<?php

namespace App\Http\Controllers;

use App\Services\PdfExtractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    public function showForm()
    {
        return view('pdf.form');
    }

    public function parse(Request $request, PdfExtractor $extractor)
    {
        // Validate upload (max ~10MB here; adjust as needed)
        $data = $request->validate([
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        // Store the uploaded file into storage/app/pdfs
        $path = $request->file('pdf')->store('pdfs');

        // Absolute path for parser
        $absolutePath = storage_path('app/' . $path);

        // Extract
        $result = $extractor->extract($absolutePath);

        // (Optional) Save the full text into a .txt next to the upload
        $txtPath = preg_replace('/\.pdf$/i', '.txt', $path) ?: $path . '.txt';
        Storage::put($txtPath, $result['text']);

        return view('pdf.result', [
            'metadata' => $result['metadata'],
            'text'     => $result['text'],
            'pages'    => $result['pages'],
            'pdfPath'  => $path,
            'txtPath'  => $txtPath,
        ]);
    }

    // Optional: allow downloading the extracted text file
    public function downloadText(string $path)
    {
        abort_unless(Storage::exists($path), 404);

        $filename = basename($path);
        return response()->streamDownload(
            function () use ($path) {
                echo Storage::get($path);
            },
            $filename,
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );

    }
}

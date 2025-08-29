<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use Exception;

class PdfExtractor
{
    protected Parser $parser;

    public function __construct()
    {
        $this->parser = new Parser();
    }

    /**
     * Extract full text, metadata, and page-wise text from a PDF file path.
     *
     * @param  string  $pdfFilePath Absolute path to the PDF on disk.
     * @return array{text:string,metadata:array,pages:array<int,string>}
     * @throws \Exception
     */
    public function extract(string $pdfFilePath): array
    {
        if (!file_exists($pdfFilePath)) {
            throw new Exception("File not found: {$pdfFilePath}");
        }

        $pdf = $this->parser->parseFile($pdfFilePath);

        $text = $pdf->getText();
        $details = $pdf->getDetails();

        $pages = $pdf->getPages();
        $pageTexts = [];
        foreach ($pages as $index => $page) {
            $pageTexts[$index + 1] = $page->getText();
        }

        return [
            'text'     => $text,
            'metadata' => $details,
            'pages'    => $pageTexts,
        ];
    }
}

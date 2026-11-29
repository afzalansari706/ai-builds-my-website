<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use RuntimeException;

class PdfTextExtractor
{
    public function extract(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException('PDF file not found.');
        }

        $parser = new Parser();

        $pdf = $parser->parseFile($filePath);

        $text = trim($pdf->getText());

        if ($text === '') {
            throw new RuntimeException(
                'No readable text found. This PDF may require OCR.'
            );
        }

        return $text;
    }
}
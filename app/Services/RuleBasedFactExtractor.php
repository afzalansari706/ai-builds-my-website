<?php

namespace App\Services;

class RuleBasedFactExtractor
{
    public function extract(string $text): array
    {
        $text = trim($text);

        if ($text === '') {
            return [];
        }

        $text = str_replace(
            ["\r\n", "\r"],
            "\n",
            $text
        );

        $facts = [];

        $this->extractLabeledFact(
            $text,
            ['Business Name', 'Institute Name', 'Company Name'],
            'business_name',
            $facts
        );

        $this->extractLabeledFact(
            $text,
            ['Business Category', 'Category', 'Business Type'],
            'business_category',
            $facts
        );

        $this->extractLabeledFact(
            $text,
            ['Address', 'Location'],
            'address',
            $facts
        );

        $this->extractLabeledFact(
            $text,
            ['Description', 'About Us', 'About'],
            'description',
            $facts
        );

        $this->extractLabeledFact(
            $text,
            ['Product Categories', 'Categories'],
            'product_category',
            $facts
        );

        if (preg_match_all(
            '/(?:Phone|Mobile|Contact|Telephone|Call)\s*(?:Number|No\.?)?\s*[:\-\t]?\s*(\+?91[\s\-]?)?([6-9]\d{9})/i',
            $text,
            $matches,
            PREG_SET_ORDER
        )) {
            foreach ($matches as $match) {
                $this->addFact(
                    $facts,
                    'contact_number',
                    trim(($match[1] ?? '') . $match[2])
                );
            }
        }

        if (preg_match_all(
            '/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}/',
            $text,
            $matches
        )) {
            foreach ($matches[0] as $email) {
                $this->addFact($facts, 'email', $email);
            }
        }

        $this->extractListFact(
            $text,
            ['Courses', 'Our Courses', 'Programs', 'Programmes'],
            'course',
            $facts
        );

        $this->extractListFact(
            $text,
            ['Services', 'Our Services', 'We Offer'],
            'service',
            $facts
        );

        $this->extractListFact(
            $text,
            ['Products', 'Our Products'],
            'product',
            $facts
        );

        $this->extractProductCatalogue($text, $facts);

        $this->extractLabeledFact(
            $text,
            ['Opening Hours', 'Business Hours', 'Working Hours', 'Timings'],
            'opening_hours',
            $facts
        );

        $this->extractLabeledFact(
            $text,
            ['Price', 'Prices', 'Fees', 'Course Fees', 'Starting Price'],
            'price',
            $facts
        );

        return $facts;
    }

    /**
     * Extract products from a tab-separated PDF catalogue.
     */
    private function extractProductCatalogue(
        string $text,
        array &$facts
    ): void {
        $lines = preg_split('/\n+/', $text);

        $insideCatalogue = false;

        $productName = '';
        $description = [];
        $price = '';
        $specifications = [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            // Match only the actual table header, not mentions
            // of these words in introductory paragraphs.
            if (preg_match(
                '/^Product Name\s*\t\s*Description\s*\t\s*Price\s*\t\s*Specifications$/i',
                $line
            )) {
                $insideCatalogue = true;
                continue;
            }

            if (!$insideCatalogue) {
                continue;
            }

            if (
                stripos($line, 'Additional Business Details') === 0
                || stripos($line, 'End of demo catalogue') === 0
            ) {
                $this->saveCatalogueProduct(
                    $facts,
                    $productName,
                    $description,
                    $price,
                    $specifications
                );

                break;
            }

            $columns = explode("\t", $line);

            /*
             * A tab-separated line starting with INR
             * contains the product price and first specification.
             */
            if (preg_match(
                '/^INR\s*[\d,]+(?:\.\d{1,2})?$/i',
                trim($columns[0])
            )) {
                $price = strtoupper(trim($columns[0]));

                for ($i = 1; $i < count($columns); $i++) {
                    $specification = trim($columns[$i]);

                    if ($specification !== '') {
                        $specifications[] = $specification;
                    }
                }

                continue;
            }

            /*
             * A new tab-separated product row starts here.
             */
            if (count($columns) >= 2) {
                if ($productName !== '') {
                    $this->saveCatalogueProduct(
                        $facts,
                        $productName,
                        $description,
                        $price,
                        $specifications
                    );
                }

                $productName = trim($columns[0]);

                $description = [];
                $price = '';
                $specifications = [];

                $firstDescription = trim($columns[1]);

                if ($firstDescription !== '') {
                    $description[] = $firstDescription;
                }

                continue;
            }

            /*
             * Handle wrapped descriptions and specifications.
             */
            if ($price === '') {
                if ($productName !== '') {
                    $description[] = $line;
                }
            } else {
                $specifications[] = $line;
            }
        }

        if ($insideCatalogue) {
            $this->saveCatalogueProduct(
                $facts,
                $productName,
                $description,
                $price,
                $specifications
            );
        }
    }

    /**
     * Save a complete product as one fact.
     */
    private function saveCatalogueProduct(
        array &$facts,
        string $productName,
        array $description,
        string $price,
        array $specifications
    ): void {
        $productName = trim($productName);

        if ($productName === '' || $price === '') {
            return;
        }

        $descriptionText = trim(
            implode(' ', $description)
        );

        $specificationText = implode(
            '; ',
            array_filter(array_map('trim', $specifications))
        );

        $productValue = $productName;

        if ($descriptionText !== '') {
            $productValue .= ' | Description: ' . $descriptionText;
        }

        $productValue .= ' | Price: ' . $price;

        if ($specificationText !== '') {
            $productValue .= ' | Specifications: ' . $specificationText;
        }

        $this->addFact(
            $facts,
            'product',
            $productValue
        );
    }

    private function extractLabeledFact(
        string $text,
        array $labels,
        string $factKey,
        array &$facts
    ): void {
        $labelPattern = implode(
            '|',
            array_map(
                fn ($label) => preg_quote($label, '/'),
                $labels
            )
        );

        $pattern = '/(?:^|\n)\s*(?:'
            . $labelPattern
            . ')\s*(?:[:\-\t]|\s{2,})\s*(.+)$/im';

        if (preg_match($pattern, $text, $matches)) {
            $value = trim($matches[1]);

            if ($value !== '') {
                $this->addFact($facts, $factKey, $value);
            }
        }
    }

    private function extractListFact(
        string $text,
        array $labels,
        string $factKey,
        array &$facts
    ): void {
        $labelPattern = implode(
            '|',
            array_map(
                fn ($label) => preg_quote($label, '/'),
                $labels
            )
        );

        $pattern = '/(?:^|\n)\s*(?:'
            . $labelPattern
            . ')\s*[:\-\t]\s*(.+?)(?=\n[A-Z][A-Za-z ]{1,30}\s*[:\-\t]|\n\n|$)/is';

        if (!preg_match($pattern, $text, $matches)) {
            return;
        }

        $items = preg_split(
            '/\s*(?:,|;|\||•|\n)\s*/u',
            trim($matches[1])
        );

        foreach ($items as $item) {
            $item = trim($item, " \t\n\r\0\x0B-•");

            if ($item !== '') {
                $this->addFact($facts, $factKey, $item);
            }
        }
    }

    private function addFact(
        array &$facts,
        string $key,
        string $value
    ): void {
        $value = trim($value);

        if ($value === '' || strlen($value) > 5000) {
            return;
        }

        foreach ($facts as $fact) {
            if (
                $fact['fact_key'] === $key
                && mb_strtolower($fact['fact_value'])
                    === mb_strtolower($value)
            ) {
                return;
            }
        }

        $facts[] = [
            'fact_key' => $key,
            'fact_value' => $value,
            'confidence' => 0.70,
        ];
    }
}
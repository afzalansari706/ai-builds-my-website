<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class UrlTextExtractor
{
    public function extract(string $url): string
    {
        $this->validateUrl($url);

        $platform = $this->detectPlatform($url);

        $response = Http::withOptions([
            'allow_redirects' => false,
        ])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; AIWebsiteBuilder/1.0)',
                'Accept' => 'text/html,application/xhtml+xml,text/plain',
            ])
            ->connectTimeout(10)
            ->timeout(25)
            ->get($url);

        if ($response->redirect()) {
            throw new RuntimeException(
                $this->getRedirectMessage($platform)
            );
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                $this->getAccessErrorMessage(
                    $platform,
                    $response->status()
                )
            );
        }

        $contentType = strtolower(
            $response->header('Content-Type', '')
        );

        if (
            !str_contains($contentType, 'text/html') &&
            !str_contains($contentType, 'application/xhtml+xml') &&
            !str_contains($contentType, 'text/plain')
        ) {
            throw new RuntimeException(
                'This URL does not contain a supported webpage format.'
            );
        }

        $html = $response->body();

        if (empty(trim($html))) {
            throw new RuntimeException(
                'The website returned an empty response.'
            );
        }

        $extractedParts = [];

        // Extract page title.
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
            $extractedParts[] = 'Page Title: ' . $this->cleanText($matches[1]);
        }

        // Extract useful metadata.
        $metadata = $this->extractMetadata($html);

        foreach ($metadata as $label => $value) {
            if ($value !== '') {
                $extractedParts[] = $label . ': ' . $value;
            }
        }

        // Remove scripts, styles and unnecessary elements.
        $body = preg_replace(
            '/<(script|style|noscript|svg|iframe)[^>]*>.*?<\/\1>/is',
            ' ',
            $html
        );

        // Remove HTML comments.
        $body = preg_replace('/<!--.*?-->/s', ' ', $body);

        // Convert remaining HTML into readable text.
        $bodyText = strip_tags($body);

        $bodyText = $this->cleanText($bodyText);

        if ($bodyText !== '') {
            $extractedParts[] = 'Page Content: ' . $bodyText;
        }

        $text = implode("\n\n", array_unique($extractedParts));

        if (mb_strlen($text) < 30) {
            throw new RuntimeException(
                $this->getInsufficientContentMessage($platform)
            );
        }

        return mb_substr($text, 0, 30000);
    }

    /**
     * Extract Open Graph, standard and Twitter metadata.
     */
    private function extractMetadata(string $html): array
    {
        $metadata = [];

        preg_match_all(
            '/<meta\b[^>]*>/is',
            $html,
            $matches
        );

        foreach ($matches[0] as $tag) {
            $attributes = [];

            preg_match_all(
                '/([a-zA-Z_:][-a-zA-Z0-9_:]*)\s*=\s*(["\'])(.*?)\2/s',
                $tag,
                $attributeMatches,
                PREG_SET_ORDER
            );

            foreach ($attributeMatches as $attribute) {
                $attributes[strtolower($attribute[1])] = $attribute[3];
            }

            $key = strtolower(
                $attributes['property'] ??
                $attributes['name'] ??
                ''
            );

            $value = $this->cleanText(
                $attributes['content'] ?? ''
            );

            if ($value === '') {
                continue;
            }

            $label = match ($key) {
                'description',
                'og:description',
                'twitter:description' => 'Description',

                'og:title',
                'twitter:title' => 'Social Page Title',

                'og:site_name' => 'Platform',

                'og:type' => 'Page Type',

                'og:locale' => 'Locale',

                default => null,
            };

            if ($label !== null && !isset($metadata[$label])) {
                $metadata[$label] = $value;
            }
        }

        return $metadata;
    }

    /**
     * Identify the platform from the URL.
     */
    private function detectPlatform(string $url): string
    {
        $host = strtolower(
            parse_url($url, PHP_URL_HOST) ?? ''
        );

        if (
            $host === 'instagram.com' ||
            str_ends_with($host, '.instagram.com')
        ) {
            return 'Instagram';
        }

        if (
            $host === 'facebook.com' ||
            str_ends_with($host, '.facebook.com') ||
            $host === 'fb.com' ||
            str_ends_with($host, '.fb.com')
        ) {
            return 'Facebook';
        }

        if (
            $host === 'linkedin.com' ||
            str_ends_with($host, '.linkedin.com')
        ) {
            return 'LinkedIn';
        }

        if (
            $host === 'x.com' ||
            str_ends_with($host, '.x.com') ||
            $host === 'twitter.com' ||
            str_ends_with($host, '.twitter.com')
        ) {
            return 'X/Twitter';
        }

        if (
            $host === 'google.com' ||
            str_ends_with($host, '.google.com') ||
            $host === 'maps.app.goo.gl' ||
            $host === 'goo.gl'
        ) {
            return 'Google Business';
        }

        if (
            $host === 'youtube.com' ||
            str_ends_with($host, '.youtube.com') ||
            $host === 'youtu.be'
        ) {
            return 'YouTube';
        }

        return 'Website';
    }

    private function getRedirectMessage(string $platform): string
    {
        if ($platform === 'Google Business') {
            return 'This Google Maps link redirects to another page. Please submit the final Google Business listing URL if available.';
        }

        return 'This ' . $platform . ' URL redirects to another page. Please submit the final destination URL.';
    }

    private function getAccessErrorMessage(
        string $platform,
        int $status
    ): string {
        if (in_array($status, [401, 403, 429], true)) {
            return $platform . ' is blocking automated access (HTTP ' . $status . '). Please provide another public source or enter the business details manually.';
        }

        return 'Unable to access ' . $platform . '. HTTP status: ' . $status;
    }

    private function getInsufficientContentMessage(string $platform): string
    {
        return 'Not enough public information could be extracted from this ' . $platform . ' page. It may require login, use JavaScript rendering, or restrict automated access.';
    }

    /**
     * Decode HTML entities and normalize whitespace.
     */
    private function cleanText(string $text): string
    {
        $text = html_entity_decode(
            $text,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $text = strip_tags($text);

        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }

    /**
     * Validate the URL and prevent requests to private networks.
     */
    private function validateUrl(string $url): void
    {
        $parts = parse_url($url);

        if (!$parts || empty($parts['host'])) {
            throw new RuntimeException('Invalid website URL.');
        }

        $scheme = strtolower($parts['scheme'] ?? '');

        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new RuntimeException(
                'Only HTTP and HTTPS URLs are supported.'
            );
        }

        if (
            isset($parts['user']) ||
            isset($parts['pass'])
        ) {
            throw new RuntimeException(
                'URLs containing embedded credentials are not supported.'
            );
        }

        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);

        if (!in_array($port, [80, 443], true)) {
            throw new RuntimeException(
                'Custom website ports are not supported.'
            );
        }

        $host = strtolower(rtrim($parts['host'], '.'));

        if (
            $host === 'localhost' ||
            str_ends_with($host, '.localhost') ||
            str_ends_with($host, '.local')
        ) {
            throw new RuntimeException(
                'Local network URLs are not allowed.'
            );
        }

        $ipAddresses = [];

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ipAddresses[] = $host;
        } else {
            $records = dns_get_record(
                $host,
                DNS_A | DNS_AAAA
            );

            foreach ($records ?: [] as $record) {
                if (!empty($record['ip'])) {
                    $ipAddresses[] = $record['ip'];
                }

                if (!empty($record['ipv6'])) {
                    $ipAddresses[] = $record['ipv6'];
                }
            }
        }

        if (empty($ipAddresses)) {
            throw new RuntimeException(
                'Unable to resolve the website domain.'
            );
        }

        foreach ($ipAddresses as $ip) {
            if (
                !filter_var(
                    $ip,
                    FILTER_VALIDATE_IP,
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
                )
            ) {
                throw new RuntimeException(
                    'This website resolves to a restricted network address.'
                );
            }
        }
    }
}
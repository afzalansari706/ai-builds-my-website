<?php

namespace App\Services;

use HTMLPurifier;
use HTMLPurifier_Config;
use RuntimeException;

class GeneratedFrontendSanitizer
{
    public function sanitizeHtml(string $html): string
    {
        if (trim($html) === '') {
            throw new RuntimeException('Generated HTML is empty.');
        }

        $config = HTMLPurifier_Config::createDefault();

        $config->set('HTML.DefinitionID', 'ai_website_html5');
        $config->set('HTML.DefinitionRev', 3);

        $config->set(
            'HTML.Allowed',
            'main[class|id],section[class|id],div[class|id],header[class|id],footer[class|id],nav[class|id],article[class|id],aside[class|id],h1[class|id],h2[class|id],h3[class|id],h4[class|id],h5[class|id],p[class|id],span[class|id],strong,b,em,i,ul[class],ol[class],li[class],a[href|class|title|id],blockquote[class],br,hr[class],small[class]'
        );

        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'mailto' => true,
            'tel' => true,
        ]);

        $config->set('HTML.SafeIframe', false);
        $config->set('CSS.AllowTricky', false);
        $config->set('AutoFormat.RemoveEmpty', true);

        $cacheDirectory = storage_path('framework/cache/htmlpurifier');

        if (!is_dir($cacheDirectory)) {
            mkdir($cacheDirectory, 0755, true);
        }

        $config->set('Cache.SerializerPath', $cacheDirectory);

        $definition = $config->maybeGetRawHTMLDefinition();

        if ($definition !== null) {
            foreach ([
                'main',
                'section',
                'header',
                'footer',
                'nav',
                'article',
                'aside',
            ] as $element) {
                $definition->addElement(
                    $element,
                    'Block',
                    'Flow',
                    'Common'
                );
            }
        }

        $purifier = new HTMLPurifier($config);

        $cleanHtml = $purifier->purify($html);

        if (trim($cleanHtml) === '') {
            throw new RuntimeException(
                'HTML sanitization produced empty output.'
            );
        }

        return $cleanHtml;
    }

    /**
     * Validate a selector and ensure it is scoped to the website root.
     */
    private function normalizeSelector(string $selector): ?string
    {
        $selector = trim($selector);

        if ($selector === '') {
            return null;
        }

        if (
            preg_match('/[{};\\\\@]/', $selector) ||
            preg_match('/\b(?:html|body|:root)\b/i', $selector)
        ) {
            return null;
        }

        if ($selector === '.ai-site-root') {
            return $selector;
        }

        if (str_starts_with($selector, '.ai-site-root')) {
            $scopedSelector = $selector;
        } else {
            $scopedSelector = '.ai-site-root ' . $selector;
        }

        $pattern = '/^\.ai-site-root(?:\s*(?:>\s*|\+\s*|~\s*|\s+)?(?:\*|[a-zA-Z][a-zA-Z0-9-]*|\.[a-zA-Z][a-zA-Z0-9_-]*|#[a-zA-Z][a-zA-Z0-9_-]*)(?:::{1,2}[a-zA-Z-]+|:[a-zA-Z-]+(?:\([a-zA-Z0-9\s_-]+\))?)?)*$/';

        if (!preg_match($pattern, $scopedSelector)) {
            return null;
        }

        return $scopedSelector;
    }

    public function sanitizeCss(string $css): string
    {
        if (trim($css) === '') {
            throw new RuntimeException('Generated CSS is empty.');
        }

        if (strlen($css) > 100000) {
            throw new RuntimeException(
                'Generated CSS exceeds the allowed size.'
            );
        }

        if (preg_match(
            '/@|\/\*|\*\/|\\\\|url\s*\(|expression\s*\(|javascript\s*:|behavior\s*:|-moz-binding|!important/i',
            $css
        )) {
            throw new RuntimeException(
                'Generated CSS contains a prohibited construct.'
            );
        }

        $allowedProperties = [
            'color',
            'background',
            'background-color',
            'background-image',
            'background-size',
            'background-position',
            'background-repeat',
            'font-family',
            'font-size',
            'font-weight',
            'font-style',
            'line-height',
            'letter-spacing',
            'text-align',
            'text-decoration',
            'text-transform',
            'text-shadow',
            'width',
            'max-width',
            'min-width',
            'height',
            'min-height',
            'max-height',
            'margin',
            'margin-top',
            'margin-right',
            'margin-bottom',
            'margin-left',
            'padding',
            'padding-top',
            'padding-right',
            'padding-bottom',
            'padding-left',
            'display',
            'flex',
            'flex-direction',
            'flex-wrap',
            'flex-grow',
            'flex-shrink',
            'flex-basis',
            'align-items',
            'align-content',
            'align-self',
            'justify-content',
            'gap',
            'grid-template-columns',
            'grid-template-rows',
            'grid-column',
            'grid-row',
            'border',
            'border-top',
            'border-right',
            'border-bottom',
            'border-left',
            'border-radius',
            'border-color',
            'border-width',
            'border-style',
            'box-shadow',
            'opacity',
            'overflow',
            'overflow-x',
            'overflow-y',
            'position',
            'top',
            'right',
            'bottom',
            'left',
            'z-index',
            'transform',
            'transition',
            'cursor',
            'object-fit',
            'object-position',
            'aspect-ratio',
            'list-style',
            'list-style-type',
        ];

        $blocks = [];
        $offset = 0;

        preg_match_all(
            '/([^{}]+)\{([^{}]*)\}/',
            $css,
            $matches,
            PREG_SET_ORDER | PREG_OFFSET_CAPTURE
        );

        foreach ($matches as $match) {
            $fullBlock = $match[0][0];
            $blockOffset = $match[0][1];

            if (trim(substr(
                $css,
                $offset,
                $blockOffset - $offset
            )) !== '') {
                throw new RuntimeException(
                    'Generated CSS contains invalid syntax.'
                );
            }

            $selectorText = trim($match[1][0]);
            $declarations = trim($match[2][0]);

            $selectors = array_map(
                'trim',
                explode(',', $selectorText)
            );

            $normalizedSelectors = [];

            foreach ($selectors as $selector) {
                $normalized = $this->normalizeSelector($selector);

                if ($normalized === null) {
                    throw new RuntimeException(
                        'Generated CSS contains an unsupported selector: '
                        . $selector
                    );
                }

                $normalizedSelectors[] = $normalized;
            }

            $cleanDeclarations = [];

            foreach (explode(';', $declarations) as $declaration) {
                $declaration = trim($declaration);

                if ($declaration === '') {
                    continue;
                }

                $parts = explode(':', $declaration, 2);

                if (count($parts) !== 2) {
                    continue;
                }

                $property = strtolower(trim($parts[0]));
                $value = trim($parts[1]);

                if (!in_array($property, $allowedProperties, true)) {
                    continue;
                }

                if (
                    $value === '' ||
                    !preg_match(
                        '/^[a-zA-Z0-9\s#.,()%+\-\/]+$/',
                        $value
                    )
                ) {
                    continue;
                }

                $cleanDeclarations[] = $property . ': ' . $value;
            }

            if (!empty($cleanDeclarations)) {
                $blocks[] = implode(', ', $normalizedSelectors)
                    . " {\n    "
                    . implode(";\n    ", $cleanDeclarations)
                    . ";\n}";
            }

            $offset = $blockOffset + strlen($fullBlock);
        }

        if (
            trim(substr($css, $offset)) !== '' ||
            empty($blocks)
        ) {
            throw new RuntimeException(
                'Generated CSS could not be safely validated.'
            );
        }

        return implode("\n\n", $blocks);
    }

    /**
     * Apply owner-selected appearance settings after Gemini CSS.
     */
    public function applyDesignSettings(
        string $css,
        array $settings
    ): string {
        $primaryColor = $this->validColor(
            $settings['primary_color'] ?? null,
            '#2563eb'
        );

        $secondaryColor = $this->validColor(
            $settings['secondary_color'] ?? null,
            '#0f172a'
        );

        $themeMode = ($settings['theme_mode'] ?? 'light') === 'dark'
            ? 'dark'
            : 'light';

        $gradientStyle = $settings['gradient_style'] ?? 'linear';

        $gradient = match ($gradientStyle) {
            'diagonal' => "linear-gradient(135deg, {$primaryColor}, {$secondaryColor})",
            'radial' => "radial-gradient(circle, {$primaryColor}, {$secondaryColor})",
            default => "linear-gradient(to right, {$primaryColor}, {$secondaryColor})",
        };

        $fontFamily = match ($settings['font_family'] ?? 'modern') {
            'elegant' => 'Georgia, serif',
            'classic' => 'Times New Roman, serif',
            default => 'Arial, Helvetica, sans-serif',
        };

        $textColor = $themeMode === 'dark'
            ? '#f9fafb'
            : '#111827';

        $backgroundColor = $themeMode === 'dark'
            ? '#111827'
            : '#ffffff';

        $css .= "\n\n/* Owner-selected website appearance */\n";

        $css .= "
.ai-site-root {
    --ai-primary-color: {$primaryColor};
    --ai-secondary-color: {$secondaryColor};
    --ai-gradient: {$gradient};
    color: {$textColor} !important;
    background-color: {$backgroundColor} !important;
    font-family: {$fontFamily} !important;
}

.ai-site-root a {
    color: {$primaryColor} !important;
}

.ai-site-root .ai-button,
.ai-site-root .ai-cta,
.ai-site-root .ai-primary-button {
    background: {$gradient} !important;
    color: #ffffff !important;
}

.ai-site-root h1,
.ai-site-root h2,
.ai-site-root h3,
.ai-site-root h4,
.ai-site-root h5,
.ai-site-root p,
.ai-site-root span,
.ai-site-root li {
    font-family: {$fontFamily} !important;
}
";

        if (empty($settings['animations_enabled'])) {
            $css .= "
.ai-site-root *,
.ai-site-root *::before,
.ai-site-root *::after {
    animation: none !important;
    transition: none !important;
    scroll-behavior: auto !important;
}
";
        }

        return $css;
    }

    /**
     * Accept only six-digit hexadecimal colours.
     */
    private function validColor(
        mixed $color,
        string $fallback
    ): string {
        if (
            is_string($color) &&
            preg_match('/^#[0-9a-fA-F]{6}$/', $color)
        ) {
            return $color;
        }

        return $fallback;
    }

    public function sanitize(
        array $frontend,
        array $designSettings = []
    ): array {
        $html = $this->sanitizeHtml(
            $frontend['html'] ?? ''
        );

        $css = $this->sanitizeCss(
            $frontend['css'] ?? ''
        );

        $css = $this->applyDesignSettings(
            $css,
            $designSettings
        );

        return [
            'html' => $html,
            'css' => $css,
        ];
    }
}
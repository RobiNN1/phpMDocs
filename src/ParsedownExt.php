<?php
/**
 * This file is part of the phpMDocs.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\Pmd;

use Override;
use Parsedown;

class ParsedownExt extends Parsedown {
    /**
     * @var array<int, array<string, mixed>>
     */
    public array $headings = [];

    public string $title = '';

    /**
     * @var ?string Absolute path to the directory of the currently parsed page, for relative images.
     */
    public ?string $page_dir = null;

    /**
     * Create id from title.
     */
    public function createIdFromTitle(string $title): string {
        return mb_strtolower(trim((string) preg_replace('~[^\pL\pM\d]+~u', '-', $title), '-'));
    }

    /**
     * Get text without Markdown and HTML tags.
     */
    public function plainText(string $text): string {
        return trim(html_entity_decode(strip_tags($this->line($text))));
    }

    /**
     * @return ?array<string, mixed>
     */
    #[Override]
    protected function blockHeader(mixed $Line): ?array {
        return $this->addHeading(parent::blockHeader($Line));
    }

    /**
     * @param ?array<string, mixed> $Block
     *
     * @return ?array<string, mixed>
     */
    #[Override]
    protected function blockSetextHeader(mixed $Line, ?array $Block = null): ?array {
        return $this->addHeading(parent::blockSetextHeader($Line, $Block));
    }

    /**
     * Save the heading and add an anchor to it.
     *
     * @param ?array<string, mixed> $block
     *
     * @return ?array<string, mixed>
     */
    private function addHeading(?array $block): ?array {
        if (!isset($block['element']['handler']['argument'])) {
            return $block;
        }

        $text = (string) $block['element']['handler']['argument'];
        $title = $this->plainText($text);

        if ($block['element']['name'] === 'h1') {
            $this->title = $title;

            return $block;
        }

        $id = $this->uniqueId($this->createIdFromTitle($title));

        $this->headings[] = [
            'title' => $title,
            'id'    => $id,
        ];

        $block['element']['attributes']['id'] = $id;

        // Links cannot be nested.
        if (!str_contains($this->line($text), '<a ')) {
            $block['element']['element'] = [
                'name'       => 'a',
                'attributes' => ['href' => '#'.$id],
                'handler'    => $block['element']['handler'],
            ];

            unset($block['element']['handler']);
        }

        return $block;
    }

    private function uniqueId(string $id): string {
        $id = $id !== '' ? $id : 'section';
        $ids = array_column($this->headings, 'id');
        $unique_id = $id;

        for ($i = 1; in_array($unique_id, $ids, true); ++$i) {
            $unique_id = $id.'-'.$i;
        }

        return $unique_id;
    }

    /**
     * Fix image paths and add a CSS class.
     *
     * @return ?array<string, mixed>
     */
    #[Override]
    protected function inlineImage(mixed $Excerpt): ?array {
        $inline = parent::inlineImage($Excerpt);

        if (isset($inline)) {
            $src = (string) $inline['element']['attributes']['src'];

            if (!str_starts_with($src, 'http') && !str_starts_with($src, 'data:')) {
                $path = $this->resolveImage($src);

                if ($path !== null) {
                    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                    $image_type = ['svg' => 'svg+xml', 'jpg' => 'jpeg', 'ico' => 'x-icon'][$extension] ?? $extension;
                    $img_data = base64_encode((string) file_get_contents($path));

                    $inline['element']['attributes']['src'] = 'data:image/'.$image_type.';base64,'.$img_data;
                }
            }

            $inline['element']['attributes']['class'] = 'img-fluid';
        }

        return $inline;
    }

    /**
     * Resolve an image relative to the current page (or the docs root), only files inside the docs directory are allowed.
     */
    private function resolveImage(string $src): ?string {
        $docs_root = realpath(Config::get('docs_path'));

        if ($docs_root === false) {
            return null;
        }

        foreach ([$this->page_dir, $docs_root] as $base) {
            if ($base === null) {
                continue;
            }

            $path = realpath($base.'/'.$src);

            if ($path !== false && is_file($path) && str_starts_with($path, $docs_root.DIRECTORY_SEPARATOR)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Wrap the table so that it can be scrolled on small screens.
     *
     * @param array<string, mixed> $Block
     *
     * @return array<string, mixed>
     */
    protected function blockTableComplete(array $Block): array {
        $Block['element'] = [
            'name'       => 'div',
            'attributes' => ['class' => 'table-responsive'],
            'elements'   => [$Block['element']],
        ];

        return $Block;
    }

    /**
     * Remove .md from relative paths.
     *
     * @return ?array<string, mixed>
     */
    #[Override]
    protected function inlineLink(mixed $Excerpt): ?array {
        $block = parent::inlineLink($Excerpt);

        if (isset($block)) {
            $href = $block['element']['attributes']['href'];

            if (!str_starts_with((string) $href, 'http')) {
                $block['element']['attributes']['href'] = preg_replace('~\.md(?=$|[?#])~', '', (string) $href);
            } else {
                $block['element']['attributes']['target'] = '_blank';
            }
        }

        return $block;
    }

    /**
     * Add custom class to the code blocks.
     *
     * ```php {.custom-class}
     * // code
     * ```
     * It will add .custom-class to the <pre> tag.
     * Only one class can be added.
     *
     * @return ?array<string, mixed>
     */
    #[Override]
    protected function blockFencedCode(mixed $Line): ?array {
        $block = parent::blockFencedCode($Line);

        if (isset($block) && str_contains((string) $Line['text'], '{') && str_ends_with((string) $Line['text'], '}')) {
            $parts = explode('{', (string) $Line['text'], 2);

            $block['element']['attributes']['class'] = trim($parts[1], '.}');
        }

        return $block;
    }
}

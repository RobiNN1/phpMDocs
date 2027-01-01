<?php
/**
 * This file is part of the phpMDocs.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\Pmd\Tests;

use RobiNN\Pmd\Config;
use RobiNN\Pmd\Helpers;

final class HelpersTest extends PmdTestCase {
    public function testCurrentPath(): void {
        $paths = [];

        foreach (['/category_a/page-one', '/category_a/page-one?foo=bar', '/'] as $uri) {
            $_SERVER['REQUEST_URI'] = $uri;
            $paths[] = Helpers::currentPath();
        }

        $this->assertSame(['category_a/page-one', 'category_a/page-one', ''], $paths);
    }

    public function testSubdirectory(): void {
        Config::set(['site_path' => '/docs/', 'site_url' => 'http://test.host/docs/']);
        $_SERVER['REQUEST_URI'] = '/docs/guide/docs/page'; // Only the first `/docs/` is the site path

        $this->assertSame('guide/docs/page', Helpers::currentPath());
        $this->assertSame('../../style.css', Helpers::path('style.css'));
        $this->assertTrue(Helpers::isActive('/guide/docs/page'));
        $this->assertTrue(Helpers::isActive('http://test.host/docs/guide', true));
    }

    public function testPath(): void {
        $_SERVER['REQUEST_URI'] = '/';
        $this->assertSame('style.css', Helpers::path('style.css'));

        $_SERVER['REQUEST_URI'] = '/category_a/page-one';
        $this->assertSame('../style.css', Helpers::path('style.css'));

        $_SERVER['REQUEST_URI'] = '/category_a/nested/deep-page';
        $this->assertSame('../../style.css', Helpers::path('style.css'));
    }

    public function testAsset(): void {
        $_SERVER['REQUEST_URI'] = '/category_a/page-one';

        $this->assertMatchesRegularExpression('~^\.\./assets/js/scripts\.js\?v=\d+$~', Helpers::asset('assets/js/scripts.js'));
        $this->assertSame('../nonexistent.js?v=1', Helpers::asset('nonexistent.js'));
    }

    public function testIsActive(): void {
        $_SERVER['REQUEST_URI'] = '/category_a/page-one';

        $this->assertTrue(Helpers::isActive('/category_a/page-one'));
        $this->assertTrue(Helpers::isActive('//category_a//page-one')); // Extra slashes are removed
        $this->assertTrue(Helpers::isActive('/category_a', true));
        $this->assertFalse(Helpers::isActive('/category_a'));
        $this->assertFalse(Helpers::isActive('/other'));
        $this->assertFalse(Helpers::isActive('/category', true)); // Only a part of the name
    }

    public function testOrderByArray(): void {
        $items = [
            'a' => ['title' => 'A'],
            'b' => ['title' => 'B'],
            'c' => ['title' => 'C'],
        ];

        $ordered = Helpers::orderByArray($items, 'home'); // 'home' => [] keeps the original order
        $this->assertSame(['a', 'b', 'c'], array_keys($ordered));

        $_SERVER['REQUEST_URI'] = '/';
        Config::set(['reorder_items' => ['home' => ['c', 'a', 'b']]]);

        $ordered = Helpers::orderByArray($items, 'home');
        $this->assertSame(['c', 'a', 'b'], array_keys($ordered));
    }

    public function testSvgFromFile(): void {
        $svg = Helpers::svg(__DIR__.'/fixtures/icon.svg', 20, 'test-class');

        $this->assertStringContainsString('width="20" height="20"', $svg);
        $this->assertStringContainsString('class="test-class"', $svg);
        $this->assertStringContainsString('viewBox="0 0 16 16"', $svg);
        $this->assertStringNotContainsString("\n", $svg);
    }

    public function testSvgFromCode(): void {
        $svg = Helpers::svg('<svg viewBox="0 0 8 8"><path d="M0 0h8v8H0z"/></svg>', 12);

        $this->assertStringContainsString('viewBox="0 0 8 8" width="12" height="12"', $svg);
    }

    public function testIsActiveWithUrl(): void {
        $this->assertTrue(Helpers::isActive('http://test.host/', true));
        $this->assertFalse(Helpers::isActive('https://example.com/', true));

        $_SERVER['REQUEST_URI'] = '/category_a/page-one';

        $this->assertFalse(Helpers::isActive('http://test.host/', true)); // Homepage is not a category
        $this->assertTrue(Helpers::isActive('http://test.host/category_a', true));
    }
}

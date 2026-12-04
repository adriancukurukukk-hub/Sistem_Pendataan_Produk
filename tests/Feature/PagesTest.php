<?php

namespace Tests\Feature;

use Tests\TestCase;

class PagesTest extends TestCase
{
    public function test_pages_share_navigation_and_use_svg_icons_instead_of_symbol_glyphs(): void
    {
        foreach (['/' => 'Dashboard', '/produk' => 'Data Produk', '/kategori' => 'Kategori'] as $uri => $title) {
            $this->get($uri)->assertOk()
                ->assertSee("<title>{$title} | AI Center UCIC</title>", false)
                ->assertSee('Data Produk')
                ->assertSee('Kategori')
                ->assertSee('<use href="#i-grid"/>', false)
                ->assertDontSee(['▦', '▤', '▧', '▣', '⌘', '◷', '✕']);
        }
    }

    public function test_active_menu_item_follows_the_current_page(): void
    {
        $this->get('/produk')->assertSee('aria-current="page"', false)->assertSee('Tambah Produk');
        $this->get('/kategori')->assertSee('Tambah Kategori');
    }
}

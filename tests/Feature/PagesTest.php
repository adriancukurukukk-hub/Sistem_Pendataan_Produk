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

    public function test_tech_stack_page_displays_product_technology_columns(): void
    {
        $this->get('/Techstack')->assertOk()
            ->assertSee('<title>Techstack | AI Center UCIC</title>', false)
            ->assertSee('Bahasa Pemrograman')
            ->assertSee('Framework')
            ->assertSee('Tools')
            ->assertSee('Aspek Teknis')
            ->assertSee('Komponen dan Penjelasan')
            ->assertSee('Simpan dokumentasi');
    }

    public function test_product_identity_page_displays_requested_identity_fields(): void
    {
        $this->get('/identitas')->assertOk()
            ->assertSee('<title>Identitas Produk | AI Center UCIC</title>', false)
            ->assertSee('Nama Produk')
            ->assertSee('Cara Kerja')
            ->assertSee('Tanggal Pembuatan')
            ->assertSee('Tanggal Selesai')
            ->assertSee('Engineer')
            ->assertSee('Status HAKI');
    }

    public function test_legality_page_displays_haki_status_type_and_number(): void
    {
        $this->get('/Legalitas')->assertOk()
            ->assertSee('<title>Legalitas | AI Center UCIC</title>', false)
            ->assertSee('Status HAKI')
            ->assertSee('Dalam Pengajuan')
            ->assertSee('Belum Diajukan')
            ->assertSee('Terdaftar')
            ->assertSee('Jenis HAKI')
            ->assertSee('Nomor HAKI');
    }
}

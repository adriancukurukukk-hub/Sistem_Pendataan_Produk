<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class PagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->make(['name' => 'Administrator']));
    }

    public function test_pages_share_navigation_and_use_svg_icons_instead_of_symbol_glyphs(): void
    {
        foreach (['/' => 'Dashboard', '/produk' => 'Data Produk', '/kategori' => 'Kategori'] as $uri => $title) {
            $this->get($uri)->assertOk()
                ->assertSee("<title>{$title} | AI Center UCIC</title>", false)
                ->assertSee('Data Produk')
                ->assertSee('Kategori')
                ->assertSee('<use href="#i-home"/>', false)
                ->assertDontSee(['▦', '▤', '▧', '▣', '⌘', '◷', '✕']);
        }
    }

    public function test_active_menu_item_follows_the_current_page(): void
    {
        $this->get('/produk')->assertSee('aria-current="page"', false)
            ->assertSee('Tambah Produk')
            ->assertSee('<p>Daftar produk perangkat keras dan perangkat lunak.</p>', false)
            ->assertDontSee('<h3>Data Produk</h3>', false);
        $this->get('/kategori')->assertSee('Tambah Kategori');
    }

    public function test_dashboard_stat_cards_keep_their_filters_and_show_card_descriptions(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('data-product-filter="all"', false)
            ->assertSee('data-product-filter="hardware"', false)
            ->assertSee('data-product-filter="software"', false)
            ->assertSee('id="developmentStatusTrigger"', false)
            ->assertSee('data-count="total"', false)
            ->assertSee('data-count="hardware"', false)
            ->assertSee('data-count="software"', false)
            ->assertSee('data-count="in_development"', false)
            ->assertSee('class="stat-description">Seluruh produk yang terdaftar</span>', false)
            ->assertSee('class="stat-description">Pantau progres setiap produk</span>', false);
    }

    public function test_sidebar_keeps_real_routes_and_exposes_responsive_controls(): void
    {
        $this->get('/produk')->assertOk()
            ->assertSee('id="sidebar"', false)
            ->assertSee('data-compact="true"', false)
            ->assertSee('id="sidebarCollapse"', false)
            ->assertSee('aria-label="Buka navigasi"', false)
            ->assertDontSee('id="sidebarHandle"', false)
            ->assertDontSee('<span>Ciutkan</span>', false)
            ->assertSee('id="mobileNavToggle"', false)
            ->assertSee('id="sidebarOverlay"', false)
            ->assertSee('id="themeToggle"', false)
            ->assertSee('aria-pressed="false"', false)
            ->assertSee('id="themeToggleLabel">Mode Gelap</span>', false)
            ->assertSee('data-tooltip="Data Produk"', false)
            ->assertSee('<use href="#i-id-card"/>', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('Administrator');
    }

    public function test_product_form_previews_the_entire_image_without_cropping(): void
    {
        $this->get('/produk')->assertOk()
            ->assertSee('id="fImage"', false)
            ->assertSee('Atur posisi foto')
            ->assertSee('id="imageCropCanvas"', false)
            ->assertSee('id="imageZoom"', false);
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

const app = document.querySelector('#app');
const content = document.querySelector('#page-content');
const categories = app.dataset.categories.split('|');
const productForms = app.dataset.productForms.split('|');
const developmentStatuses = app.dataset.developmentStatuses.split('|');
const hakiStatuses = app.dataset.hakiStatuses.split('|');
const ownershipTypes = app.dataset.ownershipTypes.split('|');
const fundingSources = app.dataset.fundingSources.split('|');
const page = app.dataset.page;
const mode = app.dataset.mode;
const productId = app.dataset.productId;
const icons = {
    products: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>',
    categories: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z"/><circle cx="7.5" cy="7.5" r="1"/></svg>',
    people: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    shield: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>',
    clock: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
    search: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>',
    arrow: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>',
    back: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>',
    plus: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>',
    calendar: '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>',
    code: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m16 18 6-6-6-6M8 6l-6 6 6 6m6-16-4 20"/></svg>',
    file: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8m-8 4h8"/></svg>',
};

let allProducts = [];
let currentProductPage = 1;
const pageSize = 10;

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);
}

function apiErrorMessage(error) {
    if (error.errors) {
        return Object.values(error.errors).flat().join(' ');
    }

    return error.message || 'Terjadi kesalahan saat memuat data.';
}

async function api(url, options = {}) {
    const response = await fetch(url, {
        headers: options.body instanceof FormData ? options.headers : {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            ...options.headers,
        },
        ...options,
    });
    const result = response.status === 204 ? null : await response.json();

    if (!response.ok) {
        const error = new Error(result?.message || 'Permintaan tidak dapat diproses.');
        error.errors = result?.errors;
        throw error;
    }

    return result;
}

async function fetchAllProducts() {
    const products = [];
    let pageNumber = 1;
    let lastPage = 1;

    do {
        const response = await api(`/api/products?per_page=100&page=${pageNumber}`);
        products.push(...response.data);
        lastPage = response.meta.last_page;
        pageNumber += 1;
    } while (pageNumber <= lastPage);

    return products;
}

function showToast(message, isError = false) {
    const toast = document.createElement('div');
    toast.className = `toast${isError ? ' error' : ''}`;
    toast.textContent = message;
    document.querySelector('#toast-region').append(toast);
    window.setTimeout(() => toast.remove(), 4000);
}

function formatDate(date) {
    if (!date) {
        return 'Belum diisi';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(`${date}T00:00:00`));
}

function initials(name) {
    return String(name || 'P')
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0))
        .join('')
        .toUpperCase();
}

function badgeClass(status) {
    if (['Selesai', 'Terdaftar'].includes(status)) {
        return 'badge-success';
    }
    if (['Dalam Pengajuan', 'Prototipe', 'Uji Coba', 'Revisi'].includes(status)) {
        return 'badge-warning';
    }
    if (['Tidak Aktif', 'Belum Selesai'].includes(status)) {
        return 'badge-danger';
    }
    return 'badge-primary';
}

function badge(status) {
    return `<span class="badge ${badgeClass(status)}">${escapeHtml(status || 'Belum diisi')}</span>`;
}

function setBreadcrumb(label) {
    document.querySelector('#breadcrumb-current').textContent = label;
}

function pageHeading(eyebrow, title, description, action = '') {
    return `<div class="page-heading"><div><p class="eyebrow">${escapeHtml(eyebrow)}</p><h1>${escapeHtml(title)}</h1><p>${escapeHtml(description)}</p></div>${action}</div>`;
}

function emptyState(title, message, action = '') {
    return `<div class="empty-state"><span class="empty-icon">${icons.products}</span><strong>${escapeHtml(title)}</strong><span>${escapeHtml(message)}</span>${action}</div>`;
}

function errorState(error, retry = '') {
    return `<div class="error-state"><strong>Data belum dapat ditampilkan</strong><p>${escapeHtml(apiErrorMessage(error))}</p>${retry}</div>`;
}

function statCard(label, value, caption, icon, color) {
    return `<article class="stat-card"><div><span class="stat-label">${escapeHtml(label)}</span><strong class="stat-value">${escapeHtml(value)}</strong><span class="stat-caption">${escapeHtml(caption)}</span></div><span class="stat-icon ${color}">${icons[icon]}</span></article>`;
}

function productMonogram(product) {
    return `<span class="product-monogram">${escapeHtml(initials(product.name))}</span>`;
}

function renderDashboard(products) {
    setBreadcrumb('Dashboard');
    const completed = products.filter((product) => product.development_status === 'Selesai').length;
    const hakiFiled = products.filter((product) => ['Dalam Pengajuan', 'Terdaftar'].includes(product.haki_status)).length;
    const categoriesUsed = new Set(products.map((product) => product.technology_category)).size;
    const recent = [...products].sort((a, b) => b.id - a.id).slice(0, 5);
    const statusItems = developmentStatuses
        .map((status) => ({ status, count: products.filter((product) => product.development_status === status).length }))
        .filter((item) => item.count > 0)
        .slice(0, 5);
    const maxStatusCount = Math.max(1, ...statusItems.map((item) => item.count));

    content.innerHTML = `
        <section class="welcome-banner">
            <div class="welcome-copy">
                <p class="eyebrow">RUANG INOVASI</p>
                <h1>Selamat datang di Ruang Karya</h1>
                <p>Pantau perjalanan ide dan inovasi dalam satu tempat. Semua produk, tim, dan detail pengembangan tersusun rapi.</p>
            </div>
            <span class="banner-art">${icons.products}</span>
        </section>
        <section class="stat-grid" aria-label="Ringkasan produk">
            ${statCard('Total Produk', products.length, 'Produk terdata', 'products', 'purple')}
            ${statCard('Selesai Dikembangkan', completed, 'Produk siap digunakan', 'clock', 'green')}
            ${statCard('Kategori Aktif', categoriesUsed, 'Kategori dengan produk', 'categories', 'orange')}
            ${statCard('HAKI Diproses', hakiFiled, 'Pengajuan atau terdaftar', 'shield', 'red')}
        </section>
        <section class="dashboard-grid">
            <article class="panel">
                <header class="panel-header"><div><h2>Produk Terbaru</h2><p>Produk yang terakhir ditambahkan</p></div><a class="text-link" href="/products">Lihat semua</a></header>
                <div class="recent-list">
                    ${recent.length ? recent.map((product) => `<a class="recent-row" href="/products/${product.id}">${productMonogram(product)}<span class="recent-main"><strong>${escapeHtml(product.name)}</strong><span>${escapeHtml(product.technology_category)} · ${escapeHtml(product.product_form)}</span></span>${badge(product.development_status)}</a>`).join('') : emptyState('Belum ada produk', 'Mulai dengan menambahkan produk pertama.', '<a class="button button-primary button-small" href="/products/create">Tambah produk</a>')}
                </div>
            </article>
            <article class="panel progress-panel">
                <header class="panel-header"><div><h2>Status Pengembangan</h2><p>Distribusi status produk</p></div></header>
                <div class="progress-list">
                    ${statusItems.length ? statusItems.map((item) => `<div><div class="progress-heading"><span>${escapeHtml(item.status)}</span><strong>${item.count}</strong></div><div class="progress-track"><div class="progress-bar" style="width:${Math.max(8, Math.round(item.count / maxStatusCount * 100))}%"></div></div></div>`).join('') : '<span class="form-help">Belum ada data pengembangan.</span>'}
                </div>
            </article>
        </section>`;
}

function productRow(product) {
    return `<tr>
        <td><a class="product-cell" href="/products/${product.id}">${productMonogram(product)}<span><strong>${escapeHtml(product.name)}</strong><small>${escapeHtml(product.affiliation || 'Afiliasi belum diisi')}</small></span></a></td>
        <td class="table-category">${escapeHtml(product.technology_category)}</td>
        <td>${badge(product.development_status)}</td>
        <td>${badge(product.haki_status)}</td>
        <td>${escapeHtml(formatDate(product.start_date))}</td>
        <td><div class="table-actions"><a class="button button-secondary button-small" href="/products/${product.id}">Detail</a><a class="button button-secondary button-small" href="/products/${product.id}/edit">Edit</a></div></td>
    </tr>`;
}

function paintProductTable(products) {
    const searchTerm = document.querySelector('#product-search').value.trim().toLocaleLowerCase('id');
    const selectedCategory = document.querySelector('#category-filter').value;
    const selectedStatus = document.querySelector('#status-filter').value;
    const filtered = products.filter((product) => {
        const searchable = `${product.name} ${product.affiliation || ''} ${product.technology_category}`.toLocaleLowerCase('id');
        return (!searchTerm || searchable.includes(searchTerm))
            && (!selectedCategory || product.technology_category === selectedCategory)
            && (!selectedStatus || product.development_status === selectedStatus);
    });
    const pageCount = Math.max(1, Math.ceil(filtered.length / pageSize));
    currentProductPage = Math.min(currentProductPage, pageCount);
    const visibleProducts = filtered.slice((currentProductPage - 1) * pageSize, currentProductPage * pageSize);
    const rows = visibleProducts.length ? visibleProducts.map(productRow).join('') : `<tr><td colspan="6">${emptyState('Produk tidak ditemukan', 'Coba ubah kata kunci atau filter pencarian.')}</td></tr>`;

    document.querySelector('#product-rows').innerHTML = rows;
    document.querySelector('#product-count').textContent = `${filtered.length} produk`;
    document.querySelector('#pagination-info').textContent = filtered.length
        ? `Halaman ${currentProductPage} dari ${pageCount}`
        : 'Tidak ada hasil';
    document.querySelector('#page-previous').disabled = currentProductPage <= 1;
    document.querySelector('#page-next').disabled = currentProductPage >= pageCount;
}

function renderProducts(products) {
    setBreadcrumb(mode === 'create' ? 'Tambah Produk' : mode === 'edit' ? 'Edit Produk' : 'Data Produk');
    if (mode === 'create') {
        renderProductForm();
        return;
    }
    if (mode === 'edit') {
        renderProductForm(productId);
        return;
    }

    const initialCategory = new URLSearchParams(window.location.search).get('category') || '';
    const categoryOptions = categories.map((category) => `<option value="${escapeHtml(category)}" ${category === initialCategory ? 'selected' : ''}>${escapeHtml(category)}</option>`).join('');
    content.innerHTML = `
        ${pageHeading('INVENTARIS', 'Data Produk', 'Kelola produk, tim, detail teknis, dan status legalitas.', `<a class="button button-primary" href="/products/create">${icons.plus} Tambah Produk</a>`)}
        <div class="toolbar">
            <label class="search-box">${icons.search}<input class="field-control" id="product-search" type="search" placeholder="Cari nama, afiliasi, kategori..." aria-label="Cari produk"></label>
            <select class="field-control" id="category-filter" aria-label="Filter kategori"><option value="">Semua kategori</option>${categoryOptions}</select>
            <select class="field-control" id="status-filter" aria-label="Filter status"><option value="">Semua status</option>${developmentStatuses.map((status) => `<option value="${escapeHtml(status)}">${escapeHtml(status)}</option>`).join('')}</select>
        </div>
        <section class="panel">
            <header class="panel-header"><div><h2>Daftar Produk</h2><p>Identitas dan status produk yang dikelola</p></div><span class="badge badge-primary" id="product-count"></span></header>
            <div class="table-wrap"><table class="data-table"><thead><tr><th>NAMA PRODUK</th><th>KATEGORI</th><th>PENGEMBANGAN</th><th>HAKI</th><th>TANGGAL MULAI</th><th>AKSI</th></tr></thead><tbody id="product-rows"></tbody></table></div>
            <div class="pagination"><span id="pagination-info"></span><div class="pagination-controls"><button type="button" id="page-previous" aria-label="Halaman sebelumnya">${icons.back}</button><button type="button" id="page-next" aria-label="Halaman berikutnya">${icons.arrow}</button></div></div>
        </section>`;
    currentProductPage = 1;
    ['#product-search', '#category-filter', '#status-filter'].forEach((selector) => {
        document.querySelector(selector).addEventListener('input', () => {
            currentProductPage = 1;
            paintProductTable(products);
        });
        document.querySelector(selector).addEventListener('change', () => {
            currentProductPage = 1;
            paintProductTable(products);
        });
    });
    document.querySelector('#page-previous').addEventListener('click', () => {
        currentProductPage -= 1;
        paintProductTable(products);
    });
    document.querySelector('#page-next').addEventListener('click', () => {
        currentProductPage += 1;
        paintProductTable(products);
    });
    paintProductTable(products);
}

function renderCategories(products) {
    setBreadcrumb('Kategori');
    const categoryCounts = categories.map((category) => ({
        category,
        count: products.filter((product) => product.technology_category === category).length,
    }));
    const categoryDescriptions = {
        AI: 'Kecerdasan buatan dan sistem cerdas.',
        'Machine Learning': 'Model yang belajar dari data.',
        IoT: 'Perangkat terhubung dan sensor pintar.',
        AIoT: 'Perpaduan kecerdasan buatan dan IoT.',
        Robotika: 'Robot, otomasi, dan sistem kendali.',
    };

    content.innerHTML = `
        ${pageHeading('PENGELOMPOKAN', 'Kategori Produk', 'Jelajahi produk berdasarkan bidang teknologi dan inovasi.')}
        <div class="category-summary"><div><strong>Ruang eksplorasi inovasi</strong><span>Kategori membantu menemukan produk dengan fokus teknologi yang sama.</span></div><strong class="summary-number">${categories.length}</strong></div>
        <section class="category-grid">
            ${categoryCounts.map(({ category, count }) => `<a class="category-card" href="/products?category=${encodeURIComponent(category)}"><div class="category-top"><span class="category-icon">${icons.categories}</span><span class="category-count">${count} produk</span></div><div><h2>${escapeHtml(category)}</h2><p>${escapeHtml(categoryDescriptions[category] || 'Produk dan inovasi dalam kategori ini.')}</p></div><div class="category-bottom"><span>Lihat produk</span>${icons.arrow}</div></a>`).join('')}
        </section>`;
}

function infoItem(label, value) {
    return `<div class="info-item"><span>${escapeHtml(label)}</span><strong>${escapeHtml(value || 'Belum diisi')}</strong></div>`;
}

function detailSection(title, icon, body, wide = false) {
    return `<section class="detail-card${wide ? ' wide' : ''}"><h2><span class="section-icon">${icons[icon]}</span>${escapeHtml(title)}</h2>${body}</section>`;
}

function renderDetail(product) {
    setBreadcrumb('Detail Produk');
    const stacks = product.tech_stack || {};
    const stackGroups = [
        ['Bahasa', stacks.languages || []],
        ['Framework', stacks.frameworks || []],
        ['Tools', stacks.tools || []],
    ].filter(([, values]) => values.length);
    const team = product.team_members || [];
    const components = product.hardware_components || [];
    const sourceLinks = product.source_links || [];
    const demoLinks = product.demo_links || [];
    const hakiDocument = product.documents?.haki;
    const teamBody = team.length
        ? `<div class="member-list">${team.map((member) => `<div class="member-item"><span class="avatar">${escapeHtml(initials(member.name))}</span>${escapeHtml(member.name)}</div>`).join('')}</div>`
        : '<p>Informasi tim belum diisi.</p>';
    const stackBody = stackGroups.length
        ? `<div class="info-list">${stackGroups.map(([label, values]) => `<div class="info-item"><span>${escapeHtml(label)}</span><div class="tag-list">${values.map((value) => `<span class="tech-tag">${escapeHtml(value)}</span>`).join('')}</div></div>`).join('')}</div>`
        : '<p>Tech stack belum diisi.</p>';
    const componentBody = components.length
        ? `<div class="component-list">${components.map((component) => `<div class="component-item"><strong>${escapeHtml(component.name)}</strong><p>${escapeHtml(component.description)}</p></div>`).join('')}</div>`
        : '<p>Aspek teknis belum diisi.</p>';
    const linksBody = [...sourceLinks.map((url) => ['Repositori', url]), ...demoLinks.map((url) => ['Demo', url])];
    const linksMarkup = linksBody.length
        ? `<div class="link-list">${linksBody.map(([label, url]) => `<a href="${escapeHtml(url)}" target="_blank" rel="noopener noreferrer">${escapeHtml(label)} · ${escapeHtml(url)}</a>`).join('')}</div>`
        : '<p>Belum ada tautan produk.</p>';
    const hakiFile = hakiDocument
        ? `<a class="document-link" href="/api/products/${product.id}/documents/haki" target="_blank" rel="noopener noreferrer">${icons.file} Lihat dokumen HAKI (${escapeHtml(hakiDocument.original_name)})</a>`
        : '';

    content.innerHTML = `
        <a class="detail-back" href="/products">${icons.back} Kembali ke Data Produk</a>
        <section class="detail-hero">
            <div class="detail-hero-top">
                <div class="product-cell">${productMonogram(product)}<span><strong>${escapeHtml(product.name)}</strong><small>${escapeHtml(product.technology_category)} · ${escapeHtml(product.product_form)}</small></span></div>
                <div class="detail-actions"><a class="button button-secondary" href="/products/${product.id}/edit">Edit Produk</a><button class="button button-danger" type="button" id="delete-product">Hapus</button></div>
            </div>
            <div class="detail-meta">
                <div class="meta-item"><span>Status pengembangan</span>${badge(product.development_status)}</div>
                <div class="meta-item"><span>Status HAKI</span>${badge(product.haki_status)}</div>
                <div class="meta-item"><span>Kepemilikan aset</span><strong>${escapeHtml(product.asset_ownership || 'Belum diisi')}</strong></div>
            </div>
        </section>
        <section class="detail-grid">
            ${detailSection('Identitas Produk', 'products', `<div class="info-list">${infoItem('ID produk', `RK-${String(product.id).padStart(4, '0')}`)}${infoItem('Nama produk', product.name)}${infoItem('Kategori', product.technology_category)}${infoItem('Bentuk produk', product.product_form)}${infoItem('Fungsi utama', product.main_function)}</div><p class="detail-description" style="margin-top:13px">${escapeHtml(product.description || 'Deskripsi belum diisi.')}</p>`)}
            ${detailSection('Proses Pengembangan', 'calendar', `<div class="info-list">${infoItem('Tanggal mulai pembuatan', formatDate(product.start_date))}${infoItem('Tanggal selesai pembuatan', formatDate(product.end_date))}${infoItem('Status saat ini', product.development_status)}</div><p style="margin-top:13px">${escapeHtml(product.development_process || 'Uraian proses pengembangan belum diisi.')}</p>`)}
            ${detailSection('Tim & Afiliasi', 'people', `<div class="info-list">${infoItem('Ketua / lead engineer', product.lead_engineer)}${infoItem('Penanggung jawab', product.person_in_charge)}${infoItem('Afiliasi', product.affiliation)}</div><div style="height:13px"></div>${teamBody}`)}
            ${detailSection('Tech Stack', 'code', stackBody)}
            ${detailSection('Aspek Teknis', 'products', componentBody)}
            ${detailSection('Legalitas & Kepemilikan', 'shield', `<div class="info-list">${infoItem('Status HAKI', product.haki_status)}${infoItem('Jenis HAKI', product.haki_type)}${infoItem('Nomor HAKI', product.haki_number)}${infoItem('Kepemilikan aset', product.asset_ownership)}${infoItem('Sumber pendanaan', product.funding_source)}</div>${hakiFile}`)}
            ${detailSection('Tautan Produk', 'file', linksMarkup, true)}
        </section>`;
    document.querySelector('#delete-product').addEventListener('click', async (event) => {
        if (!window.confirm(`Hapus produk "${product.name}"? Tindakan ini tidak dapat dibatalkan.`)) {
            return;
        }

        event.currentTarget.disabled = true;
        try {
            await api(`/api/products/${product.id}`, { method: 'DELETE' });
            window.location.assign('/products');
        } catch (error) {
            event.currentTarget.disabled = false;
            showToast(apiErrorMessage(error), true);
        }
    });
}

function selectField(name, label, options, value, required = false) {
    return `<div class="form-field"><label for="${name}">${escapeHtml(label)}${required ? ' <span aria-hidden="true">*</span>' : ''}</label><select class="field-control" id="${name}" name="${name}" ${required ? 'required' : ''}><option value="">Pilih ${escapeHtml(label.toLocaleLowerCase('id'))}</option>${options.map((option) => `<option value="${escapeHtml(option)}" ${option === value ? 'selected' : ''}>${escapeHtml(option)}</option>`).join('')}</select></div>`;
}

function inputField(name, label, value = '', type = 'text', options = {}) {
    const fullClass = options.full ? ' full' : '';
    const required = options.required ? 'required' : '';
    const maxLength = options.maxLength ? `maxlength="${options.maxLength}"` : '';
    const help = options.help ? `<div class="form-help">${escapeHtml(options.help)}</div>` : '';
    if (type === 'textarea') {
        return `<div class="form-field${fullClass}"><label for="${name}">${escapeHtml(label)}${options.optional ? ' <span class="optional">(opsional)</span>' : ''}</label><textarea class="field-control" id="${name}" name="${name}" placeholder="${escapeHtml(options.placeholder || '')}" ${required} ${maxLength}>${escapeHtml(value)}</textarea>${help}</div>`;
    }
    return `<div class="form-field${fullClass}"><label for="${name}">${escapeHtml(label)}${options.optional ? ' <span class="optional">(opsional)</span>' : ''}</label><input class="field-control${type === 'file' ? ' file-control' : ''}" id="${name}" name="${name}" type="${type}" value="${type === 'file' ? '' : escapeHtml(value)}" placeholder="${escapeHtml(options.placeholder || '')}" ${required} ${maxLength} ${type === 'file' ? 'accept="application/pdf,.pdf"' : ''}>${help}</div>`;
}

function textList(values) {
    return (values || []).join('\n');
}

function splitList(value) {
    return value.split(/[\n,]+/).map((part) => part.trim()).filter(Boolean);
}

function componentText(components) {
    return (components || []).map((component) => `${component.name} | ${component.description}`).join('\n');
}

function parseComponents(value) {
    return value.split('\n').map((line) => line.trim()).filter(Boolean).map((line) => {
        const separator = line.indexOf('|');
        if (separator < 0) {
            return { name: 'Aspek teknis', description: line };
        }
        return {
            name: line.slice(0, separator).trim(),
            description: line.slice(separator + 1).trim(),
        };
    });
}

function sectionForm(title, description, icon, fields) {
    return `<section class="form-section"><header class="form-section-heading"><span class="section-icon">${icons[icon]}</span><div><h2>${escapeHtml(title)}</h2><p>${escapeHtml(description)}</p></div></header><div class="form-grid">${fields}</div></section>`;
}

async function renderProductForm(id = null) {
    let product = null;
    if (id) {
        try {
            product = (await api(`/api/products/${id}`)).data;
        } catch (error) {
            content.innerHTML = errorState(error, '<a class="button button-secondary" href="/products">Kembali ke data produk</a>');
            return;
        }
    }

    const editing = Boolean(product);
    const title = editing ? 'Edit Produk' : 'Tambah Produk';
    setBreadcrumb(title);
    const teamMembers = textList((product?.team_members || []).map((member) => member.name));
    const stacks = product?.tech_stack || {};
    const fileName = product?.documents?.haki?.original_name;
    const existingDocument = fileName ? `<a class="document-link" href="/api/products/${product.id}/documents/haki" target="_blank" rel="noopener noreferrer">${icons.file} Dokumen saat ini: ${escapeHtml(fileName)}</a>` : '';
    const formHtml = `
        ${pageHeading(editing ? 'PERBARUI DATA' : 'PRODUK BARU', title, editing ? 'Perbarui identitas dan informasi pengembangan produk.' : 'Lengkapi informasi produk agar mudah ditelusuri dan dikelola.', `<a class="button button-secondary" href="${editing ? `/products/${id}` : '/products'}">${icons.back} Kembali</a>`)}
        <div class="form-wrap">
            <div class="form-error" id="form-error" role="alert"></div>
            <form id="product-form" novalidate>
                ${sectionForm('Identitas Produk', 'Informasi dasar dan cara kerja produk.', 'products', `
                    ${inputField('name', 'Nama produk', product?.name || '', 'text', { required: true, maxLength: 255 })}
                    ${selectField('technology_category', 'Kategori teknologi', categories, product?.technology_category || '', true)}
                    ${selectField('product_form', 'Bentuk produk', productForms, product?.product_form || '', true)}
                    ${inputField('description', 'Deskripsi produk', product?.description || '', 'textarea', { full: true, optional: true, maxLength: 20000 })}
                    ${inputField('main_function', 'Fungsi utama', product?.main_function || '', 'textarea', { full: true, optional: true, maxLength: 20000 })}
                    ${inputField('how_it_works', 'Cara kerja produk', product?.how_it_works || '', 'textarea', { full: true, optional: true, maxLength: 20000 })}
                `)}
                ${sectionForm('Pengembangan & Tim', 'Catat jadwal pembuatan, proses, tim, dan afiliasi.', 'calendar', `
                    ${selectField('development_status', 'Status pengembangan', developmentStatuses, product?.development_status || '', true)}
                    ${inputField('start_date', 'Tanggal mulai pembuatan', product?.start_date || '', 'date', { optional: true })}
                    ${inputField('end_date', 'Tanggal selesai pembuatan', product?.end_date || '', 'date', { optional: true })}
                    ${inputField('development_process', 'Uraian proses pengembangan', product?.development_process || '', 'textarea', { full: true, optional: true, maxLength: 20000, placeholder: 'Ceritakan tahapan, metode, atau progres pengembangan produk' })}
                    ${inputField('lead_engineer', 'Ketua / lead engineer', product?.lead_engineer || '', 'text', { optional: true, maxLength: 255 })}
                    ${inputField('person_in_charge', 'Penanggung jawab', product?.person_in_charge || '', 'text', { optional: true, maxLength: 255 })}
                    ${inputField('affiliation', 'Afiliasi', product?.affiliation || '', 'text', { optional: true, maxLength: 255, placeholder: 'Contoh: Kampus, laboratorium, atau mitra' })}
                    ${inputField('team_members', 'Tim pengembangan', teamMembers, 'textarea', { full: true, optional: true, placeholder: 'Satu nama anggota per baris' })}
                `)}
                ${sectionForm('Tech Stack & Aspek Teknis', 'Teknologi, perangkat, serta catatan teknis produk.', 'code', `
                    ${inputField('languages', 'Bahasa pemrograman', textList(stacks.languages), 'textarea', { optional: true, placeholder: 'Contoh: Python, JavaScript' })}
                    ${inputField('frameworks', 'Framework', textList(stacks.frameworks), 'textarea', { optional: true, placeholder: 'Contoh: Laravel, React' })}
                    ${inputField('tools', 'Tools', textList(stacks.tools), 'textarea', { optional: true, placeholder: 'Contoh: Git, Figma' })}
                    ${inputField('technical_aspects', 'Aspek teknis / komponen', componentText(product?.hardware_components), 'textarea', { full: true, optional: true, placeholder: 'Satu komponen per baris: Nama komponen | fungsi atau spesifikasi' })}
                `)}
                ${sectionForm('Legalitas & Kepemilikan', 'Status HAKI dan kepemilikan aset produk.', 'shield', `
                    ${selectField('haki_status', 'Status HAKI', hakiStatuses, product?.haki_status || '', true)}
                    ${inputField('haki_type', 'Jenis HAKI', product?.haki_type || '', 'text', { optional: true, maxLength: 255, placeholder: 'Contoh: Hak Cipta, Paten' })}
                    ${inputField('haki_number', 'Nomor HAKI', product?.haki_number || '', 'text', { optional: true, maxLength: 255 })}
                    ${selectField('asset_ownership', 'Kepemilikan aset', ownershipTypes, product?.asset_ownership || '')}
                    ${selectField('funding_source', 'Sumber pendanaan', fundingSources, product?.funding_source || '')}
                    ${inputField('haki_file', 'Dokumen HAKI (PDF)', '', 'file', { optional: true, help: 'Opsional, maksimal 10 MB.' })}
                    <div class="form-field full">${existingDocument}</div>
                `)}
                ${sectionForm('Tautan Produk', 'Repositori sumber dan tautan demo produk.', 'file', `
                    ${inputField('source_links', 'Tautan repositori / sumber', textList(product?.source_links), 'textarea', { optional: true, placeholder: 'Satu URL per baris' })}
                    ${inputField('demo_links', 'Tautan demo', textList(product?.demo_links), 'textarea', { optional: true, placeholder: 'Satu URL per baris' })}
                `)}
                <div class="form-actions"><a class="button button-secondary" href="${editing ? `/products/${id}` : '/products'}">Batal</a><button class="button button-primary" type="submit">${editing ? 'Simpan Perubahan' : 'Simpan Produk'}</button></div>
            </form>
        </div>`;
    content.innerHTML = formHtml;
    document.querySelector('#product-form').addEventListener('submit', (event) => saveProduct(event, id));
}

function appendFormValue(formData, key, value) {
    if (Array.isArray(value)) {
        value.forEach((item, index) => appendFormValue(formData, `${key}[${index}]`, item));
        return;
    }
    if (value && typeof value === 'object') {
        Object.entries(value).forEach(([childKey, childValue]) => appendFormValue(formData, `${key}[${childKey}]`, childValue));
        return;
    }
    formData.append(key, value ?? '');
}

async function saveProduct(event, id) {
    event.preventDefault();
    const form = event.currentTarget;
    const submitButton = form.querySelector('button[type="submit"]');
    const errorBox = document.querySelector('#form-error');
    const entries = Object.fromEntries(new FormData(form).entries());
    const file = entries.haki_file;
    const payload = {
        name: entries.name.trim(),
        technology_category: entries.technology_category,
        product_form: entries.product_form,
        description: entries.description || null,
        main_function: entries.main_function || null,
        how_it_works: entries.how_it_works || null,
        development_status: entries.development_status,
        development_process: entries.development_process || null,
        start_date: entries.start_date || null,
        end_date: entries.end_date || null,
        lead_engineer: entries.lead_engineer || null,
        person_in_charge: entries.person_in_charge || null,
        affiliation: entries.affiliation || null,
        team_members: splitList(entries.team_members).map((name) => ({ name })),
        tech_stack: {
            languages: splitList(entries.languages),
            frameworks: splitList(entries.frameworks),
            tools: splitList(entries.tools),
        },
        hardware_components: parseComponents(entries.technical_aspects),
        haki_status: entries.haki_status,
        haki_type: entries.haki_type || null,
        haki_number: entries.haki_number || null,
        asset_ownership: entries.asset_ownership || null,
        funding_source: entries.funding_source || null,
        source_links: splitList(entries.source_links),
        demo_links: splitList(entries.demo_links),
    };
    submitButton.disabled = true;
    submitButton.textContent = 'Menyimpan...';
    errorBox.classList.remove('visible');

    try {
        let body = payload;
        let headers = { Accept: 'application/json', 'Content-Type': 'application/json' };
        if (file instanceof File && file.size > 0) {
            body = new FormData();
            Object.entries(payload).forEach(([key, value]) => appendFormValue(body, key, value));
            body.append('haki_file', file);
            headers = { Accept: 'application/json' };
        }
        const result = await api(id ? `/api/products/${id}` : '/api/products', {
            method: id ? 'PUT' : 'POST',
            headers,
            body: body instanceof FormData ? body : JSON.stringify(body),
        });
        window.location.assign(`/products/${result.data.id}`);
    } catch (error) {
        errorBox.textContent = apiErrorMessage(error);
        errorBox.classList.add('visible');
        submitButton.disabled = false;
        submitButton.textContent = id ? 'Simpan Perubahan' : 'Simpan Produk';
        errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function initializeTheme() {
    const savedTheme = window.localStorage.getItem('ruang-karya-theme');
    const theme = savedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    document.documentElement.dataset.theme = theme;
    document.querySelector('#theme-toggle').setAttribute('aria-label', theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
    document.querySelector('#theme-toggle').addEventListener('click', () => {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = nextTheme;
        window.localStorage.setItem('ruang-karya-theme', nextTheme);
        document.querySelector('#theme-toggle').setAttribute('aria-label', nextTheme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
    });
}

function initializeNavigation() {
    const activeNav = page === 'product-detail' || page === 'products' ? 'products' : page;
    document.querySelectorAll('[data-nav]').forEach((link) => {
        if (link.dataset.nav === activeNav) {
            link.classList.add('active');
            link.setAttribute('aria-current', 'page');
        }
    });
    document.querySelector('#menu-toggle').addEventListener('click', () => {
        document.querySelector('#sidebar').classList.toggle('open');
    });
    document.querySelectorAll('.main-nav a').forEach((link) => {
        link.addEventListener('click', () => document.querySelector('#sidebar').classList.remove('open'));
    });
    document.querySelector('#today-label').textContent = new Intl.DateTimeFormat('id-ID', {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(new Date());
}

async function initializePage() {
    initializeTheme();
    initializeNavigation();
    if (mode === 'create') {
        await renderProductForm();
        return;
    }
    if (mode === 'edit') {
        await renderProductForm(productId);
        return;
    }
    if (page === 'product-detail') {
        try {
            const product = (await api(`/api/products/${productId}`)).data;
            renderDetail(product);
        } catch (error) {
            setBreadcrumb('Detail Produk');
            content.innerHTML = errorState(error, '<a class="button button-secondary" href="/products">Kembali ke data produk</a>');
        }
        return;
    }

    try {
        allProducts = await fetchAllProducts();
        if (page === 'dashboard') {
            renderDashboard(allProducts);
        } else if (page === 'categories') {
            renderCategories(allProducts);
        } else {
            renderProducts(allProducts);
        }
    } catch (error) {
        content.innerHTML = errorState(error, '<button class="button button-secondary" type="button" onclick="window.location.reload()">Coba lagi</button>');
    }
}

initializePage();

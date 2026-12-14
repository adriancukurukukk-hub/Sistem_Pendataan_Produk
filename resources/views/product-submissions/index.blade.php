@extends('layouts.app')

@section('title', 'Pengajuan Produk')
@section('heading', 'Pengajuan Produk')
@section('page-class', 'page-product-submissions')

@php($statusLabels = ['waiting_review' => 'Pending', 'under_review' => 'Under Review', 'testing' => 'Dalam Pengujian', 'needs_changes' => 'Revision Required', 'approved' => 'Approved', 'rejected' => 'Rejected'])

@section('content')
<section class="finance-intro">
  <div><span class="finance-eyebrow">AI CENTER UCIC</span><h1>Pengajuan Produk</h1><p>{{ auth()->user()->isAdministrator() ? 'Tinjau, uji, dan teruskan produk yang diajukan oleh pengguna.' : 'Ajukan produk dan pantau pemeriksaan serta catatan Administrator.' }}</p></div>
  @unless(auth()->user()->isAdministrator())<a class="btn btn-yellow" href="{{ route('pages.product-submissions.create') }}">+ Ajukan Produk</a>@endunless
</section>

@foreach($notifications as $notification)
  <a class="submission-notification" href="{{ $notification->data['url'] }}"><strong>{{ $notification->data['product_name'] }}</strong><span>{{ $notification->data['message'] }}</span></a>
@endforeach

@if(auth()->user()->isAdministrator())
<section class="submission-stats">
  @php($reviewCount = ($statistics['under_review'] ?? 0) + ($statistics['testing'] ?? 0))
  @foreach(['all' => 'Total Pengajuan', 'waiting_review' => 'Pending', 'under_review' => 'Under Review', 'needs_changes' => 'Revision Required', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
    <div class="card"><span>{{ $label }}</span><strong>{{ match($key) { 'all' => $totalSubmissions, 'under_review' => $reviewCount, default => $statistics[$key] ?? 0 } }}</strong></div>
  @endforeach
</section>
@endif

<section class="card submission-list-card">
  <div class="submission-heading"><div><h2>{{ auth()->user()->isAdministrator() ? 'Daftar Pengajuan' : 'Pengajuan Saya' }}</h2><p>{{ auth()->user()->isAdministrator() ? 'Daftar pengajuan dari seluruh User.' : 'Riwayat dan status pengajuan produk milik Anda.' }}</p></div>@if(auth()->user()->isAdministrator())<details class="submission-export-menu"><summary>Ekspor laporan <span aria-hidden="true">⌄</span></summary><div class="submission-export-options"><a class="btn btn-light" href="{{ route('product-submissions.export', ['format' => 'xlsx'] + request()->query()) }}">Unduh Excel</a><a class="btn btn-light" href="{{ route('product-submissions.export', ['format' => 'pdf'] + request()->query()) }}">Unduh PDF</a><a class="btn btn-light" target="_blank" rel="noopener" href="{{ route('product-submissions.export', ['format' => 'print'] + request()->query()) }}">Cetak daftar</a></div></details>@endif</div>
  <form method="GET" class="filters submission-filters">
    <div class="submission-filter-main">
      <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama produk{{ auth()->user()->isAdministrator() ? ', nomor, atau pengaju' : '' }}">
      <select name="status"><option value="">Semua Status</option>@foreach(\App\Models\ProductSubmission::STATUSES as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ $statusLabels[$status] }}</option>@endforeach</select>
    </div>
    @if(auth()->user()->isAdministrator())
      <details class="submission-advanced-filter" @if(request()->filled('category') || request()->filled('user_id') || request()->filled('product_form') || request()->filled('development_status') || request()->filled('from') || request()->filled('to') || request()->filled('sort') || request()->filled('direction')) open @endif>
        <summary>Filter lanjutan</summary>
        <div class="submission-advanced-fields">
      <select name="category"><option value="">Semua Kategori</option>@foreach($categories as $category)<option value="{{ $category->name }}" @selected(request('category') === $category->name)>{{ $category->name }}</option>@endforeach</select>
      <select name="user_id"><option value="">Semua Pengaju</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>@endforeach</select>
      <select name="product_form"><option value="">Semua Bentuk</option>@foreach(\App\Models\Product::PRODUCT_FORMS as $form)<option @selected(request('product_form') === $form)>{{ $form }}</option>@endforeach</select>
      <select name="development_status"><option value="">Semua Status Pengembangan</option>@foreach(\App\Models\Product::DEVELOPMENT_STATUSES as $status)<option @selected(request('development_status') === $status)>{{ $status }}</option>@endforeach</select>
      <label class="submission-date-filter">Dari tanggal<input type="date" name="from" value="{{ request('from') }}"></label>
      <label class="submission-date-filter">Sampai tanggal<input type="date" name="to" value="{{ request('to') }}"></label>
      <select name="sort" aria-label="Urutkan berdasarkan"><option value="created_at" @selected(request('sort', 'created_at') === 'created_at')>Tanggal pengajuan</option><option value="name" @selected(request('sort') === 'name')>Nama produk</option><option value="status" @selected(request('sort') === 'status')>Status</option><option value="number" @selected(request('sort') === 'number')>Nomor pengajuan</option></select>
      <select name="direction" aria-label="Urutan"><option value="desc" @selected(request('direction', 'desc') === 'desc')>Terbaru / Z–A</option><option value="asc" @selected(request('direction') === 'asc')>Terlama / A–Z</option></select>
        </div>
      </details>
    @endif
    <div class="submission-filter-actions"><a class="btn btn-light" href="{{ route('pages.product-submissions') }}">Reset</a></div>
  </form>
  <div class="table-wrapper">
    <table>
      <thead><tr><th>No.</th><th>Produk</th>@if(auth()->user()->isAdministrator())<th>Pengaju</th>@endif<th>Kategori / Bentuk</th><th>Status pengembangan</th><th>Tanggal</th><th>Status pengajuan</th><th>Aksi</th></tr></thead>
      <tbody>
      @forelse($submissions as $submission)
        <tr>
          <td>{{ $submission->number }}</td>
          <td><div class="submission-product-cell">@if($submission->image_path)<img src="{{ route('product-submissions.file', [$submission, 'image']) }}" alt="">@endif<strong>{{ $submission->name }}</strong></div></td>
          @if(auth()->user()->isAdministrator())<td>{{ $submission->user?->name }}</td>@endif
          <td>{{ $submission->technology_category }}<small>{{ $submission->product_form }}</small></td>
          <td>{{ $submission->development_status }}</td><td>{{ $submission->created_at?->format('d/m/Y H:i') }}</td>
          <td><span class="submission-status status-{{ $submission->status }}">{{ $statusLabels[$submission->status] }}</span></td>
          <td><a class="btn btn-light" href="{{ route('pages.product-submissions.show', $submission) }}">Lihat Detail</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="submission-empty">{{ auth()->user()->isAdministrator() ? 'Belum ada pengajuan produk.' : 'Anda belum memiliki pengajuan produk.' }}</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  {{ $submissions->links() }}
</section>
@endsection

@push('styles')
<style>
.submission-report-actions{display:flex;gap:8px;flex-wrap:wrap}.submission-date-filter{display:grid;gap:4px;color:var(--muted);font-size:11px;font-weight:700}.submission-date-filter input{min-height:40px;padding:8px 10px;border:1px solid var(--border);border-radius:8px;color:var(--text);background:#fff;font:inherit}.submission-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(135px,1fr));gap:12px;margin-bottom:18px}.submission-stats .card{display:grid;gap:8px;padding:16px}.submission-stats span,.submission-heading p{color:var(--muted);font-size:12px}.submission-stats strong{color:var(--primary);font-size:25px}.submission-list-card{border-top:4px solid var(--yellow)}.submission-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}.submission-heading h2{font-size:20px}.submission-heading p{margin-top:5px}.submission-filters input{flex:1;min-width:180px;padding:10px 12px;border:1px solid var(--border);border-radius:8px}.submission-product-cell{display:flex;align-items:center;gap:10px;min-width:170px}.submission-product-cell img{width:42px;height:42px;object-fit:cover;border-radius:8px}.submission-product-cell small,td small{display:block;color:var(--muted);margin-top:4px}.submission-status{display:inline-flex;padding:5px 9px;border-radius:999px;background:#edf3fb;color:#245994;font-size:11px;font-weight:700;white-space:nowrap}.status-under_review,.status-testing{background:#eaf1fb;color:#245994}.status-needs_changes{background:#fff4d6;color:#855c00}.status-waiting_review{background:#eef2f6;color:#52677e}.status-approved{background:#e2f7ed;color:#167044}.status-rejected{background:#fde9e7;color:#a33226}.submission-empty{text-align:center;padding:32px!important;color:var(--muted)}.submission-notification{display:grid;gap:4px;margin-bottom:9px;padding:12px 15px;border:1px solid #c9d9ee;border-radius:10px;background:#f2f7fd;color:var(--text);text-decoration:none}.submission-notification span{font-size:12px;color:var(--muted)}html[data-theme="dark"] .submission-notification{background:#14263b;border-color:#263b52}html[data-theme="dark"] .submission-date-filter input{background:#0b1524;border-color:#2b415a;color:#eaf6ff}html[data-theme="dark"] .status-waiting_review{background:#1b2939;color:#b0c2d5}html[data-theme="dark"] .status-under_review,html[data-theme="dark"] .status-testing{background:#14263b;color:#72eaff}
@media(max-width:700px){.submission-heading{align-items:stretch;flex-direction:column}.submission-report-actions .btn{flex:1}.submission-filters>.btn,.submission-filters>a.btn{flex:1}.submission-date-filter{flex:1;min-width:140px}}
.submission-export-menu{position:relative;flex:none}
.submission-export-menu>summary,.submission-advanced-filter>summary{display:flex;align-items:center;justify-content:center;gap:8px;min-height:40px;padding:9px 13px;border:1px solid var(--border);border-radius:9px;background:#f2f6fa;color:#345879;font-size:12px;font-weight:700;cursor:pointer;list-style:none}
.submission-export-menu>summary::-webkit-details-marker,.submission-advanced-filter>summary::-webkit-details-marker{display:none}
.submission-export-menu[open]>summary,.submission-advanced-filter[open]>summary{border-color:#b9cee3;background:#eaf1f8}
.submission-export-options{position:absolute;top:calc(100% + 7px);right:0;z-index:5;display:grid;min-width:165px;gap:5px;padding:7px;border:1px solid var(--border);border-radius:11px;background:#fff;box-shadow:0 12px 28px rgba(20,52,84,.13)}
.submission-export-options .btn{justify-content:flex-start;min-height:36px;padding:8px 10px}
.submission-filter-main{display:grid;grid-template-columns:minmax(220px,1fr) minmax(170px,.45fr);gap:9px;flex:1 1 420px;min-width:0}
.submission-advanced-filter{position:relative;flex:none}
.submission-advanced-fields{position:absolute;top:calc(100% + 7px);left:0;z-index:5;display:grid;grid-template-columns:repeat(2,minmax(180px,1fr));gap:9px;width:min(640px,calc(100vw - 48px));padding:13px;border:1px solid var(--border);border-radius:12px;background:#fff;box-shadow:0 14px 32px rgba(20,52,84,.14)}
.submission-advanced-fields select,.submission-date-filter{min-width:0;width:100%}
.submission-advanced-filter[open]>summary{box-shadow:0 0 0 3px rgba(33,92,168,.1)}
.submission-filter-actions{display:flex;gap:8px;flex-wrap:wrap}
.submission-filter-actions .btn{min-height:40px}
@media(max-width:700px){.submission-export-menu>summary{width:100%}.submission-export-options{position:static;min-width:0;margin-top:7px;box-shadow:none}.submission-filter-main{grid-template-columns:1fr;flex-basis:100%}.submission-advanced-filter{flex:1 1 100%}.submission-advanced-filter>summary{width:100%}.submission-advanced-fields{position:static;width:100%;grid-template-columns:1fr;margin-top:7px;box-shadow:none}.submission-filter-actions{width:100%}.submission-filter-actions .btn{flex:1}}
</style>
@endpush

@push('scripts')
<script>
document.querySelectorAll('.submission-filters').forEach((form) => {
  form.querySelectorAll('select, input[type="date"]').forEach((field) => {
    field.addEventListener('change', () => form.requestSubmit());
  });

  form.querySelector('input[type="search"]')?.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
      event.preventDefault();
      form.requestSubmit();
    }
  });
});
</script>
@endpush

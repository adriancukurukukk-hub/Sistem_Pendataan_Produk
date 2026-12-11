@extends('layouts.app')

@section('title', 'Pengajuan Produk')
@section('heading', 'Pengajuan Produk')
@section('page-class', 'page-product-submissions')

@php($statusLabels = ['waiting_review' => 'Menunggu Pemeriksaan', 'under_review' => 'Sedang Ditinjau', 'testing' => 'Dalam Pengujian', 'needs_changes' => 'Perlu Perbaikan', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'])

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
  @foreach(['all' => 'Total Pengajuan', 'waiting_review' => 'Menunggu Pemeriksaan', 'under_review' => 'Sedang Ditinjau', 'testing' => 'Dalam Pengujian', 'needs_changes' => 'Perlu Perbaikan', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $key => $label)
    <div class="card"><span>{{ $label }}</span><strong>{{ $key === 'all' ? $totalSubmissions : ($statistics[$key] ?? 0) }}</strong></div>
  @endforeach
</section>
@endif

<section class="card submission-list-card">
  <div class="submission-heading"><div><h2>{{ auth()->user()->isAdministrator() ? 'Daftar Pengajuan' : 'Pengajuan Saya' }}</h2><p>{{ auth()->user()->isAdministrator() ? 'Daftar pengajuan dari seluruh User.' : 'Riwayat dan status pengajuan produk milik Anda.' }}</p></div></div>
  <form method="GET" class="filters submission-filters">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama produk{{ auth()->user()->isAdministrator() ? ' atau pengaju' : '' }}">
    <select name="status"><option value="">Semua Status</option>@foreach(\App\Models\ProductSubmission::STATUSES as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ $statusLabels[$status] }}</option>@endforeach</select>
    @if(auth()->user()->isAdministrator())
      <select name="category"><option value="">Semua Kategori</option>@foreach($categories as $category)<option value="{{ $category->name }}" @selected(request('category') === $category->name)>{{ $category->name }}</option>@endforeach</select>
      <select name="product_form"><option value="">Semua Bentuk</option>@foreach(\App\Models\Product::PRODUCT_FORMS as $form)<option @selected(request('product_form') === $form)>{{ $form }}</option>@endforeach</select>
      <select name="development_status"><option value="">Semua Status Pengembangan</option>@foreach(\App\Models\Product::DEVELOPMENT_STATUSES as $status)<option @selected(request('development_status') === $status)>{{ $status }}</option>@endforeach</select>
    @endif
    <button class="btn btn-light" type="submit">Terapkan</button>
    <a class="btn btn-light" href="{{ route('pages.product-submissions') }}">Bersihkan</a>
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
.submission-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(135px,1fr));gap:12px;margin-bottom:18px}.submission-stats .card{display:grid;gap:8px;padding:16px}.submission-stats span,.submission-heading p{color:var(--muted);font-size:12px}.submission-stats strong{color:var(--primary);font-size:25px}.submission-list-card{border-top:4px solid var(--yellow)}.submission-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}.submission-heading h2{font-size:20px}.submission-heading p{margin-top:5px}.submission-filters input{flex:1;min-width:180px;padding:10px 12px;border:1px solid var(--border);border-radius:8px}.submission-product-cell{display:flex;align-items:center;gap:10px;min-width:170px}.submission-product-cell img{width:42px;height:42px;object-fit:cover;border-radius:8px}.submission-product-cell small,td small{display:block;color:var(--muted);margin-top:4px}.submission-status{display:inline-flex;padding:5px 9px;border-radius:999px;background:#edf3fb;color:#245994;font-size:11px;font-weight:700;white-space:nowrap}.status-needs_changes{background:#fff4d6;color:#855c00}.status-approved{background:#e2f7ed;color:#167044}.status-rejected{background:#fde9e7;color:#a33226}.submission-empty{text-align:center;padding:32px!important;color:var(--muted)}.submission-notification{display:grid;gap:4px;margin-bottom:9px;padding:12px 15px;border:1px solid #c9d9ee;border-radius:10px;background:#f2f7fd;color:var(--text);text-decoration:none}.submission-notification span{font-size:12px;color:var(--muted)}
</style>
@endpush

@extends('layouts.app')

@section('title', 'Audit Produk')
@section('heading', 'Audit Produk')
@section('page-class', 'page-admin-activities')

@section('content')
<section class="card admin-activity-card">
  <div class="content-header"><div><h3>Riwayat Aktivitas Produk</h3><p>Catatan perubahan produk tersimpan sebagai log baca-saja.</p></div></div>
  <form method="GET" class="filters"><select name="event" aria-label="Filter jenis aktivitas"><option value="">Semua Aktivitas</option><option value="created" @selected(request('event') === 'created')>Produk dibuat</option><option value="updated" @selected(request('event') === 'updated')>Produk diperbarui</option><option value="soft_deleted" @selected(request('event') === 'soft_deleted')>Produk diarsipkan</option><option value="created_from_submission" @selected(request('event') === 'created_from_submission')>Dari pengajuan</option></select><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-light" href="{{ route('admin.activities.index') }}">Bersihkan</a></form>
  <div class="table-wrapper admin-activity-table-wrap"><table class="admin-activity-table"><thead><tr><th>Waktu</th><th>Aktivitas</th><th>Produk</th><th>Admin</th><th>Perubahan</th></tr></thead><tbody>
    @forelse($activities as $activity)
      <tr><td>{{ $activity->created_at?->format('d/m/Y H:i:s') }}</td><td><span class="admin-activity-event">{{ match($activity->event) { 'created' => 'Produk dibuat', 'updated' => 'Produk diperbarui', 'soft_deleted' => 'Produk diarsipkan', 'created_from_submission' => 'Produk dari pengajuan', default => \Illuminate\Support\Str::headline($activity->event) } }}</span></td><td>{{ $activity->product?->name ?? 'Produk dihapus permanen' }}</td><td>{{ $activity->actor_name }}</td><td><details class="admin-activity-diff"><summary>Lihat perubahan</summary><div><strong>Sebelum</strong><pre>{{ json_encode($activity->before ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre><strong>Sesudah</strong><pre>{{ json_encode($activity->after ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></div></details></td></tr>
    @empty
      <tr><td colspan="5" class="empty">Belum ada aktivitas produk yang tercatat.</td></tr>
    @endforelse
  </tbody></table></div>
  {{ $activities->links() }}
</section>
@endsection

@push('styles')
<style>
.admin-activity-card{border-top:4px solid var(--yellow)}.admin-activity-table{min-width:920px}.admin-activity-event{display:inline-flex;padding:5px 9px;border-radius:999px;background:var(--tint);color:var(--primary);font-size:11px;font-weight:700;white-space:nowrap}.admin-activity-diff{min-width:145px}.admin-activity-diff summary{color:var(--primary);font-size:12px;font-weight:700;cursor:pointer}.admin-activity-diff>div{position:relative;z-index:2;min-width:280px;max-width:460px;margin-top:8px;padding:11px;border:1px solid var(--border);border-radius:10px;background:#fff;box-shadow:0 8px 22px rgba(16,40,80,.12)}.admin-activity-diff pre{max-height:180px;overflow:auto;margin:5px 0 10px;color:var(--muted);font:11px/1.5 ui-monospace,monospace;white-space:pre-wrap;overflow-wrap:anywhere}.admin-activity-diff strong{font-size:11px}
html[data-theme="dark"] .admin-activity-diff>div{background:#0f1b2b;border-color:#263b52}html[data-theme="dark"] .admin-activity-event{background:#14263b;color:#72eaff}
</style>
@endpush

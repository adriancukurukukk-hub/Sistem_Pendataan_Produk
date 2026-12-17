@extends('layouts.app')

@section('title', 'Pengajuan Produk')
@section('heading', 'Pengajuan Produk')
@section('page-class', 'page-admin-proposals')

@section('content')
<style>
.proposal-admin{display:grid;gap:20px}.proposal-admin-head p{color:var(--muted);margin-top:6px}.proposal-admin-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}.proposal-stat,.proposal-table-card{background:#fff;border:1px solid var(--border);border-radius:16px;padding:18px;box-shadow:0 8px 24px rgba(20,55,95,.06)}.proposal-stat{position:relative;overflow:hidden}.proposal-stat::after{content:"";position:absolute;right:-19px;bottom:-27px;width:75px;height:75px;border-radius:50%;background:#eaf1fb}.proposal-stat span{position:relative;z-index:1;display:block;color:var(--muted);font-size:12px}.proposal-stat strong{position:relative;z-index:1;display:block;color:var(--primary);font-size:27px;margin-top:9px}.proposal-table-card{padding:18px}.proposal-admin-filters{display:grid;grid-template-columns:minmax(240px,1.6fr) minmax(160px,1fr) auto;align-items:center;gap:10px;margin:14px 0 17px}.proposal-admin-filters input{width:100%;min-width:0;min-height:43px;padding:10px 12px;border:1px solid var(--border);border-radius:10px;color:var(--text);background:#fff}.proposal-admin-filters input:focus{outline:0;border-color:var(--primary);box-shadow:0 0 0 3px rgba(33,92,168,.12)}.proposal-status-toggles{display:flex;align-items:center;gap:7px;overflow-x:auto;padding:3px 1px 7px;scrollbar-width:none}.proposal-status-toggles::-webkit-scrollbar{display:none}.proposal-status-toggle{display:inline-flex;align-items:center;gap:7px;flex:none;min-height:35px;padding:7px 11px;border:1px solid #dce5ef;border-radius:999px;background:#f7f9fc;color:#52647b;font-size:11px;font-weight:700;text-decoration:none;white-space:nowrap;transition:background .18s ease,border-color .18s ease,color .18s ease,transform .18s ease,box-shadow .18s ease}.proposal-status-toggle:hover{transform:translateY(-1px);border-color:#9bb8d6;background:#edf4fb;color:#174f7f}.proposal-status-toggle[aria-current="page"]{border-color:var(--primary);background:var(--primary);color:#fff;box-shadow:0 5px 12px rgba(33,92,168,.2)}.proposal-status-toggle span{font-size:10px;opacity:.76;font-variant-numeric:tabular-nums}.proposal-admin-table{width:100%;border-collapse:separate;border-spacing:0;min-width:920px}.proposal-admin-table th,.proposal-admin-table td{padding:14px 12px;text-align:left;border-bottom:1px solid var(--border);font-size:13px;vertical-align:middle}.proposal-admin-table th{background:#f4f7fb;color:#5d6e86;font-size:10px;text-transform:uppercase;letter-spacing:.06em}.proposal-admin-table th:first-child{border-radius:9px 0 0 0}.proposal-admin-table th:last-child{border-radius:0 9px 0 0}.proposal-admin-table td small{display:block;color:var(--muted);margin-top:4px;line-height:1.45}.proposal-admin-table a{color:var(--primary);font-weight:700;text-decoration:none}.proposal-manage-link{display:inline-flex;align-items:center;justify-content:center;padding:8px 11px;border-radius:9px;background:#eaf1fb;white-space:nowrap}.proposal-manage-link:hover{background:#dce9fa}.proposal-status{display:inline-block;padding:6px 10px;border-radius:20px;background:#eaf1fb;color:var(--primary);font-size:11px;font-weight:700;white-space:nowrap}.proposal-status.rejected{background:#fff0ee;color:#b42318}.proposal-status.accepted{background:#e9f8ef;color:#16834a}.proposal-table-scroll{overflow:auto;border:1px solid var(--border);border-radius:10px}.proposal-flash{padding:12px 15px;border-radius:10px;background:#e9f8ef;color:#126c3e}.proposal-pagination{margin-top:15px}@media(max-width:1000px){.proposal-admin-filters{grid-template-columns:repeat(2,minmax(0,1fr))}.proposal-admin-filters input[type=search]{grid-column:1/-1}}@media(max-width:800px){.proposal-admin-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:520px){.proposal-admin-filters,.proposal-admin-stats{grid-template-columns:1fr}.proposal-admin-filters input[type=search]{grid-column:auto}.proposal-table-card{padding:12px}}
</style>
<div class="proposal-admin">
  <div class="proposal-admin-head"><p>Periksa status pengajuan dan kelola tindak lanjutnya dari satu halaman.</p></div>
  @if(session('success'))<div class="proposal-flash">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="proposal-flash" style="background:#fff0ee;color:#a93226">{{ $errors->first() }}</div>@endif
  <div class="proposal-admin-stats">
    <div class="proposal-stat"><span>Total pengajuan</span><strong>{{ $summary['total'] }}</strong></div>
    <div class="proposal-stat"><span>Menunggu pemeriksaan</span><strong>{{ $summary['pending'] }}</strong></div>
    <div class="proposal-stat"><span>Diterima</span><strong>{{ $summary['accepted'] }}</strong></div>
    <div class="proposal-stat"><span>Ditolak</span><strong>{{ $summary['rejected'] }}</strong></div>
  </div>
  <section class="proposal-table-card">
    <div class="proposal-status-toggles" role="group" aria-label="Filter status pengajuan">
      @foreach(['' => ['Semua', $summary['pending'] + $summary['under_review'] + $summary['revision_requested'] + $summary['accepted'] + $summary['rejected']], 'pending' => ['Menunggu', $summary['pending']], 'under_review' => ['Diperiksa', $summary['under_review']], 'revision_requested' => ['Perlu revisi', $summary['revision_requested']], 'accepted' => ['Diterima', $summary['accepted']], 'rejected' => ['Ditolak', $summary['rejected']]] as $statusKey => [$statusLabel, $statusCount])
        @php
          $isStatusActive = request('status', '') === $statusKey;
          $statusQuery = request()->except(['status', 'page']);
          if ($statusKey !== '' && ! $isStatusActive) {
              $statusQuery['status'] = $statusKey;
          }
        @endphp
        <a class="proposal-status-toggle" href="{{ route('admin.proposals.index', $statusQuery) }}" @if($isStatusActive) aria-current="page" @endif>{{ $statusLabel }} <span>{{ number_format($statusCount) }}</span></a>
      @endforeach
    </div>
    <form method="GET" action="{{ route('admin.proposals.index') }}" class="proposal-admin-filters">
      <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari pengaju, email, telepon, atau produk">
      <input type="month" name="month" value="{{ request('month') }}" aria-label="Filter bulan pengajuan">
      <input type="hidden" name="status" value="{{ request('status') }}">
      <a class="btn btn-light" href="{{ route('admin.proposals.index') }}">Bersihkan</a>
    </form>
    <div class="proposal-table-scroll"><table class="proposal-admin-table"><thead><tr><th>Pengaju / kontak</th><th>Produk</th><th>Periode</th><th>Anggaran</th><th>Status</th><th>Email hasil</th><th>Aksi</th></tr></thead><tbody>
      @forelse($proposals as $proposal)
        <tr><td><strong>{{ $proposal->name }}</strong><small>{{ $proposal->email }}</small><small>{{ $proposal->phone ?: 'Telepon belum tersedia' }}</small></td><td><strong>{{ $proposal->product_name }}</strong><small>Dikirim {{ $proposal->created_at->format('d/m/Y H:i') }}</small></td><td>{{ $proposal->period?->month ?: '—' }}<small>Slot {{ $proposal->slot ?: '—' }} / {{ $proposal->period?->is_unlimited ? 'Tidak terbatas' : ($proposal->period?->quota ?? 3) }}</small></td><td>Diminta: Rp{{ number_format((float) $proposal->requested_total, 0, ',', '.') }}<small>Rencana Keuangan: @if($proposal->approved_budget !== null)Rp{{ number_format((float) $proposal->approved_budget, 0, ',', '.') }}@elseBelum ditetapkan@endif</small></td><td><span class="proposal-status {{ $proposal->status }}">{{ \App\Models\PublicProductProposal::STATUSES[$proposal->status] ?? $proposal->status }}</span><small>{{ $proposal->disbursement_status }}</small></td><td>{{ ['sent'=>'Terkirim','failed'=>'Gagal','sending'=>'Mengirim','not_sent'=>'Belum dikirim'][$proposal->email_status] ?? $proposal->email_status }}</td><td><a class="proposal-manage-link" href="{{ route('admin.proposals.show', $proposal) }}">Kelola pengajuan</a></td></tr>
      @empty<tr><td colspan="7">Belum ada pengajuan yang cocok dengan filter.</td></tr>@endforelse
    </tbody></table></div><div class="proposal-pagination">{{ $proposals->links() }}</div>
  </section>
</div>
@push('scripts')
<script>
document.querySelectorAll('.proposal-admin-filters').forEach((form) => {
  const searchInput = form.querySelector('input[type="search"]');
  const monthInput = form.querySelector('input[type="month"]');

  searchInput?.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
      event.preventDefault();
      form.requestSubmit();
    }
  });

  monthInput?.addEventListener('change', () => form.requestSubmit());
});
</script>
@endpush
@endsection

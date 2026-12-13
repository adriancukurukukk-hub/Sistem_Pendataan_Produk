@extends('layouts.app')

@section('title', 'Detail Pengajuan Produk')
@section('heading', 'Detail Pengajuan Produk')
@section('page-class', 'page-product-submission-detail')

@php($isAdministrator = auth()->user()->isAdministrator())
@php($statusLabels = ['waiting_review' => 'Pending', 'under_review' => 'Under Review', 'testing' => 'Dalam Pengujian', 'needs_changes' => 'Revision Required', 'approved' => 'Approved', 'rejected' => 'Rejected'])

@section('content')
<section class="finance-intro submission-detail-intro"><div><span class="finance-eyebrow">{{ $submission->number }}</span><h1>{{ $submission->name }}</h1><p>Status: <strong>{{ $statusLabels[$submission->status] ?? $submission->status }}</strong> · Diajukan {{ $submission->created_at->format('d M Y H:i') }}</p></div><a class="btn btn-light" href="{{ route('pages.product-submissions') }}">Kembali ke Daftar</a></section>

@if(session('success'))<div class="submission-success">{{ session('success') }}</div>@endif
<div class="submission-detail-grid">
  <main class="submission-detail-main">
    <section class="card detail-card"><h2>Informasi Dasar Produk</h2><div class="detail-facts">
      @if($submission->image_path)<a class="submission-detail-image" href="{{ route('product-submissions.file', [$submission, 'image']) }}" target="_blank" rel="noopener"><img src="{{ route('product-submissions.file', [$submission, 'image']) }}" alt="Gambar {{ $submission->name }}"></a>@endif
      <div><small>Nama Produk</small><strong>{{ $submission->name }}</strong></div><div><small>Kategori</small><strong>{{ $submission->technology_category }}</strong></div><div><small>Bentuk Produk</small><strong>{{ $submission->product_form }}</strong></div><div class="wide"><small>Fungsi Utama</small><p>{{ $submission->main_function }}</p></div><div class="wide"><small>Deskripsi Tambahan</small><p>{{ $submission->description ?: '—' }}</p></div>
    </div></section>
    <section class="card detail-card"><h2>Informasi Pengembangan</h2><div class="detail-facts">
      <div><small>Status</small><strong>{{ $submission->development_status }}</strong></div><div><small>Penanggung Jawab</small><strong>{{ $submission->person_in_charge ?: '—' }}</strong></div><div><small>Lead Engineer</small><strong>{{ $submission->lead_engineer ?: '—' }}</strong></div><div><small>Afiliasi</small><strong>{{ $submission->affiliation ?: '—' }}</strong></div><div><small>Tanggal Mulai</small><strong>{{ $submission->start_date?->format('d/m/Y') ?: '—' }}</strong></div><div><small>Tanggal Selesai</small><strong>{{ $submission->end_date?->format('d/m/Y') ?: '—' }}</strong></div>
    </div></section>
    <section class="card detail-card"><h2>HAKI, Pendanaan, dan Kepemilikan</h2><div class="detail-facts"><div><small>Status HAKI</small><strong>{{ $submission->haki_status }}</strong></div><div><small>Jenis HAKI</small><strong>{{ $submission->haki_type ?: '—' }}</strong></div><div><small>Nomor HAKI</small><strong>{{ $submission->haki_number ?: '—' }}</strong></div><div><small>Pendanaan</small><strong>{{ $submission->funding_source ?: '—' }}</strong></div><div><small>Kepemilikan Aset</small><strong>{{ $submission->asset_ownership ?: '—' }}</strong></div></div></section>
    <section class="card detail-card"><h2>Dokumentasi Teknis</h2><div class="detail-text"><h3>Cara Kerja</h3><p>{{ $submission->how_it_works ?: '—' }}</p>@foreach(['languages' => 'Bahasa Pemrograman', 'frameworks' => 'Framework', 'tools' => 'Tools'] as $key => $label)<h3>{{ $label }}</h3><p>{{ implode(', ', $submission->tech_stack[$key] ?? []) ?: '—' }}</p>@endforeach</div></section>
    <section class="card detail-card"><h2>Komponen Perangkat Keras</h2>@forelse($submission->hardware_components ?? [] as $component)<div class="detail-repeat"><strong>{{ $component['name'] }}</strong><p>{{ $component['description'] }}</p></div>@empty<p>Produk ini tidak mencantumkan komponen perangkat keras.</p>@endforelse</section>
    <section class="card detail-card"><h2>Tim Produk</h2>@forelse($submission->team_members ?? [] as $member)<span class="submission-chip">{{ $member['name'] }}</span>@empty<p>Belum ada anggota tim yang dicantumkan.</p>@endforelse</section>
    <section class="card detail-card"><h2>Tautan dan Dokumen</h2><div class="detail-facts"><div><small>Tautan Sumber</small>@forelse($submission->source_links ?? [] as $url)<a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $url }}</a>@empty<span>—</span>@endforelse</div><div><small>Tautan Demo</small>@forelse($submission->demo_links ?? [] as $url)<a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $url }}</a>@empty<span>—</span>@endforelse</div><div><small>Manual Book</small>@if($submission->manual_book_name)<a href="{{ route('product-submissions.file', [$submission, 'manual-book']) }}">{{ $submission->manual_book_name }}</a>@else<span>—</span>@endif</div><div><small>Dokumen HAKI</small>@if($submission->haki_file_name)<a href="{{ route('product-submissions.file', [$submission, 'haki']) }}">{{ $submission->haki_file_name }}</a>@else<span>—</span>@endif</div></div></section>
    <section class="card detail-card"><h2>Riwayat Pengajuan</h2><ol class="submission-activity">@foreach($submission->activities as $activity)<li><strong>{{ \Illuminate\Support\Str::headline(str_replace('_', ' ', $activity->event)) }}</strong><span>{{ $activity->actor_name }} · {{ $activity->created_at->format('d M Y H:i') }}</span><p>{{ $activity->note }}</p></li>@endforeach</ol></section>
  </main>
  <aside class="submission-detail-aside">
    @unless($isAdministrator)
      <section class="card detail-card"><h2>Catatan Administrator</h2><p>{{ $submission->admin_note ?: 'Belum ada catatan pemeriksaan.' }}</p>@if($submission->status === 'needs_changes')<a class="btn btn-primary" href="{{ route('pages.product-submissions.edit', $submission) }}">Perbaiki Pengajuan</a>@endif</section>
      @if($submission->completeness_evaluation || $submission->usefulness_evaluation || $submission->feasibility_evaluation || $submission->testing_result || $submission->testing_notes || $submission->problems || $submission->recommendations)
        <section class="card detail-card"><h2>Hasil Pemeriksaan dan Pengujian</h2>@foreach(['completeness_evaluation' => 'Kelengkapan Data', 'usefulness_evaluation' => 'Kegunaan Produk', 'feasibility_evaluation' => 'Kelayakan dan Potensi', 'testing_result' => 'Hasil Pengujian', 'testing_notes' => 'Catatan Pengujian', 'problems' => 'Masalah yang Ditemukan', 'recommendations' => 'Rekomendasi Perbaikan'] as $field => $label)@if($submission->{$field})<div class="review-result"><small>{{ $label }}</small><p>{{ $submission->{$field} }}</p></div>@endif @endforeach</section>
      @endif
      @if($submission->product_id)<section class="card detail-card"><h2>Produk Resmi</h2><p>Pengajuan diteruskan sebagai produk #{{ $submission->product_id }}.</p></section>@endif
    @else
      <section class="card detail-card"><h2>Informasi Pengaju</h2><strong>{{ $submission->user->name }}</strong><p>{{ $submission->user->email }}</p><span class="submission-status status-{{ $submission->status }}">{{ $statusLabels[$submission->status] ?? $submission->status }}</span>@if($submission->tested_at)<p>Diuji oleh {{ $submission->tester?->name ?? 'Administrator' }} pada {{ $submission->tested_at->format('d M Y H:i') }}.</p>@endif</section>
      <form class="card detail-card review-form" method="POST" action="{{ route('product-submissions.review', $submission) }}" onsubmit="return confirm('Simpan tindakan pemeriksaan untuk pengajuan ini?')">
        @csrf @method('PATCH')<h2>Pemeriksaan dan Evaluasi</h2>
        <label class="field">Kelengkapan Data<textarea name="completeness_evaluation">{{ old('completeness_evaluation', $submission->completeness_evaluation) }}</textarea></label>
        <label class="field">Kegunaan Produk<textarea name="usefulness_evaluation">{{ old('usefulness_evaluation', $submission->usefulness_evaluation) }}</textarea></label>
        <label class="field">Kelayakan dan Potensi<textarea name="feasibility_evaluation">{{ old('feasibility_evaluation', $submission->feasibility_evaluation) }}</textarea></label>
        <label class="field">Hasil Pengujian<textarea name="testing_result">{{ old('testing_result', $submission->testing_result) }}</textarea></label>
        <label class="field">Catatan Pengujian<textarea name="testing_notes">{{ old('testing_notes', $submission->testing_notes) }}</textarea></label>
        <label class="field">Masalah yang Ditemukan<textarea name="problems">{{ old('problems', $submission->problems) }}</textarea></label>
        <label class="field">Rekomendasi Perbaikan<textarea name="recommendations">{{ old('recommendations', $submission->recommendations) }}</textarea></label>
        <label class="field">Catatan untuk User<textarea id="submissionAdminNote" name="admin_note">{{ old('admin_note', $submission->admin_note) }}</textarea></label>
        <label class="field">Status Keputusan<select id="submissionDecision" name="status" required>@foreach(['under_review' => 'Under Review', 'testing' => 'Dalam Pengujian', 'needs_changes' => 'Revision Required', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $status => $label)<option value="{{ $status }}" @selected(old('status', $submission->status === 'waiting_review' ? 'under_review' : $submission->status) === $status)>{{ $label }}</option>@endforeach</select></label>
        <button class="btn btn-primary" type="submit">Simpan Evaluasi</button>
      </form>
      @if($submission->status === 'approved' && ! $submission->product_id)
        <form class="card detail-card" method="POST" action="{{ route('product-submissions.forward', $submission) }}" onsubmit="return confirm('Masukkan produk ini ke Pendataan Produk utama?')">@csrf<h2>Pendataan Produk Utama</h2><p>Informasi dan dokumen pengajuan akan diteruskan tanpa input ulang.</p><button class="btn btn-yellow" type="submit">Masukkan ke Pendataan Produk</button></form>
      @elseif($submission->product_id)
        <section class="card detail-card"><h2>Produk Resmi</h2><p>Sudah diteruskan menjadi produk #{{ $submission->product_id }} pada {{ $submission->forwarded_at?->format('d/m/Y H:i') }}.</p></section>
      @endif
    @endunless
  </aside>
</div>
@endsection

@push('styles')
<style>
.submission-detail-intro{align-items:center}.submission-success{margin-bottom:16px;padding:12px 16px;border-radius:9px;background:#e2f7ed;color:#17613e}.submission-detail-grid{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(290px,.9fr);gap:16px;align-items:start}.submission-detail-main,.submission-detail-aside{display:grid;gap:14px}.detail-card{padding:20px}.detail-card h2{margin:0 0 14px;font-size:17px;color:var(--primary)}.detail-card p{white-space:pre-wrap;line-height:1.55}.detail-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}.detail-facts>div{display:grid;align-content:start;gap:5px;min-width:0}.detail-facts .wide{grid-column:1/-1}.detail-facts small{color:var(--muted);font-size:11px}.detail-facts p{margin:0;white-space:pre-wrap}.detail-facts a{overflow-wrap:anywhere}.submission-detail-image{grid-column:1/-1;max-width:480px}.submission-detail-image img{display:block;width:100%;max-height:300px;object-fit:contain;border-radius:12px;background:#f1f5fa}.detail-repeat{padding:12px 0;border-bottom:1px solid var(--border)}.detail-repeat p{margin:6px 0 0}.submission-chip{display:inline-block;padding:7px 10px;margin:3px;border-radius:999px;background:#edf3fb;color:var(--primary)}.submission-activity{padding-left:20px}.submission-activity li{padding:0 0 13px 5px}.submission-activity span{display:block;color:var(--muted);font-size:12px;margin-top:3px}.submission-activity p{margin:5px 0}.review-form{display:grid;gap:12px}.review-form .field{display:grid;gap:6px;font-size:12px;font-weight:650}.review-form textarea{min-height:70px;resize:vertical}.submission-detail-aside .card{min-width:0}
@media(max-width:850px){.submission-detail-grid{grid-template-columns:1fr}.submission-detail-aside{grid-row:1}}
@media(max-width:560px){.detail-facts{grid-template-columns:1fr}.detail-facts .wide,.submission-detail-image{grid-column:auto}.submission-detail-intro{align-items:flex-start;flex-direction:column}}
</style>
@endpush

@push('scripts')
<script>
const submissionDecision = document.getElementById('submissionDecision');
const submissionAdminNote = document.getElementById('submissionAdminNote');
if (submissionDecision && submissionAdminNote) {
  const updateRequiredReviewNote = () => {
    submissionAdminNote.required = ['needs_changes', 'rejected'].includes(submissionDecision.value);
  };
  submissionDecision.addEventListener('change', updateRequiredReviewNote);
  updateRequiredReviewNote();
}
</script>
@endpush

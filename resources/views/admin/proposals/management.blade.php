@extends('layouts.app')

@php
  $nav = [
    'dashboard' => ['Dashboard Pengajuan', 'Ringkasan aktivitas dan anggaran pengajuan.'],
    'all' => ['Semua Pengajuan', ''],
    'review' => ['Pemeriksaan Proposal', 'Periksa data dan catat keputusan pemeriksaan.'],
    'accepted' => ['Pengajuan Diterima', 'Daftar pengajuan yang sudah mendapatkan keputusan diterima.'],
    'rejected' => ['Pengajuan Ditolak', 'Daftar pengajuan yang ditolak beserta alasannya.'],
    'budgets' => ['Data Anggaran Pengajuan', 'Bandingkan nilai yang diminta dengan anggaran final.'],
    'periods' => ['Periode dan Kuota', 'Atur periode aktif dan kapasitas pengajuan bulanan.'],
    'archive' => ['Arsip Pengajuan', 'Telusuri pengajuan selesai tanpa menghilangkan riwayatnya.'],
  ];
  $heading = $nav[$section][0] ?? 'Pengajuan Produk';
@endphp

@section('title', $heading)
@section('heading', $section === 'dashboard' ? $heading : ($section === 'all' ? 'Pengajuan Produk' : ''))
@section('page-class', 'page-admin-proposals')

@section('content')
<style>
.pm{display:grid;gap:18px;color:#1d2b3f}.pm-hero{display:flex;justify-content:space-between;align-items:center;gap:20px;padding:23px 26px;border-radius:18px;background:linear-gradient(115deg,#123d61,#216da1);color:#fff}.pm-hero h1{font-size:clamp(22px,3vw,30px);margin:6px 0}.pm-hero p{color:#d9e8f5;font-size:13px}.pm-eyebrow{font-size:10px;font-weight:800;letter-spacing:.16em;color:#ffd052}.pm-panel{padding:18px;background:white;border:1px solid var(--border);border-radius:15px;box-shadow:0 8px 25px rgba(20,55,95,.05);min-width:0}.pm-panel h2{font-size:17px;margin:0 0 5px;color:#173e61}.pm-note{font-size:12px;color:var(--muted);margin:0 0 14px;line-height:1.6}.pm-subnav{display:flex;gap:7px;overflow:auto;padding:3px 0}.pm-subnav a{flex:none;padding:9px 12px;border-radius:9px;background:#f1f6fb;color:#47617b;text-decoration:none;font-size:11px;font-weight:700}.pm-subnav a.active{background:#185d92;color:white}.pm-stats{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:10px}.pm-stat{padding:15px;border:1px solid var(--border);border-radius:13px;background:#fff}.pm-stat span{display:block;color:var(--muted);font-size:11px}.pm-stat strong{display:block;margin-top:7px;color:#1c5c91;font-size:23px}.pm-grid{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(260px,1fr);gap:14px}.pm-chart{display:flex;align-items:end;gap:9px;height:185px;padding:12px 5px 23px;border-bottom:1px solid var(--border)}.pm-month{height:100%;position:relative;flex:1;display:flex;align-items:end;gap:2px}.pm-stack{display:flex;flex-direction:column-reverse;justify-content:flex-start;width:100%;height:100%;overflow:hidden;border-radius:5px 5px 2px 2px;background:#edf3f8}.pm-segment{width:100%;min-height:0;background:#2778ae}.pm-segment.accepted{background:#36a779}.pm-segment.rejected{background:#d26b62}.pm-segment.revision_requested{background:#dfad42}.pm-month small{position:absolute;top:calc(100% + 6px);left:50%;transform:translateX(-50%);font-size:9px;color:var(--muted)}.pm-legend{display:flex;gap:12px;flex-wrap:wrap;margin-top:10px;font-size:10px;color:#5c7085}.pm-legend i{display:inline-block;width:8px;height:8px;border-radius:2px;background:#2778ae;margin-right:4px}.pm-legend .accepted{background:#36a779}.pm-legend .rejected{background:#d26b62}.pm-legend .revision_requested{background:#dfad42}.pm-quota{display:grid;gap:12px}.pm-quota strong{font-size:24px;color:#1c5c91}.pm-meter{height:9px;border-radius:9px;background:#eaf0f5;overflow:hidden}.pm-meter i{display:block;height:100%;background:#35a67c}.pm-form{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:11px;padding:14px;background:#f5f8fb;border-radius:12px;margin:12px 0}.pm-form label{display:grid;gap:6px;font-size:11px;font-weight:700;color:#35536c}.pm-form input,.pm-form select,.pm-form textarea{width:100%;min-width:0;min-height:40px;padding:9px 11px;border:1px solid var(--border);border-radius:9px;background:#fff;color:var(--text)}.pm-form .wide{grid-column:span 2}.pm-form .full{grid-column:1/-1}.pm-form .pm-check{display:flex;align-items:center;gap:8px}.pm-form .pm-check input{width:18px;min-height:18px}.pm-table-wrap{overflow:auto;border:1px solid var(--border);border-radius:11px}.pm-table{width:100%;border-collapse:collapse;min-width:1020px}.pm-table th,.pm-table td{padding:11px 12px;text-align:left;vertical-align:top;border-bottom:1px solid var(--border);font-size:12px}.pm-table th{background:#f3f7fb;color:#64788d;font-size:10px;text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}.pm-table td small{display:block;margin-top:4px;color:var(--muted);line-height:1.4}.pm-status{display:inline-flex;padding:5px 8px;border-radius:20px;background:#eaf1fb;color:#1b5d91;font-size:10px;font-weight:800;white-space:nowrap}.pm-status.accepted{background:#e9f8ef;color:#187746}.pm-status.rejected{background:#fff0ee;color:#a93226}.pm-status.revision_requested{background:#fff6df;color:#946309}.pm-actions{display:flex;gap:6px;flex-wrap:wrap;min-width:190px}.pm-actions .btn{min-height:32px;padding:7px 9px;font-size:10px}.pm-flash{padding:11px 13px;border-radius:9px;background:#e9f8ef;color:#126c3e;font-size:13px}.pm-flash.error{background:#fff0ee;color:#a93226}.pm-empty{text-align:center!important;padding:28px!important;color:var(--muted)}.pm-pagination{margin-top:12px}.pm-period-form{display:flex;gap:8px;align-items:end;flex-wrap:wrap}.pm-period-form label{display:grid;gap:5px;font-size:11px;font-weight:700}.pm-period-form input,.pm-period-form select{min-height:40px;padding:8px;border:1px solid var(--border);border-radius:8px}.pm-total{font-size:11px;color:var(--muted);margin-left:auto}.pm-total strong{font-size:20px;color:#1c5c91;display:block}
@media(max-width:1100px){.pm-stats{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:760px){.pm-grid{grid-template-columns:1fr}.pm-form{grid-template-columns:repeat(2,minmax(0,1fr))}.pm-form .full{grid-column:1/-1}.pm-hero{align-items:flex-start;flex-direction:column}}@media(max-width:520px){.pm-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.pm-form{grid-template-columns:1fr}.pm-form .wide,.pm-form .full{grid-column:1}.pm-total{margin-left:0}}
.pm-hero h1{font-size:clamp(17px,2vw,21px)}
.pm-filter{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:11px;margin:16px 0 13px;padding:14px;border:1px solid var(--border);border-radius:12px;background:#f7f9fc}
.pm-filter-topbar{grid-column:1/-1;display:flex;align-items:end;gap:10px}
.pm-filter-search{position:relative;flex:1;min-width:0}
.pm-filter-search svg{position:absolute;top:50%;left:12px;width:17px;height:17px;transform:translateY(-50%);color:#71839a;pointer-events:none}
.pm-filter-field{display:grid;gap:5px;min-width:0;color:#35536c;font-size:10px;font-weight:800}
.pm-filter input,.pm-filter select{width:100%;min-width:0;min-height:39px;padding:8px 10px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--text);font:inherit;font-size:12px}
.pm-filter-search input{padding-left:37px}
.pm-filter-status{flex:0 0 190px}
.pm-filter-status select{font-weight:700}
.pm-filter input:focus,.pm-filter select:focus{outline:0;border-color:#2671a6;box-shadow:0 0 0 3px rgba(38,113,166,.12)}
.pm-filter-span-2{grid-column:span 2}
.pm-filter-reset{flex:none;min-height:39px;display:inline-flex;align-items:center;justify-content:center;padding:8px 16px}
.pm-sort-link{display:inline-flex;align-items:center;gap:5px;color:inherit;text-decoration:none}
.pm-sort-link:hover{color:#175b91}
.pm-sort-link span{color:#175b91;font-size:13px;font-weight:900}
.pm-filter input[type="hidden"]{display:none}
.pm-table-all{min-width:1040px}
.pm-row-unreviewed,.pm-row-reviewed{background:#fff}
.pm-row-unreviewed td:first-child,.pm-row-reviewed td:first-child{border-left:0}
.pm-status-cell{display:flex;align-items:center;justify-content:flex-start;gap:9px;min-width:110px;white-space:nowrap}
.pm-row-actions{display:grid;justify-items:end;gap:5px;min-width:88px}
.pm-status.under_review{background:#fff6df;color:#946309}
.pm-registration-indicator{display:inline-block;flex:none;width:9px;height:9px;border-radius:50%;background:#dc3545;box-shadow:0 0 0 3px #dc35451a}
.pm-registration-indicator.is-registered{background:#20a464;box-shadow:0 0 0 3px #20a4641a}
.pm-inline-registration{flex-basis:100%;text-align:right}
.pm-register-link{padding:0;border:0;background:transparent;color:#175b91;font:inherit;font-size:10px;font-weight:750;text-decoration:underline;cursor:pointer}
.pm-status-placeholder{color:#71839a;font-weight:700}
.pm-detail-link{flex:none;padding:5px 8px;border:1px solid #cfe0f1;border-radius:8px;background:#f5f9fd;font-size:10px;font-weight:800;text-decoration:none}
.pm-detail-link.unreviewed{color:#26384a}
.pm-detail-link.reviewed{color:#187746}
.pm-detail-link:hover{background:#e8f5ed}
@media(max-width:980px){.pm-filter{grid-template-columns:repeat(2,minmax(0,1fr))}.pm-filter-span-2{grid-column:span 1}}
@media(max-width:560px){.pm-filter{grid-template-columns:1fr;padding:11px}.pm-filter-span-2{grid-column:1}.pm-filter-topbar{gap:7px;flex-wrap:wrap}.pm-filter-search,.pm-filter-status{flex:1 1 100%}.pm-filter-reset{margin-left:auto;padding-inline:12px}}
.pm-registration-list{display:grid;gap:10px;margin-bottom:15px;padding:14px;border:1px solid var(--border);border-radius:12px;background:#f7f9fc}
.pm-registration-list h3{margin:0;color:#173e61;font-size:14px}
.pm-registration-list>p{margin:-5px 0 2px;color:var(--muted);font-size:11px;line-height:1.5}
.pm-registration-row{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:14px;padding:11px 12px;border:1px solid var(--border);border-radius:10px;background:#fff}
.pm-registration-row strong,.pm-registration-row small{display:block}
.pm-registration-row small{margin-top:4px;color:var(--muted);font-size:11px}
.pm-registration-controls{display:flex;align-items:end;gap:8px}
.pm-registration-controls label{display:grid;gap:5px;color:#35536c;font-size:10px;font-weight:800}
.pm-registration-controls select{min-width:180px;min-height:36px;padding:7px 9px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--text);font:inherit;font-size:11px}
.pm-registration-empty{padding:12px;border:1px dashed var(--border);border-radius:9px;color:var(--muted);font-size:12px;text-align:center}
@media(max-width:650px){.pm-registration-row{grid-template-columns:1fr}.pm-registration-controls{align-items:stretch;flex-wrap:wrap}.pm-registration-controls label{flex:1 1 180px}.pm-registration-controls .btn{align-self:end}}
.pm-panel,.pm-stat,.pm-registration-list,.pm-registration-row,.pm-filter,.pm-table-wrap{position:relative;border-color:#d8e5f1}
.pm-panel::before,.pm-stat::before,.pm-registration-list::before,.pm-registration-row::before,.pm-filter::before,.pm-table-wrap::before{position:absolute;top:0;right:12px;left:12px;height:2px;border-radius:999px;background:linear-gradient(90deg,rgba(31,102,153,.55),rgba(91,158,197,.44),rgba(239,199,91,.38));content:"";pointer-events:none}
</style>
<style>
@media(max-width:760px){.pm-period-form label{flex-basis:100%}.pm-period-form .pm-period-actions .btn{width:100%}}
.pm-schedule-form{display:grid;gap:16px;max-width:940px}.pm-schedule-group{display:grid;gap:12px;padding:14px;border:1px solid var(--border);border-radius:11px;background:#f7f9fc}.pm-schedule-group h3{margin:0;color:#173e61;font-size:13px}.pm-schedule-fields{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}.pm-schedule-fields.quota{grid-template-columns:repeat(2,minmax(0,1fr));max-width:620px}.pm-schedule-fields label{display:grid;gap:5px;min-width:0;color:#35536c;font-size:11px;font-weight:700}.pm-schedule-fields input,.pm-schedule-fields select{width:100%;min-width:0;min-height:40px;padding:8px 10px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--text)}#pmQuotaField[hidden]{display:none}.pm-schedule-toggle{display:flex;align-items:center;gap:8px;color:#35536c;font-size:12px;font-weight:700}.pm-schedule-toggle input{width:17px;height:17px}.pm-schedule-help{margin:0;color:var(--muted);font-size:11px;line-height:1.5}.pm-schedule-actions{display:flex;justify-content:flex-start}@media(max-width:700px){.pm-schedule-fields,.pm-schedule-fields.quota{grid-template-columns:1fr;max-width:none}}
.pm-schedule-form{gap:13px;max-width:1000px}.pm-schedule-group{position:relative;gap:13px;overflow:hidden;padding:16px;border-color:#d8e5ef;background:linear-gradient(135deg,#fbfdff,#f3f7fb);box-shadow:0 6px 18px #173b5c09}.pm-schedule-group::before{position:absolute;top:0;right:14px;left:14px;height:2px;border-radius:10px;background:linear-gradient(90deg,#2778ae,#91c3d9,#f0c75d);content:""}.pm-schedule-group h3{display:flex;align-items:center;gap:8px;font-size:14px}.pm-schedule-group h3 .icon{width:30px;height:30px;padding:6px;border-radius:9px;background:#e5f0f8;color:#1c6394}.pm-schedule-fields label{font-size:11px;letter-spacing:.01em}.pm-schedule-fields input,.pm-schedule-fields select{border-color:#d3e0eb;border-radius:9px;transition:border-color .18s ease,box-shadow .18s ease}.pm-schedule-fields input:focus,.pm-schedule-fields select:focus{outline:0;border-color:#4a91be;box-shadow:0 0 0 3px #4a91be20}.pm-schedule-toggle{width:fit-content;max-width:100%;padding:11px 13px;border:1px solid #d9e5ef;border-radius:10px;background:#f5f9fc;cursor:pointer}.pm-schedule-toggle input{accent-color:#1e6799}.pm-schedule-actions .btn{min-height:42px;padding-inline:18px;box-shadow:0 5px 14px #185d9220}
</style>
<div class="pm">
  @unless($section === 'all')
    <header class="pm-hero"><div>@if($section!=='dashboard')<h1>{{ $heading }}</h1>@endif<p>{{ $nav[$section][1] }}</p></div>@if(!in_array($section, ['periods', 'all'], true))<a class="btn btn-yellow" href="{{ route('admin.proposals.index') }}">Lihat semua pengajuan</a>@endif</header>
  @endunless
  @if(session('success'))<div class="pm-flash">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="pm-flash error">{{ $errors->first() }}</div>@endif

  @if($section==='dashboard')
    <div class="pm-stats">
      @foreach([['Total pengajuan',$summary['total']],['Baru masuk',$summary['new']],['Sedang diperiksa',$summary['under_review']],['Perlu revisi',$summary['revision_requested']],['Diterima',$summary['accepted']],['Ditolak',$summary['rejected']]] as [$label,$value])<article class="pm-stat"><span>{{ $label }}</span><strong>{{ number_format($value) }}</strong></article>@endforeach
    </div>
    <div class="pm-grid"><section class="pm-panel"><h2>Pengajuan per bulan</h2><p class="pm-note">Jumlah pengajuan dan status berdasarkan data yang tersimpan.</p><div class="pm-chart">@foreach($monthly as $month)<div class="pm-month" title="{{ $month['name'] }}: {{ $month['total'] }} pengajuan"><div class="pm-stack">@php($scale=max(1,$monthly->max('total')))<i class="pm-segment" style="height:{{ ((int)($month['statuses']['pending']??0)+(int)($month['statuses']['under_review']??0))/$scale*100 }}%"></i><i class="pm-segment revision_requested" style="height:{{ ($month['statuses']['revision_requested']??0)/$scale*100 }}%"></i><i class="pm-segment accepted" style="height:{{ ($month['statuses']['accepted']??0)/$scale*100 }}%"></i><i class="pm-segment rejected" style="height:{{ ($month['statuses']['rejected']??0)/$scale*100 }}%"></i></div><small>{{ substr($month['name'],0,3) }}</small></div>@endforeach</div><div class="pm-legend"><span><i></i>Menunggu / diperiksa</span><span><i class="revision_requested"></i>Perlu revisi</span><span><i class="accepted"></i>Diterima</span><span><i class="rejected"></i>Ditolak</span></div></section>
      <section class="pm-panel pm-quota"><div><h2>Periode bulan ini</h2><p class="pm-note">{{ now()->locale('id')->translatedFormat('F Y') }} · {{ !$currentPeriod ? 'Belum dikonfigurasi' : ($currentPeriod->is_open ? 'Aktif secara manual' : 'Ditutup manual') }}</p></div>@php($quota=$currentPeriod?->quota??3)@php($used=$currentPeriod?->proposals_count??0)@php($isUnlimited=$currentPeriod?->is_unlimited??false)@if($currentPeriod)<strong>{{ $isUnlimited ? $used.' · Tidak terbatas' : $used.' / '.$quota }}</strong>@unless($isUnlimited)<div class="pm-meter"><i style="width:{{ $quota?min(100,$used/$quota*100):100 }}%"></i></div><span class="pm-note">Sisa kuota: {{ max(0,$quota-$used) }}</span>@else<span class="pm-note">Jumlah pengajuan tidak dibatasi.</span>@endunless@else<strong>Belum diatur</strong><span class="pm-note">Atur periode untuk menerima pengajuan.</span>@endif<div class="pm-total"><span>Anggaran diminta, {{ $year }}</span><strong>Rp{{ number_format($summary['requested_budget'],0,',','.') }}</strong></div><div class="pm-total"><span>Anggaran disetujui</span><strong>Rp{{ number_format($summary['approved_budget'],0,',','.') }}</strong></div><a class="btn btn-light" href="{{ route('admin.proposals.periods') }}">Atur periode dan kuota</a></section></div>
    <section class="pm-panel"><h2>Pengajuan terbaru</h2><p class="pm-note">Pilih pengajuan untuk memeriksa rincian dan memberikan keputusan.</p>@include('admin.proposals.partials.table')</section>
  @elseif($section==='periods')
    <section class="pm-panel" id="schedule-form"><h2>Atur periode pengajuan</h2><p class="pm-note">Tentukan kapan formulir dibuka dan berapa pengajuan yang dapat diterima.</p><form class="pm-schedule-form" method="POST" action="{{ route('admin.proposals.periods.save') }}">@csrf @method('PUT')
      <div class="pm-schedule-group"><h3><x-icon name="calendar-clock" /> Jadwal</h3><div class="pm-schedule-fields">
        <label>Bulan dan tahun<input type="month" name="month" value="{{ old('month', request('month', now()->format('Y-m'))) }}" required></label>
        <label>Mulai<input type="datetime-local" name="starts_at" value="{{ old('starts_at', $selectedPeriod?->starts_at?->format('Y-m-d\\TH:i')) }}"></label>
        <label>Selesai<input type="datetime-local" name="ends_at" value="{{ old('ends_at', $selectedPeriod?->ends_at?->format('Y-m-d\\TH:i')) }}"></label>
      </div><p class="pm-schedule-help">Isi tanggal mulai dan selesai untuk jadwal otomatis.</p></div>
      <div class="pm-schedule-group"><h3><x-icon name="inbox" /> Kuota pengajuan</h3><div class="pm-schedule-fields quota">
        <label>Batas pengajuan<select name="is_unlimited" id="pmUnlimited"><option value="0" @selected((string) old('is_unlimited', (int) ($selectedPeriod?->is_unlimited ?? false)) === '0')>Batasi jumlah</option><option value="1" @selected((string) old('is_unlimited', (int) ($selectedPeriod?->is_unlimited ?? false)) === '1')>Tanpa batas</option></select></label>
        <label id="pmQuotaField">Jumlah maksimal<input type="number" name="quota" id="pmQuota" min="1" max="10000" value="{{ old('quota', ($selectedPeriod?->quota ?? 3) > 0 ? ($selectedPeriod?->quota ?? 3) : 3) }}"></label>
      </div></div>
      <label class="pm-schedule-toggle"><input type="hidden" name="is_open" value="0"><input type="checkbox" name="is_open" value="1" @checked((bool) old('is_open', $selectedPeriod?->is_open ?? false))> Aktifkan periode sesuai jadwal</label>
      <div class="pm-schedule-actions"><button class="btn btn-primary" type="submit"><x-icon name="calendar-check" /> Simpan jadwal</button></div>
    </form></section>
    <section class="pm-panel"><h2>Periode yang dikelola · {{ $year }}</h2><div class="pm-table-wrap"><table class="pm-table" style="min-width:860px"><thead><tr><th>Bulan</th><th>Jadwal</th><th>Jumlah masuk</th><th>Kuota</th><th>Sisa kuota</th><th>Status manual</th><th>Kelola</th></tr></thead><tbody>@forelse($periods as $period)<tr><td>{{ $period->month }}</td><td>{{ $period->starts_at?->locale('id')->translatedFormat('d M Y H:i') ?? 'Manual' }}<small>sampai {{ $period->ends_at?->locale('id')->translatedFormat('d M Y H:i') ?? 'tanpa batas waktu' }}</small></td><td>{{ $period->proposals_count }}</td><td>{{ $period->is_unlimited ? 'Tidak terbatas' : $period->quota }}</td><td>{{ $period->is_unlimited ? 'Tidak terbatas' : max(0,$period->quota-$period->proposals_count) }}</td><td><span class="pm-status {{ $period->is_open?'accepted':'rejected' }}">{{ $period->is_open?'Aktif':'Ditutup' }}</span></td><td><a class="btn btn-light" href="{{ route('admin.proposals.periods', ['year' => substr($period->month, 0, 4), 'month' => $period->month]) }}#schedule-form">Ubah</a></td></tr>@empty<tr><td class="pm-empty" colspan="7">Belum ada data periode.</td></tr>@endforelse</tbody></table></div><div class="pm-pagination">{{ $periods->links() }}</div></section>
    @push('scripts')<script>
      const pmUnlimited=document.getElementById('pmUnlimited');
      const pmQuota=document.getElementById('pmQuota');
      const pmQuotaField=document.getElementById('pmQuotaField');
      const syncPmQuota=()=>{pmQuotaField.hidden=pmUnlimited.value==='1';pmQuota.disabled=pmUnlimited.value==='1';pmQuota.required=!pmQuota.disabled};
      pmUnlimited.addEventListener('change',syncPmQuota);syncPmQuota();
    </script>@endpush
  @else
    @if($section==='budgets')<div class="pm-stats"><article class="pm-stat"><span>Total diajukan · {{ $year }}</span><strong style="font-size:17px">Rp{{ number_format($summary['requested_budget'],0,',','.') }}</strong></article><article class="pm-stat"><span>Total disetujui</span><strong style="font-size:17px">Rp{{ number_format($summary['approved_budget'],0,',','.') }}</strong></article><article class="pm-stat"><span>Selisih</span><strong style="font-size:17px">Rp{{ number_format($summary['requested_budget']-$summary['approved_budget'],0,',','.') }}</strong></article><article class="pm-stat"><span>Jumlah pengajuan beranggaran</span><strong>{{ $proposals->total() }}</strong></article></div>@endif
    <section class="pm-panel">@unless($section==='all')<h2>{{ $section==='review'?'Antrian pemeriksaan':($section==='budgets'?'Rincian anggaran produk':$heading) }}</h2><p class="pm-note">Data menggunakan pengajuan dan item anggaran yang tersimpan.</p>@endunless
      @if($section==='all')
        <form id="proposalFilterForm" class="pm-filter" method="GET" action="{{ route('admin.proposals.index') }}">
          <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'latest' }}">
          <div class="pm-filter-topbar">
            <label class="pm-filter-field pm-filter-search">
              <span>Pencarian pengajuan</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
              <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama produk atau nama pengaju">
            </label>
            <label class="pm-filter-field pm-filter-status"><span>Status</span>
              <select name="status">
                <option value="">Semua Status</option>
                <option value="accepted" @selected(($filters['status'] ?? '') === 'accepted')>Diterima</option>
                <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Ditolak</option>
                <option value="not_reviewed" @selected(($filters['status'] ?? '') === 'not_reviewed')>Belum Diperiksa</option>
                <option value="reviewed" @selected(($filters['status'] ?? '') === 'reviewed')>Sudah Diperiksa</option>
                <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Ditunda</option>
              </select>
            </label>
            <a class="btn btn-light pm-filter-reset" href="{{ route('admin.proposals.index') }}">Reset</a>
          </div>
        </form>
        @push('scripts')
          <script>
            document.querySelectorAll('.pm-filter').forEach((form) => {
              const searchInput = form.querySelector('input[type="search"]');
              let searchTimer;

              form.querySelectorAll('select').forEach((control) => {
                control.addEventListener('change', () => form.requestSubmit());
              });

              searchInput?.addEventListener('input', () => {
                window.clearTimeout(searchTimer);
                searchTimer = window.setTimeout(() => form.requestSubmit(), 350);
              });

              searchInput?.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                  event.preventDefault();
                  window.clearTimeout(searchTimer);
                  form.requestSubmit();
                }
              });

              form.addEventListener('submit', (event) => {
                event.preventDefault();
                const target = new URL(form.action, window.location.href);
                const formData = new FormData(form);
                target.search = '';
                for (const [key, value] of formData.entries()) {
                  if (String(value).trim() !== '') target.searchParams.set(key, value);
                }
                target.searchParams.delete('page');
                loadProposalTable(target);
              });
            });

            let proposalSort = new URLSearchParams(window.location.search).get('sort') || 'latest';
            let proposalTableController = null;
            let proposalTableRequest = 0;
            const sortOptions = {
              date: ['latest', 'oldest'],
              product: ['product_asc', 'product_desc'],
              budget: ['budget_desc', 'budget_asc'],
            };

            async function loadProposalTable(target, { updateHistory = true } = {}) {
              const requestId = ++proposalTableRequest;
              proposalTableController?.abort();
              proposalTableController = new AbortController();
              const activeTable = document.querySelector('.pm-table-wrap');
              activeTable?.setAttribute('aria-busy', 'true');

              try {
                const response = await fetch(target, {
                  signal: proposalTableController.signal,
                  headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!response.ok) throw new Error('Data pengajuan gagal dimuat.');
                const documentFragment = new DOMParser().parseFromString(await response.text(), 'text/html');
                const nextTable = documentFragment.querySelector('.pm-table-wrap');
                const nextPagination = documentFragment.querySelector('.pm-pagination');
                const currentTable = document.querySelector('.pm-table-wrap');
                const currentPagination = document.querySelector('.pm-pagination');
                if (requestId !== proposalTableRequest || !nextTable || !currentTable) return;

                currentTable.replaceWith(nextTable);
                if (currentPagination && nextPagination) currentPagination.replaceWith(nextPagination);
                proposalSort = new URL(target).searchParams.get('sort') || 'latest';
                const sortInput = document.querySelector('#proposalFilterForm input[name="sort"]');
                if (sortInput) sortInput.value = proposalSort;
                if (updateHistory) window.history.pushState({}, '', target);
              } catch (error) {
                if (error.name !== 'AbortError' && requestId === proposalTableRequest) toast(error.message, 'error');
              } finally {
                if (requestId === proposalTableRequest) document.querySelector('.pm-table-wrap')?.removeAttribute('aria-busy');
              }
            }

            document.addEventListener('click', (event) => {
              const sortLink = event.target.closest('.pm-sort-link[data-sort-field]');
              const pageLink = event.target.closest('.pm-pagination a');
              if (sortLink) {
                event.preventDefault();
                const options = sortOptions[sortLink.dataset.sortField];
                const nextSort = options.includes(proposalSort) ? options[(options.indexOf(proposalSort) + 1) % options.length] : options[0];
                proposalSort = nextSort;
                const target = new URL(window.location.href);
                target.searchParams.set('sort', nextSort);
                target.searchParams.delete('page');
                loadProposalTable(target);
                return;
              }
              if (pageLink) {
                const target = new URL(pageLink.href, window.location.href);
                if (target.origin !== window.location.origin) return;
                event.preventDefault();
                target.searchParams.set('sort', proposalSort);
                loadProposalTable(target);
              }
            });

            window.addEventListener('popstate', () => {
              const query = new URLSearchParams(window.location.search);
              proposalSort = query.get('sort') || 'latest';
              const form = document.querySelector('#proposalFilterForm');
              if (form) {
                form.elements.search.value = query.get('search') || '';
                form.elements.status.value = query.get('status') || '';
                form.elements.sort.value = proposalSort;
              }
              loadProposalTable(window.location.href, { updateHistory: false });
            });
          </script>
        @endpush
      @endif
      @include('admin.proposals.partials.table')
    </section>
    @if($section==='budgets')<section class="pm-panel"><h2>Rekap menurut tahun</h2><form class="pm-period-form" method="GET"><label>Tahun laporan<input type="number" name="year" min="2000" max="2100" value="{{ $year }}"></label><button class="btn btn-light">Terapkan</button></form></section>@endif
  @endif
</div>
@endsection

<h1>Hasil pengajuan produk UCIC AI Center</h1>
<p>Halo {{ $proposal->team_leader ?: $proposal->name }},</p>
<p>Nomor pengajuan: <strong>{{ $proposal->period?->month }}-{{ str_pad((string) $proposal->slot, 2, '0', STR_PAD_LEFT) }}</strong> · Periode {{ $proposal->period?->month }}</p>
<p>Status pengajuan produk <strong>{{ $proposal->product_name }}</strong> telah diperbarui menjadi <strong>{{ \App\Models\PublicProductProposal::STATUSES[$proposal->status] }}</strong>.</p>
<h2>Rincian kebutuhan yang disetujui</h2>
<ul>@foreach($proposal->items->where('approved', true) as $item)<li>{{ $item->name }} — Rp {{ number_format((float) $item->approved_amount, 0, ',', '.') }}: {{ $item->description }}</li>@endforeach</ul>
<p>Status pencairan: <strong>{{ ucfirst($proposal->disbursement_status) }}</strong></p>
@if($proposal->review_notes)
  <p>Catatan hasil pemeriksaan: {{ $proposal->review_notes }}</p>
@endif
@if($proposal->approved_budget !== null)
  <p>Anggaran yang disetujui: Rp {{ number_format((float) $proposal->approved_budget, 0, ',', '.') }}</p>
@endif
<p>Terima kasih telah mengajukan produk kepada UCIC AI Center.</p>

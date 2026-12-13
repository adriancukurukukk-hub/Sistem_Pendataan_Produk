<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan Pengajuan Produk</title>
  <style>
    body{margin:0;padding:28px;color:#20364c;font:13px/1.5 Arial,sans-serif}header{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px}h1{margin:0;font-size:22px}p{margin:5px 0 0;color:#61758a}.print-button{padding:10px 14px;border:0;border-radius:8px;background:#18578f;color:#fff;font:inherit;font-weight:700;cursor:pointer}.report-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:800px}th,td{padding:9px;border:1px solid #dce5ef;text-align:left;vertical-align:top}th{background:#edf3f9;font-size:11px;text-transform:uppercase;letter-spacing:.04em}td{font-size:12px}.muted{display:block;margin-top:3px;color:#64788c;font-size:10px;white-space:pre-wrap}@media print{body{padding:0}header{margin-bottom:14px}.print-button{display:none}.report-wrap{overflow:visible}table{min-width:0}thead{display:table-header-group}tr{break-inside:avoid}th,td{padding:6px;font-size:9px;-webkit-print-color-adjust:exact;print-color-adjust:exact}}
  </style>
</head>
<body>
  <header><div><h1>Laporan Pengajuan Produk</h1><p>UCIC AI Center · Dicetak {{ now()->format('d/m/Y H:i') }} · {{ $submissions->count() }} data</p></div><button class="print-button" type="button" onclick="window.print()">Cetak laporan</button></header>
  <div class="report-wrap"><table><thead><tr><th>Nomor</th><th>Nama produk</th><th>Pengaju</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Catatan</th></tr></thead><tbody>
    @forelse($submissions as $submission)
      <tr><td>{{ $submission->number }}</td><td>{{ $submission->name }}</td><td>{{ $submission->user?->name ?? '—' }}<span class="muted">{{ $submission->user?->email }}</span></td><td>{{ $submission->technology_category }}</td><td>{{ match($submission->status) { 'waiting_review' => 'Pending', 'under_review', 'testing' => 'Under Review', 'needs_changes' => 'Revision Required', 'approved' => 'Approved', 'rejected' => 'Rejected', default => $submission->status } }}</td><td>{{ $submission->created_at?->format('d/m/Y H:i') }}</td><td>{{ $submission->admin_note ?: '—' }}</td></tr>
    @empty
      <tr><td colspan="7">Tidak ada data yang sesuai dengan filter.</td></tr>
    @endforelse
  </tbody></table></div>
</body>
</html>

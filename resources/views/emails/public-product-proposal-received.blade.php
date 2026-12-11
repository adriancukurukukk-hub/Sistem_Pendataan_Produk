<h1>Pengajuan produk baru</h1>
<p>Ada pengajuan produk baru yang menunggu pemeriksaan.</p>
<dl>
  <dt>Nomor pengajuan</dt><dd>{{ $proposal->period?->month }}-{{ str_pad((string) $proposal->slot, 2, '0', STR_PAD_LEFT) }}</dd>
  <dt>Periode</dt><dd>{{ $proposal->period?->month }}</dd>
  <dt>Nama produk</dt><dd>{{ $proposal->product_name }}</dd>
  <dt>Pengaju</dt><dd>{{ $proposal->name }}</dd>
  <dt>Email</dt><dd>{{ $proposal->email }}</dd>
  <dt>Telepon</dt><dd>{{ $proposal->phone }}</dd>
</dl>
<h2>Kebutuhan yang diajukan</h2>
<ul>@foreach($proposal->items as $item)<li>{{ $item->name }} — Rp {{ number_format((float) $item->requested_amount, 0, ',', '.') }}: {{ $item->description }}</li>@endforeach</ul>
<p><a href="{{ route('admin.proposals.show', $proposal) }}">Buka detail pengajuan</a></p>

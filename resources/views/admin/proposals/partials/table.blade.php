@php
  $proposalSort = $filters['sort'] ?? 'latest';
  $proposalSortQuery = request()->except(['page', 'date', 'sort']);
  $proposalSortUrl = function (string $sortValue) use ($proposalSortQuery): string {
      return route('admin.proposals.index', array_merge($proposalSortQuery, ['sort' => $sortValue]));
  };
  $dateSortTarget = $proposalSort === 'latest' ? 'oldest' : 'latest';
  $productSortTarget = $proposalSort === 'product_asc' ? 'product_desc' : 'product_asc';
  $budgetSortTarget = $proposalSort === 'budget_desc' ? 'budget_asc' : 'budget_desc';
@endphp
<div class="pm-table-wrap">
      <table class="pm-table @if($section === 'all') pm-table-all @endif">
    <thead>
      <tr>
        <th>No.</th>
        <th>
          @if($section === 'all')
            <a class="pm-sort-link" data-sort-field="date" href="{{ $proposalSortUrl($dateSortTarget) }}" aria-label="Urutkan tanggal {{ $dateSortTarget === 'oldest' ? 'terlama ke terbaru' : 'terbaru ke terlama' }}">
              Tanggal <span aria-hidden="true">@if($proposalSort === 'latest')&#8595;@elseif($proposalSort === 'oldest')&#8593;@else&#8597;@endif</span>
            </a>
          @else
            Tanggal
          @endif
        </th>
        <th>
          @if($section === 'all')
            <a class="pm-sort-link" data-sort-field="product" href="{{ $proposalSortUrl($productSortTarget) }}" aria-label="Urutkan nama produk {{ $productSortTarget === 'product_desc' ? 'Z ke A' : 'A ke Z' }}">
              Produk <span aria-hidden="true">@if($proposalSort === 'product_asc')&#8593;@elseif($proposalSort === 'product_desc')&#8595;@else&#8597;@endif</span>
            </a>
          @else
            Produk
          @endif
        </th>
        @if($section === 'all')
          <th>Pengirim</th>
        @else
          <th>Ketua / program studi</th>
          <th>Anggota</th>
        @endif
        <th>
          @if($section === 'all')
            <a class="pm-sort-link" data-sort-field="budget" href="{{ $proposalSortUrl($budgetSortTarget) }}" aria-label="Urutkan anggaran {{ $budgetSortTarget === 'budget_asc' ? 'terendah ke tertinggi' : 'tertinggi ke terendah' }}">
              Anggaran diminta <span aria-hidden="true">@if($proposalSort === 'budget_desc')&#8595;@elseif($proposalSort === 'budget_asc')&#8593;@else&#8597;@endif</span>
            </a>
          @else
            Anggaran diminta
          @endif
        </th>
        @unless($section === 'all')
          <th>Anggaran Rencana Keuangan</th>
        @endunless
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($proposals as $proposal)
        @php($isUnreviewed = $proposal->status === 'pending')
        @php($proposalStatusLabel = match($proposal->status) {
          'under_review', 'revision_requested' => 'Ditunda',
          'accepted' => 'Diterima',
          'rejected' => 'Ditolak',
          default => '—',
        })
        <tr class="{{ $isUnreviewed ? 'pm-row-unreviewed' : 'pm-row-reviewed' }}">
          <td>{{ $proposals->firstItem() + $loop->index }}</td>
          <td>{{ $proposal->created_at?->format('d/m/Y') }}<small>{{ $proposal->created_at?->format('H:i') }}</small></td>
          <td><strong>{{ $proposal->product_name }}</strong><small>{{ \Illuminate\Support\Str::limit($proposal->description, 100) }}</small></td>
          <td>
            <strong>{{ $proposal->team_leader ?: $proposal->name }}</strong>
            @unless($section === 'all')
              <small>{{ $proposal->affiliation ?: ($proposal->study_program ?: 'Asal pengaju belum dicantumkan') }}</small>
              <small>{{ $proposal->email }}</small>
            @endunless
          </td>
          @unless($section === 'all')
            <td>{{ $proposal->team_members ?: '—' }}</td>
          @endunless
          <td>Rp{{ number_format((float) $proposal->requested_total, 0, ',', '.') }}</td>
          @unless($section === 'all')
            <td>
              @if($proposal->approved_budget !== null)
                Rp{{ number_format((float) $proposal->approved_budget, 0, ',', '.') }}
              @else
                Belum ditetapkan
              @endif
            </td>
          @endunless
          <td>
            <div class="pm-status-cell">
              @if($proposal->status === 'pending')
                <span class="pm-status-placeholder" aria-label="Belum diperiksa">—</span>
              @else
                <span class="pm-status {{ in_array($proposal->status, ['under_review', 'revision_requested'], true) ? 'under_review' : $proposal->status }}">{{ $proposalStatusLabel }}</span>
                @if($section === 'all' && $proposal->status === 'accepted')
                  <span class="pm-registration-indicator {{ $proposal->registered_product_id ? 'is-registered' : 'is-unregistered' }}" role="img" aria-label="{{ $proposal->registered_product_id ? 'Sudah dimasukkan ke Pendataan Produk' : 'Belum dimasukkan ke Pendataan Produk' }}" title="{{ $proposal->registered_product_id ? 'Sudah dimasukkan ke Pendataan Produk' : 'Belum dimasukkan ke Pendataan Produk' }}"></span>
                @endif
              @endif
            </div>
            @if($proposal->archived_at)<small>Diarsipkan {{ $proposal->archived_at->format('d/m/Y') }}</small>@endif
          </td>
          @if($section === 'all')
            <td>
              <div class="pm-row-actions">
                <a class="pm-detail-link {{ $proposal->status === 'pending' ? 'unreviewed' : 'reviewed' }}" href="{{ route('admin.proposals.show', $proposal) }}" aria-label="Lihat detail pengajuan {{ $proposal->product_name }}">Detail</a>
                @if($proposal->status === 'accepted' && !$proposal->registered_product_id)
                  <form method="POST" action="{{ route('admin.proposals.registration.update', $proposal) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="registration_status" value="registered">
                    <button type="submit" class="pm-register-link">Tandai terdaftar</button>
                  </form>
                @endif
              </div>
            </td>
          @else
            <td>
            <div class="pm-actions">
              <a class="btn btn-light" href="{{ route('admin.proposals.show', $proposal) }}">Periksa</a>
              @if(!$proposal->archived_at && in_array($proposal->status, ['accepted', 'rejected']))
                <form method="POST" action="{{ route('admin.proposals.archive.store', $proposal) }}" onsubmit="return confirm('Arsipkan pengajuan ini? Riwayat tetap tersimpan.')">
                  @csrf
                  @method('PATCH')
                  <button class="btn btn-light">Arsipkan</button>
                </form>
              @endif
            </div>
            </td>
          @endif
        </tr>
      @empty
        <tr><td class="pm-empty" colspan="{{ $section === 'all' ? 7 : 9 }}">Belum ada pengajuan yang sesuai filter.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="pm-pagination">{{ $proposals->links() }}</div>

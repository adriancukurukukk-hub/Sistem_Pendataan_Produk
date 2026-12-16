<style>
  .fw{--fw-ink:#193652;--fw-blue:#175b91;--fw-muted:#70839a;--fw-line:#dce6f0;--fw-bg:#f3f7fb;color:var(--fw-ink)}
  .fw *{box-sizing:border-box}
  .fw input,.fw select,.fw textarea{min-height:42px;padding:10px 12px;border:1px solid var(--fw-line);border-radius:10px;background:#fff;color:var(--fw-ink);font:inherit}
  .fw input:focus,.fw select:focus,.fw textarea:focus{outline:3px solid #c6e2f8;border-color:#4d91c7}
  .fw-total-card,.fw-panel{border:1px solid var(--fw-line);border-radius:16px;background:#fff;box-shadow:0 8px 24px #173f5b0a}
  .fw-approved-panel{margin:0 0 14px;padding:16px 18px;border:1px solid var(--fw-line);border-radius:14px;background:#fff}
  .fw-approved-panel h3{margin:0 0 4px;font-size:16px}
  .fw-approved-plan{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;padding:12px 0;border-top:1px solid var(--fw-line)}
  .fw-approved-plan:first-of-type{margin-top:12px}
  .fw-approved-plan strong{display:block}
  .fw-approved-plan small{display:block;margin-top:4px;color:var(--fw-muted)}
  .fw-approved-plan b{white-space:nowrap;color:var(--fw-blue)}
  .fw-plan-form{display:grid;gap:10px;margin-top:12px}
  .fw-plan-table{width:100%;border-collapse:collapse;min-width:720px}
  .fw-plan-table th,.fw-plan-table td{padding:8px;border-bottom:1px solid var(--fw-line);text-align:left;font-size:11px}
  .fw-plan-table th{background:#f4f8fc;color:#587089}
  .fw-plan-table input,.fw-plan-table select{width:100%;min-width:80px;min-height:34px;padding:6px 8px}
  .fw-plan-total{display:flex;justify-content:flex-end;color:var(--fw-blue);font-weight:800}
  .fw-server-alert{margin:0 0 12px;padding:11px 13px;border:1px solid var(--fw-line);border-radius:10px;font-size:12px}
  .fw-server-alert.success{border-color:#bfe5cf;background:#effaf3;color:#187746}
  .fw-server-alert.error{border-color:#f2c5c2;background:#fff4f3;color:#a93226}
  .fw-total-card{display:grid;width:min(100%,340px);gap:8px;margin:12px 0 14px;padding:16px 18px}
  .fw-total-card span,.fw-total-card small{color:var(--fw-muted);font-size:12px}
  .fw-total-card strong{color:var(--fw-blue);font-size:clamp(20px,2.2vw,26px);font-variant-numeric:tabular-nums}
  .fw-panel{padding:clamp(15px,2vw,22px);min-width:0}
  .fw-panel-heading{display:flex;align-items:center;justify-content:space-between;gap:14px}
  .fw-panel h3{margin:0 0 5px;font-size:17px}
  .fw-sub{margin:0;color:var(--fw-muted);font-size:12px;line-height:1.55}
  .fw-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:40px;padding:9px 14px;border:1px solid var(--fw-line);border-radius:10px;background:#fff;color:var(--fw-blue);font:inherit;font-weight:750;cursor:pointer;text-decoration:none;transition:background .2s ease,transform .2s ease}
  .fw-btn:hover{transform:translateY(-1px);background:#f1f7fb}
  .fw-btn.primary{border-color:var(--fw-blue);background:var(--fw-blue);color:#fff}
  .fw-btn.primary:hover{background:#124a76}
  .fw-btn.danger{border-color:#f0d1cf;color:#a73832}
  .fw-filter{display:flex;align-items:end;gap:10px;flex-wrap:wrap;margin:18px 0 14px}
  .fw-filter label{display:grid;min-width:150px;gap:5px;color:#35526b;font-size:11px;font-weight:750}
  .fw-filter .fw-search-label{flex:1;min-width:min(100%,250px)}
  .fw-calendar-filter{min-width:145px!important}
  .fw-calendar-control{position:relative;display:block;width:42px;height:42px}
  .fw-calendar-button{position:relative;display:grid;width:42px;height:42px;place-items:center;padding:0;border:1px solid var(--fw-line);border-radius:10px;background:#fff;color:var(--fw-blue);cursor:pointer;transition:background .18s ease,border-color .18s ease,transform .18s ease}
  .fw-calendar-button:hover{transform:translateY(-1px);border-color:#a9c7df;background:#f3f8fc}
  .fw-calendar-button svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
  .fw-calendar-input{position:absolute;top:0;left:0;width:1px!important;height:1px!important;min-height:1px!important;padding:0!important;border:0!important;opacity:0;pointer-events:none}
  .fw-search-control{position:relative}
  .fw-search-control input{width:100%;padding-right:46px}
  .fw-search-button{position:absolute;top:4px;right:4px;display:grid;width:34px;height:34px;place-items:center;padding:0;border:0;border-radius:8px;background:var(--fw-blue);color:#fff;cursor:pointer}
  .fw-search-button svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
  .fw-table-wrap{overflow:auto;border:1px solid var(--fw-line);border-radius:12px}
  .fw-table{width:100%;min-width:920px;border-collapse:collapse}
  .fw-table th,.fw-table td{padding:12px;text-align:left;vertical-align:top;border-bottom:1px solid var(--fw-line);font-size:12px}
  .fw-table th{background:#f4f8fc;color:#587089;white-space:nowrap}
  .fw-table tbody tr:last-child td{border-bottom:0}
  .fw-table td small{display:block;margin-top:4px;color:var(--fw-muted)}
  .fw-sort-control{display:inline-flex;align-items:center;gap:6px;padding:0;border:0;background:transparent;color:inherit;font:inherit;font-weight:inherit;white-space:nowrap;cursor:pointer}
  .fw-sort-control span{color:var(--fw-blue);font-size:12px;font-weight:700;letter-spacing:-2px}
  .fw-actions-cell{white-space:nowrap}
  .fw-actions-cell .fw-btn{min-height:31px;padding:5px 8px;font-size:11px}
  .fw-empty{text-align:center!important;padding:28px!important;color:var(--fw-muted)}
  .fw-pagination{display:flex;align-items:center;justify-content:flex-end;gap:8px;margin-top:13px;color:var(--fw-muted);font-size:12px}
  .fw-pagination[hidden]{display:none}
  .fw-expense-dialog{width:min(780px,calc(100vw - 28px));max-width:none;max-height:90dvh;padding:0;border:1px solid var(--fw-line);border-radius:18px;background:#fff;color:var(--fw-ink);box-shadow:0 24px 70px #10285047}
  .fw-expense-dialog::backdrop{background:#08182c85;backdrop-filter:blur(5px)}
  .fw-dialog-head{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:18px 22px;border-bottom:3px solid #ffd253;background:linear-gradient(115deg,#123d61,#1d6696);color:#fff}
  .fw-dialog-head h2{margin:0;color:#fff;font-size:18px}
  .fw-dialog-head p{margin:5px 0 0;color:#d3e5f5;font-size:12px}
  .fw-dialog-close{display:grid;flex:none;width:36px;height:36px;place-items:center;border:1px solid #ffffff66;border-radius:10px;background:#ffffff1f;color:#fff;font-size:24px;line-height:1;cursor:pointer}
  .fw-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;max-height:calc(90dvh - 82px);overflow:auto;margin:0;padding:20px}
  .fw-form label{display:grid;min-width:0;gap:6px;color:#35526b;font-size:12px;font-weight:700}
  .fw-form .wide,.fw-form .fw-actions{grid-column:1/-1}
  .fw-form input,.fw-form select,.fw-form textarea{width:100%;min-width:0}
  .fw-form textarea{resize:vertical}
  .fw-expense-details{grid-column:1/-1;display:grid;grid-template-columns:minmax(0,1.5fr) minmax(180px,.7fr);align-items:start;gap:12px}
  .fw-items{display:grid;gap:9px;padding:12px;border:1px solid var(--fw-line);border-radius:12px;background:#f7fafd}
  .fw-items-head{display:flex;align-items:center;justify-content:space-between;gap:10px}
  .fw-items-head strong{font-size:13px}
  .fw-item-row{display:grid;grid-template-columns:minmax(145px,1.3fr) minmax(125px,1fr) 86px auto;align-items:end;gap:10px}
  .fw-item-row label{display:grid;gap:6px;color:#35526b;font-size:12px;font-weight:700}
  .fw-item-row input{width:100%}
  .fw-items-total{margin:0;text-align:right;color:var(--fw-blue);font-weight:800}
  .fw-actions{display:flex;justify-content:flex-end;gap:9px;flex-wrap:wrap}
  #fwExpenseDialog .fw-actions #fwSaveExpense{display:inline-flex!important;visibility:visible!important;opacity:1!important;border:1px solid #175b91!important;background:#175b91!important;color:#fff!important}
  #fwExpenseDialog .fw-actions #fwSaveExpense:disabled{opacity:.7!important;cursor:wait}
  .fw-alert{grid-column:1/-1;margin:0;padding:0 20px 16px;color:#a73832;font-size:12px}
  .fw-alert:empty{display:none}
  .fw-expense-dialog .fw-form+.fw-alert{padding-left:20px}
  .fw-report-toolbar{display:flex;align-items:center}
  .fw-report-toolbar label{display:flex;align-items:center;gap:8px;color:#5d7187;font-size:11px;font-weight:700;white-space:nowrap}
  .fw-report-toolbar select{width:88px;min-height:34px;padding:6px 9px;border:1px solid #dce6f0;border-radius:9px;background:#fff;color:#193652;font:inherit;font-size:12px}
  .fw-total-card,.fw-panel,.fw-approved-panel,.fw-table-wrap{position:relative;border-color:#d8e5f1}
  .fw-total-card::before,.fw-panel::before,.fw-approved-panel::before,.fw-table-wrap::before{position:absolute;top:0;right:12px;left:12px;height:2px;border-radius:999px;background:linear-gradient(90deg,rgba(31,102,153,.55),rgba(91,158,197,.44),rgba(239,199,91,.38));content:"";pointer-events:none}
  @media(max-width:700px){.fw-expense-details{grid-template-columns:1fr}.fw-item-row{grid-template-columns:repeat(2,minmax(0,1fr))}.fw-item-row .fw-remove-item{grid-column:1/-1}}
  @media(max-width:600px){.fw-panel-heading{align-items:flex-start}.fw-panel-heading .fw-btn{flex:none}.fw-form{grid-template-columns:1fr}.fw-form .wide,.fw-form .fw-actions,.fw-expense-details{grid-column:1}.fw-report-toolbar label{gap:5px}.fw-report-toolbar select{width:76px}}
</style>

<div class="fw" id="financeWorkspace">
  <section class="fw-total-card" aria-live="polite">
    <span>Total pengeluaran tahun <b id="fwYearLabel">{{ request('year', now()->year) }}</b></span>
    <strong id="fwTotal">Rp{{ number_format((float) $initialExpenseTotal, 0, ',', '.') }}</strong>
  </section>
  @if(session('success'))<p class="fw-server-alert success" role="status">{{ session('success') }}</p>@endif
  @if($errors->any())<p class="fw-server-alert error" role="alert">{{ $errors->first() }}</p>@endif

  @if($approvedProductPlans->isNotEmpty())
    <section class="fw-approved-panel" aria-labelledby="fwApprovedPlanTitle">
      <h3 id="fwApprovedPlanTitle">Penetapan anggaran pengajuan yang diterima</h3>
      <p class="fw-sub">Hanya produk yang sudah terdaftar di katalog yang dapat ditetapkan anggarannya. Keputusan diterima belum mencatat pencairan atau pengeluaran.</p>
      @foreach($approvedProductPlans as $plan)
        <div class="fw-approved-plan">
          <div style="width:100%">
            @php($planFinalTotal = $plan->approvedItems->isNotEmpty() ? (float) $plan->approvedItems->sum('total_amount') : (float) $plan->items->sum('requested_amount'))
            <div class="fw-panel-heading"><div><strong>{{ $plan->product_name }}</strong><small>Produk terdaftar · #{{ $plan->registered_product_id }}</small></div><b>Anggaran final: Rp{{ number_format($planFinalTotal, 0, ',', '.') }}</b></div>
            @php($planItems = $plan->approvedItems->isNotEmpty() ? $plan->approvedItems : $plan->items->map(fn ($item) => (object) ['public_product_proposal_item_id' => $item->id, 'name' => $item->name, 'quantity' => 1, 'unit_price' => $item->requested_amount, 'description' => $item->description]))
            <form class="fw-plan-form" method="POST" action="{{ route('admin.proposals.items.update', $plan) }}" data-plan-budget="{{ $plan->id }}">
              @csrf @method('PATCH')
              <div class="fw-table-wrap"><table class="fw-plan-table"><thead><tr><th>Item diajukan</th><th>Item anggaran</th><th>Jumlah</th><th>Harga satuan</th><th>Total</th><th>Aksi</th></tr></thead><tbody>
                @foreach($planItems as $index => $item)
                  <tr data-plan-row>
                    <td><select name="items[{{ $index }}][requested_item_id]"><option value="">Item tambahan</option>@foreach($plan->items as $source)<option value="{{ $source->id }}" @selected(($item->public_product_proposal_item_id ?? null) === $source->id)>{{ $source->name }} · maks Rp{{ number_format((float) $source->requested_amount, 0, ',', '.') }}</option>@endforeach</select></td>
                    <td><input name="items[{{ $index }}][name]" value="{{ $item->name }}" maxlength="255" required><input type="hidden" name="items[{{ $index }}][description]" value="{{ $item->description ?? '' }}"></td>
                    <td><input name="items[{{ $index }}][quantity]" type="number" min="1" step="1" value="{{ $item->quantity }}" required></td>
                    <td><input name="items[{{ $index }}][unit_price]" type="number" min="0" step="0.01" value="{{ $item->unit_price }}" required></td>
                    <td data-plan-total>Rp0</td>
                    <td><button type="button" class="fw-btn danger" data-remove-plan-item>Hapus</button></td>
                  </tr>
                @endforeach
              </tbody></table></div>
              <div class="fw-panel-heading"><button type="button" class="fw-btn" data-add-plan-item>+ Tambah item</button><strong class="fw-plan-total">Total final: <span data-plan-grand-total>Rp0</span></strong></div>
              <button type="submit" class="fw-btn primary">Simpan anggaran di Rencana Keuangan</button>
            </form>
          </div>
        </div>
      @endforeach
    </section>
  @endif

  <section class="fw-panel" aria-labelledby="fwExpenseTitle">
    <div class="fw-panel-heading">
      <div><h3 id="fwExpenseTitle">Catatan pengeluaran</h3></div>
      <button type="button" id="fwAddExpense" class="fw-btn primary"><span aria-hidden="true">+</span> Pengeluaran</button>
    </div>
    <div class="fw-filter">
      <input id="fwExpenseYear" type="hidden" value="{{ request('date_from') ? substr(request('date_from'), 0, 4) : request('year', now()->year) }}">
      <label class="fw-calendar-filter"><span>Tanggal laporan</span><span class="fw-calendar-control"><button id="fwExpenseDateButton" class="fw-calendar-button" type="button" aria-label="Buka kalender tanggal laporan"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18"></path></svg></button><input id="fwExpenseDate" class="fw-calendar-input" type="date" aria-label="Pilih tanggal, bulan, dan tahun laporan" value="{{ request('date_from') === request('date_to') ? request('date_from') : '' }}"></span></label>
      <label class="fw-search-label">Pencarian<div class="fw-search-control"><input type="search" id="fwExpenseSearch" placeholder="Nomor atau produk"><button type="button" id="fwExpenseSearchButton" class="fw-search-button" aria-label="Cari pengeluaran"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg></button></div></label>
    </div>
    <div class="fw-table-wrap">
      <table class="fw-table">
        <thead><tr><th>No.</th><th><button type="button" class="fw-sort-control" data-sort-expenses="expense_date" aria-label="Urutkan tanggal">Tanggal <span aria-hidden="true">↑↓</span></button></th><th><button type="button" class="fw-sort-control" data-sort-expenses="product_name" aria-label="Urutkan produk">Produk <span aria-hidden="true">↑↓</span></button></th><th>Item</th><th>Jumlah</th><th><button type="button" class="fw-sort-control" data-sort-expenses="unit_price" aria-label="Urutkan harga satuan">Harga satuan <span aria-hidden="true">↑↓</span></button></th><th><button type="button" class="fw-sort-control" data-sort-expenses="total_amount" aria-label="Urutkan total">Total <span aria-hidden="true">↑↓</span></button></th><th>Aksi</th><th><button type="button" class="fw-sort-control" data-sort-expenses="category" aria-label="Urutkan kategori">Kategori <span aria-hidden="true">↑↓</span></button></th><th>Bukti transaksi</th></tr></thead>
        <tbody id="fwExpenseRows">
          @forelse($initialExpenseRows as $index => $expense)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ data_get($expense, 'expense_date', '—') }}</td>
              <td>{{ data_get($expense, 'proposal.product_name') ?: (data_get($expense, 'product_name') ?: (data_get($expense, 'activity_name') ?: 'Tanpa produk terdaftar')) }}<small>{{ data_get($expense, 'source') === 'proposal' ? 'Pengajuan' : 'Langsung' }}</small></td>
              <td>{{ data_get($expense, 'item_name', '—') }}</td>
              <td>{{ data_get($expense, 'quantity', 0) }}</td>
              <td>Rp{{ number_format((float) data_get($expense, 'unit_price', 0), 0, ',', '.') }}</td>
              <td>Rp{{ number_format((float) data_get($expense, 'total_amount', 0), 0, ',', '.') }}</td>
              <td class="fw-actions-cell"><button type="button" class="fw-btn" data-edit-expense="{{ data_get($expense, 'id') }}">Ubah</button> <button type="button" class="fw-btn danger" data-delete-expense="{{ data_get($expense, 'id') }}">Hapus</button></td>
              <td>{{ data_get($expense, 'category', 'Operasional') }}</td>
              <td>@if(data_get($expense, 'receipt_path'))<a href="{{ url('/api/finance/admin/expenses/' . data_get($expense, 'id') . '/receipt') }}" target="_blank" rel="noopener">Buka bukti</a>@else—@endif</td>
            </tr>
          @empty
            <tr><td colspan="10" class="fw-empty">Belum ada pengeluaran yang tercatat pada tahun ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="fw-pagination" id="fwExpensePagination" @if($initialExpenseLastPage <= 1) hidden @endif>
      <button type="button" class="fw-btn" id="fwExpensePrevious">Sebelumnya</button>
      <span id="fwExpensePageLabel">Halaman 1 dari {{ $initialExpenseLastPage }}</span>
      <button type="button" class="fw-btn" id="fwExpenseNext">Berikutnya</button>
    </div>
  </section>
</div>

<dialog id="fwExpenseDialog" class="fw-expense-dialog" aria-labelledby="fwExpenseDialogTitle">
    <div class="fw-dialog-head"><div><h2 id="fwExpenseDialogTitle">Catat pengeluaran</h2><p>Lengkapi informasi transaksi. Bukti transaksi dapat dilampirkan jika tersedia.</p></div><button type="button" id="fwCloseExpense" class="fw-dialog-close" aria-label="Tutup">&times;</button></div>
  <form id="fwExpenseForm" class="fw-form" enctype="multipart/form-data">
    <input type="hidden" name="expense_id">
    <div class="fw-expense-details">
      <div class="fw-items"><div class="fw-items-head"><strong>Item pengeluaran</strong><button type="button" class="fw-btn" id="fwAddItem">+ Tambah item</button></div><div id="fwItemRows"></div><p class="fw-items-total">Total: <span id="fwItemsTotal">Rp0</span></p></div>
      <label>Kategori<select name="category" required><option value="Produk baru">Produk baru</option><option value="Perbaikan kerusakan">Perbaikan kerusakan</option><option value="Peningkatan fitur">Peningkatan fitur</option><option value="Perawatan rutin">Perawatan rutin</option></select></label>
    </div>
    <label>Tanggal transaksi<input name="expense_date" type="date" value="{{ now()->format('Y-m-d') }}" required></label>
    <label class="wide">Keterangan<textarea name="description" rows="3" maxlength="5000" required></textarea></label>
    <label class="wide">Bukti transaksi (opsional)<input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp"></label>
    <div class="fw-actions"><button id="fwSaveExpense" class="fw-btn primary" type="submit">Simpan saja</button></div>
  </form>
  <p id="fwExpenseError" class="fw-alert" role="status" aria-live="polite"></p>
</dialog>

<script>
window.__initialExpenseRows = @json($initialExpenseRows);
window.__financePlanSources = @json($approvedProductPlans->mapWithKeys(fn ($proposal) => [$proposal->id => $proposal->items->map(fn ($item) => ['id' => $item->id, 'name' => $item->name, 'amount' => $item->requested_amount])->values()])->all());
</script>
@push('scripts')
<script>
(() => {
  const root = document.getElementById('financeWorkspace');
  if (!root) return;

  const $ = (id) => document.getElementById(id);
  const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character]));
  const formatMoney = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Number(value || 0));
  const expenseForm = $('fwExpenseForm');
  const itemRows = $('fwItemRows');
  const expenseDialog = $('fwExpenseDialog');
  const expenseSearch = $('fwExpenseSearch');
  const expenseRows = $('fwExpenseRows');
  let expenses = window.__initialExpenseRows || [];
  let currentPage = 1;
  let lastPage = {{ $initialExpenseLastPage }};
  let sortDirection = 'desc';
  let sortField = 'expense_date';
  let expenseLoadController = null;
  let searchTimer;

  const addItemRow = (item = {}) => {
    const row = document.createElement('div');
    row.className = 'fw-item-row';
    const index = itemRows.querySelectorAll('.fw-item-row').length;
    row.innerHTML = `<label>Nama item<input name="items[${index}][name]" maxlength="255" value="${escapeHtml(item.item_name ?? item.name ?? '')}" required></label><label>Harga satuan (Rp)<input name="items[${index}][unit_price]" type="number" min="0" step="1" value="${escapeHtml(item.unit_price ?? '')}" required></label><label>Jumlah<input name="items[${index}][quantity]" type="number" min="1" step="1" value="${escapeHtml(item.quantity ?? 1)}" required></label><button type="button" class="fw-btn danger fw-remove-item">Hapus</button>`;
    itemRows.append(row);
    updateItemsTotal();
  };

  const updateItemsTotal = () => {
    const rows = [...itemRows.querySelectorAll('.fw-item-row')];
    $('fwItemsTotal').textContent = formatMoney(rows.reduce((total, row) => total + Number(row.querySelector('[name$="[quantity]"]').value || 0) * Number(row.querySelector('[name$="[unit_price]"]').value || 0), 0));
    itemRows.querySelectorAll('.fw-remove-item').forEach((button) => { button.disabled = rows.length === 1; });
  };

  const renderRows = () => {
    expenseRows.innerHTML = expenses.length ? expenses.map((expense, index) => {
      const relatedName = expense.proposal?.product_name || expense.product_name || expense.activity_name || 'Tanpa produk terdaftar';
      const receipt = expense.receipt_path
        ? `<a href="${APP.api}/finance/admin/expenses/${expense.id}/receipt" target="_blank" rel="noopener">Buka bukti</a>`
        : '—';

      return `<tr>
        <td>${((currentPage - 1) * 20) + index + 1}</td>
        <td>${escapeHtml(expense.expense_date)}</td>
        <td>${escapeHtml(relatedName)}<small>${expense.source === 'proposal' ? 'Pengajuan' : 'Langsung'}</small></td>
        <td>${escapeHtml(expense.item_name)}</td>
        <td>${escapeHtml(expense.quantity)}</td>
        <td>${formatMoney(expense.unit_price)}</td>
        <td>${formatMoney(expense.total_amount)}</td>
        <td class="fw-actions-cell"><button type="button" class="fw-btn" data-edit-expense="${expense.id}">Ubah</button> <button type="button" class="fw-btn danger" data-delete-expense="${expense.id}">Hapus</button></td>
        <td>${escapeHtml(expense.category)}</td><td>${receipt}</td>
      </tr>`;
    }).join('') : '<tr><td colspan="10" class="fw-empty">Belum ada pengeluaran yang cocok.</td></tr>';

    $('fwExpensePagination').hidden = lastPage <= 1;
    $('fwExpensePageLabel').textContent = `Halaman ${currentPage} dari ${lastPage}`;
    $('fwExpensePrevious').disabled = currentPage <= 1;
    $('fwExpenseNext').disabled = currentPage >= lastPage;
  };

  const loadExpenses = async (resetPage = false) => {
    if (resetPage) currentPage = 1;
    expenseLoadController?.abort();
    expenseLoadController = new AbortController();
    const controller = expenseLoadController;
    const query = new URLSearchParams({
      year: $('fwExpenseYear').value,
      search: expenseSearch.value,
      direction: sortDirection,
      sort: sortField,
      page: String(currentPage),
    });
    if ($('fwExpenseDate').value) {
      query.set('date_from', $('fwExpenseDate').value);
      query.set('date_to', $('fwExpenseDate').value);
    }

    try {
      const response = await api(`/finance/admin/expenses?${query}`, { signal: controller.signal });
      if (controller !== expenseLoadController) return;
      const page = response.data;
      expenses = Array.isArray(page?.data) ? page.data : [];
      currentPage = Number(page?.current_page || 1);
      lastPage = Number(page?.last_page || 1);
      $('fwTotal').textContent = formatMoney(response.year_total || 0);
      $('fwYearLabel').textContent = $('fwExpenseYear').value;
      renderRows();
    } catch (error) {
      if (error.name === 'AbortError' || controller !== expenseLoadController) return;
      expenseRows.innerHTML = `<tr><td colspan="10" class="fw-empty">${escapeHtml(error.message || 'Pengeluaran gagal dimuat.')}</td></tr>`;
    }
  };

  const resetExpenseForm = () => {
    expenseForm.reset();
    expenseForm.elements.expense_id.value = '';
    expenseForm.elements.expense_date.value = '{{ now()->format('Y-m-d') }}';
    expenseForm.elements.receipt.required = false;
    itemRows.innerHTML = '';
    addItemRow();
    $('fwSaveExpense').hidden = false;
    $('fwSaveExpense').disabled = false;
    $('fwExpenseError').textContent = '';
    $('fwExpenseDialogTitle').textContent = 'Catat pengeluaran';
  };

  document.querySelectorAll('[data-plan-budget]').forEach((form) => {
    const tbody = form.querySelector('tbody');
    const sources = window.__financePlanSources?.[form.dataset.planBudget] || [];
    const reindexRows = () => tbody.querySelectorAll('[data-plan-row]').forEach((row, index) => {
      row.querySelectorAll('[name^="items["]').forEach((input) => {
        input.name = input.name.replace(/^items\[\d+\]/, `items[${index}]`);
      });
    });
    const recalculate = () => {
      let total = 0;
      tbody.querySelectorAll('[data-plan-row]').forEach((row) => {
        const quantity = Number(row.querySelector('[name$="[quantity]"]').value || 0);
        const price = Number(row.querySelector('[name$="[unit_price]"]').value || 0);
        const lineTotal = quantity * price;
        total += lineTotal;
        row.querySelector('[data-plan-total]').textContent = formatMoney(lineTotal);
      });
      form.querySelector('[data-plan-grand-total]').textContent = formatMoney(total);
      tbody.querySelectorAll('[data-remove-plan-item]').forEach((button) => { button.disabled = tbody.querySelectorAll('[data-plan-row]').length === 1; });
    };
    form.addEventListener('input', recalculate);
    form.addEventListener('click', (event) => {
      if (event.target.closest('[data-add-plan-item]')) {
        const index = tbody.querySelectorAll('[data-plan-row]').length;
        const options = `<option value="">Item tambahan</option>${sources.map((source) => `<option value="${source.id}">${escapeHtml(source.name)} · maks ${formatMoney(source.amount)}</option>`).join('')}`;
        tbody.insertAdjacentHTML('beforeend', `<tr data-plan-row><td><select name="items[${index}][requested_item_id]">${options}</select></td><td><input name="items[${index}][name]" maxlength="255" required><input type="hidden" name="items[${index}][description]" value=""></td><td><input name="items[${index}][quantity]" type="number" min="1" step="1" value="1" required></td><td><input name="items[${index}][unit_price]" type="number" min="0" step="0.01" value="0" required></td><td data-plan-total>${formatMoney(0)}</td><td><button type="button" class="fw-btn danger" data-remove-plan-item>Hapus</button></td></tr>`);
        recalculate();
      }
      if (event.target.closest('[data-remove-plan-item]') && tbody.querySelectorAll('[data-plan-row]').length > 1) {
        event.target.closest('[data-plan-row]').remove();
        reindexRows();
        recalculate();
      }
    });
    recalculate();
  });

  renderRows();
  $('fwAddItem').addEventListener('click', () => addItemRow());
  itemRows.addEventListener('input', updateItemsTotal);
  itemRows.addEventListener('click', (event) => {
    if (event.target.closest('.fw-remove-item') && itemRows.querySelectorAll('.fw-item-row').length > 1) {
      event.target.closest('.fw-item-row').remove();
      itemRows.querySelectorAll('.fw-item-row').forEach((row, index) => {
        row.querySelector('[name$="[name]"]').name = `items[${index}][name]`;
        row.querySelector('[name$="[quantity]"]').name = `items[${index}][quantity]`;
        row.querySelector('[name$="[unit_price]"]').name = `items[${index}][unit_price]`;
      });
      updateItemsTotal();
    }
  });
  $('fwAddExpense').addEventListener('click', () => {
    resetExpenseForm();
    expenseDialog.showModal();
    itemRows.querySelector('[name$="[name]"]')?.focus();
  });
  $('fwCloseExpense').addEventListener('click', () => expenseDialog.close());
  $('fwYearLabel').textContent = $('fwExpenseYear').value;
  $('fwExpenseDate').addEventListener('change', () => {
    if ($('fwExpenseDate').value) {
      $('fwExpenseYear').value = $('fwExpenseDate').value.slice(0, 4);
    } else {
      $('fwExpenseYear').value = String(new Date().getFullYear());
    }
    loadExpenses(true);
  });
  $('fwExpenseDateButton').addEventListener('click', () => {
    const datePicker = $('fwExpenseDate');
    try {
      if (typeof datePicker.showPicker === 'function') {
        datePicker.showPicker();
      } else {
        datePicker.focus();
        datePicker.click();
      }
    } catch (error) {
      datePicker.focus();
      datePicker.click();
    }
  });
  if ($('fwExpenseDate').value) {
    loadExpenses(true);
  }
  expenseSearch.addEventListener('input', () => {
    window.clearTimeout(searchTimer);
    searchTimer = window.setTimeout(() => loadExpenses(true), 260);
  });
  expenseSearch.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
      event.preventDefault();
      window.clearTimeout(searchTimer);
      loadExpenses(true);
    }
  });
  $('fwExpenseSearchButton').addEventListener('click', () => loadExpenses(true));
  root.querySelectorAll('[data-sort-expenses]').forEach((button) => button.addEventListener('click', (event) => {
    const field = event.currentTarget.dataset.sortExpenses;
    sortDirection = sortField === field ? (sortDirection === 'desc' ? 'asc' : 'desc') : (field === 'expense_date' ? 'desc' : 'asc');
    sortField = field;
    root.querySelectorAll('[data-sort-expenses]').forEach((sortButton) => {
      const active = sortButton.dataset.sortExpenses === sortField;
      sortButton.querySelector('span').textContent = active ? (sortDirection === 'desc' ? '↓' : '↑') : '↑↓';
      sortButton.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
    loadExpenses(true);
  }));
  $('fwExpensePrevious').addEventListener('click', () => {
    if (currentPage > 1) {
      currentPage -= 1;
      loadExpenses();
    }
  });
  $('fwExpenseNext').addEventListener('click', () => {
    if (currentPage < lastPage) {
      currentPage += 1;
      loadExpenses();
    }
  });

  expenseRows.addEventListener('click', async (event) => {
    const editButton = event.target.closest('[data-edit-expense]');
    const deleteButton = event.target.closest('[data-delete-expense]');

    if (editButton) {
      const expense = expenses.find((row) => String(row.id) === editButton.dataset.editExpense);
      if (!expense) return;
      resetExpenseForm();
      expenseForm.elements.expense_id.value = expense.id;
      for (const fieldName of ['category', 'expense_date', 'description']) {
        if (expenseForm.elements[fieldName]) expenseForm.elements[fieldName].value = expense[fieldName] ?? '';
      }
      itemRows.innerHTML = '';
      addItemRow(expense);
      expenseForm.elements.receipt.required = false;
      $('fwSaveExpense').hidden = false;
      $('fwSaveExpense').disabled = false;
      $('fwExpenseDialogTitle').textContent = 'Ubah pengeluaran';
      expenseDialog.showModal();
      itemRows.querySelector('[name$="[name]"]')?.focus();
      return;
    }

    if (deleteButton && await confirmDialog('Hapus transaksi pengeluaran ini?')) {
      try {
        await api(`/finance/admin/expenses/${deleteButton.dataset.deleteExpense}`, { method: 'DELETE' });
        await loadExpenses(currentPage > 1 && expenses.length === 1);
        toast('Pengeluaran dihapus.');
      } catch (error) {
        toast(error.message, 'error');
      }
    }
  });

  expenseForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    $('fwExpenseError').textContent = '';
    const expenseId = expenseForm.elements.expense_id.value;
    const body = new FormData(expenseForm);
    body.delete('expense_id');
    if (expenseId) body.set('_method', 'PUT');
    const submitButton = event.submitter;
    if (submitButton) submitButton.disabled = true;

    try {
      await api(`/finance/admin/expenses${expenseId ? `/${expenseId}` : ''}`, { method: 'POST', body });
      resetExpenseForm();
      expenseDialog.close();
      await loadExpenses(true);
      toast(expenseId ? 'Pengeluaran diperbarui.' : 'Pengeluaran berhasil disimpan.');
    } catch (error) {
      $('fwExpenseError').textContent = error.message || 'Pengeluaran gagal disimpan.';
    } finally {
      if (submitButton) submitButton.disabled = false;
    }
  });
})();
</script>
@endpush

@extends('layouts.app')

@section('title', auth()->user()->isAdministrator() ? 'Rencana Keuangan' : 'Pengajuan Keuangan')
@section('heading', auth()->user()->isAdministrator() ? 'Rencana Keuangan' : 'Pengajuan Keuangan')
@section('page-class', 'page-finance')

@push('styles')
<style>
.finance-intro>div{min-width:0;flex:1}
.finance-report-card,.ledger-section{min-width:0}
.finance-report-heading{flex-wrap:wrap}
.finance-year-picker{min-width:100px}
.finance-period-picker input,.finance-year-picker input,.finance-report-heading input{max-width:100%}
.finance-period-summary>div{min-width:0}
.finance-period-summary strong{overflow-wrap:anywhere}
.finance-submission-header>div:first-child{min-width:0}
.finance-form-actions,.finance-approval-form,.finance-disbursement-form,.finance-return-form{min-width:0}
.finance-form-actions{justify-content:flex-start;flex-wrap:wrap}
.finance-form-actions .btn,.finance-approval-form>.btn,.finance-disbursement-form .btn,.finance-return-form>.btn{min-width:150px}
.finance-disbursement-form{flex-wrap:wrap}
.finance-return-form .finance-field{min-width:0}
.ledger-section{padding:clamp(15px,2vw,22px)}
.ledger-form{align-items:end}
.ledger-form label{min-width:0}
.ledger-form input,.ledger-form select,.ledger-form textarea{width:100%;min-width:0;min-height:42px}
.ledger-form#annualBudgetForm{display:grid;grid-template-columns:minmax(220px,1fr) auto;align-items:end}
.ledger-form#expenseForm{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));align-items:end}
.ledger-form-actions{grid-column:1/-1;display:flex;justify-content:flex-end;gap:9px;flex-wrap:wrap}
.ledger-controls{display:grid;grid-template-columns:repeat(3,minmax(150px,1fr)) auto;align-items:end}
.ledger-controls label{min-width:0}
.ledger-controls input,.ledger-controls select{width:100%;min-width:0;min-height:42px}
.ledger-actions{display:flex;align-items:center;gap:7px;white-space:nowrap}
.ledger-actions button{min-height:34px;margin:0;padding:7px 10px;border:1px solid #d5e1ee;border-radius:8px;background:#f2f6fa;color:#315879;font-size:11px}
.ledger-actions .danger{border-color:#f0cfcc;background:#fff3f2;color:#a93226}
.month-budget-form{display:flex;align-items:center;gap:7px;min-width:205px}
.month-budget-form input{width:125px;min-width:0;min-height:36px;padding:7px 9px;border:1px solid var(--border);border-radius:8px}
.month-budget-form .btn{min-height:36px;padding:8px 10px}
.ledger-controls .btn{min-height:42px}
@media(max-width:900px){.ledger-form#expenseForm{grid-template-columns:repeat(2,minmax(0,1fr))}.ledger-controls{grid-template-columns:repeat(2,minmax(0,1fr))}.ledger-controls .btn{align-self:end}}
@media(max-width:560px){.finance-report-heading,.finance-create-row{align-items:stretch;flex-direction:column}.finance-period-summary{grid-template-columns:1fr}.finance-submission-header{flex-direction:column}.finance-amount{text-align:left}.ledger-form#annualBudgetForm,.ledger-form#expenseForm,.ledger-controls{grid-template-columns:1fr}.ledger-form-actions{grid-column:1}.ledger-form-actions .btn{flex:1}.ledger-controls .btn{width:100%}.month-budget-form{min-width:0}.month-budget-form input{flex:1;width:auto}}
</style>
@endpush

@section('content')
  <section class="finance-intro">
    <div>
      <span class="finance-eyebrow">{{ auth()->user()->isAdministrator() ? 'PERENCANAAN ANGGARAN' : 'PENGAJUAN ANGGARAN' }}</span>
      <h1>{{ auth()->user()->isAdministrator() ? 'Rencana Keuangan' : 'Pengajuan Keuangan' }}</h1>
      <p>{{ auth()->user()->isAdministrator() ? 'Tinjau pengajuan bulanan, catat persetujuan, dan pantau rekap anggaran.' : 'Ajukan kebutuhan pembelian dan pantau progres persetujuan setiap periode.' }}</p>
    </div>
    <label class="finance-period-picker" for="financeMonth">
      <span>Periode pengajuan</span>
      <input id="financeMonth" type="month" value="{{ now()->format('Y-m') }}" required>
    </label>
  </section>

  @if(auth()->user()->isAdministrator())
  @unless(auth()->user()->isAdministrator())
  <section class="finance-report-card">
    <div class="finance-report-heading">
      <div><span class="finance-summary-label">LAPORAN TAHUNAN</span><h2>Rekapitulasi anggaran</h2></div>
      <label class="finance-year-picker" for="financeReportYear"><span>Tahun</span><input id="financeReportYear" type="number" min="2000" max="2100" value="{{ now()->year }}"></label>
    </div>
    <div class="finance-report-total"><span>Total tahun terpilih</span><strong id="financeAnnualTotal">Rp0</strong></div>
    <div class="finance-report-table-wrap"><table class="finance-report-table"><thead><tr><th>Periode</th><th>Jumlah pengajuan</th><th>Total anggaran</th></tr></thead><tbody id="financeAnnualRows"><tr><td colspan="3">Memuat laporan...</td></tr></tbody></table></div>
  </section>
  @endunless
  @include('finance-admin-ledger')
  @endif

  @unless(auth()->user()->isAdministrator())
  <section class="finance-period-summary" aria-live="polite">
    <div><span class="finance-summary-label">Periode</span><strong id="financePeriodLabel">Memuat periode...</strong></div>
    <div><span class="finance-summary-label">Pengajuan pada periode</span><strong id="financeSubmissionCount">0 dari 3</strong></div>
    <div><span class="finance-summary-label">Total nominal periode</span><strong id="financePeriodTotal">Rp0</strong></div>
  </section>

  @unless(auth()->user()->isAdministrator())
  <div class="finance-create-row"><p>Maksimal tiga pengajuan per bulan. Pengajuan Rp0 tetap dapat dikirim.</p><button class="btn btn-primary" id="createFinanceSubmission" type="button">+ Buat pengajuan</button></div>
  @endunless

  <details class="finance-history" id="financeHistory">
    <summary>Riwayat pengajuan periode sebelumnya</summary>
    <div id="financeHistoryPeriods"><span>Memuat riwayat...</span></div>
  </details>

  <section class="finance-submissions" id="financeSubmissions" aria-live="polite">
    <div class="empty">Memuat pengajuan...</div>
  </section>
  @endunless
@endsection

@unless(auth()->user()->isAdministrator())
@push('scripts')
@verbatim
<script>
const financeMonthInput=$('financeMonth');
const financeSubmissions=$('financeSubmissions');
const financeCurrency=new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:2});
const financeIsAdmin=Boolean(APP.userIsAdmin);
let financePeriodRequest=0;

function financeEscape(value){
  return String(value??'').replace(/[&<>"']/g,character=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[character]));
}

function formatFinanceAmount(value){
  return financeCurrency.format(Number(value||0));
}

function financeDate(value){
  if(!value)return '—';
  return new Date(value).toLocaleString('id-ID',{dateStyle:'medium',timeStyle:'short'});
}

function financeStateLabel(state){
  return ({draft:'Draf',submitted:'Menunggu persetujuan',returned:'Perlu revisi'})[state]||state;
}

function financeItemMarkup(item={}){
  return `<div class="finance-item-entry">
    <label class="finance-field"><span>Nama item/barang <b>*</b></span><input name="name" type="text" maxlength="255" value="${financeEscape(item.name||'')}" placeholder="Contoh: Sensor suhu" required></label>
    <label class="finance-field"><span>Harga (Rp) <b>*</b></span><input name="price" type="number" min="0" max="999999999999.99" step="0.01" value="${financeEscape(item.price??'')}" placeholder="0" required></label>
    <label class="finance-field finance-field-description"><span>Deskripsi <b>*</b></span><textarea name="description" maxlength="5000" placeholder="Jelaskan kebutuhan pembelian" required>${financeEscape(item.description||'')}</textarea></label>
    <button class="finance-remove-item" type="button" data-remove-item aria-label="Hapus item">Hapus</button>
  </div>`;
}

function financeActivityMarkup(activity){
  const labels={items_updated:'Mengubah item dan nominal',submitted:'Mengirim pengajuan',approvals_updated:'Memperbarui persetujuan',disbursement_updated:'Mengubah status pencairan',returned_for_revision:'Mengembalikan untuk revisi'};
  return `<li><span><strong>${financeEscape(labels[activity.event]||activity.event)}</strong><small>${financeEscape(activity.actor_name)} · ${financeDate(activity.created_at)}</small></span><details><summary>Detail</summary><pre>${financeEscape(JSON.stringify(activity.details||{},null,2))}</pre></details></li>`;
}

function financeSubmissionMarkup(submission){
  const approved=submission.approved_unit&&submission.approved_finance&&submission.approved_foundation;
  const editable=!financeIsAdmin&&['draft','returned'].includes(submission.state);
  const items=submission.items||[];
  const approvals=[
    ['approved_unit','Disetujui Kepala Unit','approved_unit_by','approved_unit_at'],
    ['approved_finance','Disetujui Kepala Keuangan','approved_finance_by','approved_finance_at'],
    ['approved_foundation','Disetujui Kepala Yayasan','approved_foundation_by','approved_foundation_at']
  ];
  const selectedStatus=submission.disbursement_status||'tidak bisa dicairkan';
  const itemRows=items.length?items.map(item=>`<div class="finance-saved-item"><div><strong>${financeEscape(item.name)}</strong><p>${financeEscape(item.description)}</p></div><b>${formatFinanceAmount(item.price)}</b></div>`).join(''):'<div class="finance-zero-state">Belum ada item. Total pengajuan ini Rp0.</div>';
  const userInfo=financeIsAdmin?`<div class="finance-owner"><strong>${financeEscape(submission.user?.name||'Pengguna sebelumnya')}</strong><span>${financeEscape(submission.user?.email||'')}</span></div>`:'';
  const editForm=editable?`<form class="finance-items-form" data-items-form>
    <div class="finance-edit-heading"><strong>${submission.state==='returned'?'Perbaiki pengajuan':'Daftar item'}</strong><span>Semua kolom pada setiap item wajib diisi. Daftar kosong tetap bernilai Rp0.</span></div>
    ${submission.return_note?`<div class="finance-return-note"><strong>Catatan revisi</strong><p>${financeEscape(submission.return_note)}</p></div>`:''}
    <div class="finance-item-entries">${items.map(financeItemMarkup).join('')}</div>
    <div class="finance-form-actions"><button class="btn btn-light" type="button" data-add-item>+ Tambah item</button><button class="btn btn-primary" type="submit">Simpan item</button></div>
    <button class="btn btn-yellow finance-submit-request" type="button" data-submit-submission>${submission.state==='returned'?'Kirim ulang pengajuan':'Kirim pengajuan'}</button>
  </form>`:'';
  const approvalView=approvals.map(([key,label,nameKey,dateKey])=>`<div class="finance-approval-row ${submission[key]?'is-approved':''}"><span class="finance-approval-mark">${submission[key]?'✓':'○'}</span><span><strong>${label}</strong><small>${submission[key]?`Oleh ${financeEscape(submission[nameKey]||'Administrator')} · ${financeDate(submission[dateKey])}`:'Belum disetujui'}</small></span></div>`).join('');
  const adminApprovalForm=financeIsAdmin&&submission.state==='submitted'?`<form class="finance-approval-form" data-approval-form><div class="finance-approvals">${approvals.map(([key,label])=>`<label class="finance-approval"><input type="checkbox" name="${key}" ${submission[key]?'checked':''}><span>${label}</span></label>`).join('')}</div><button class="btn btn-light" type="submit">Simpan persetujuan</button></form>`:'';
  const disbursement=financeIsAdmin?`<form class="finance-disbursement-form" data-disbursement-form><select name="status" aria-label="Status pencairan" ${approved&&submission.state==='submitted'?'':'disabled'}><option value="tidak bisa dicairkan" ${selectedStatus==='tidak bisa dicairkan'?'selected':''}>Tidak bisa dicairkan</option><option value="bisa dicairkan" ${selectedStatus==='bisa dicairkan'?'selected':''}>Bisa dicairkan</option></select><button class="btn btn-primary" type="submit" ${approved&&submission.state==='submitted'?'':'disabled'}>Simpan status</button></form>`:`<span class="finance-status-pill">${financeEscape(selectedStatus)}</span>`;
  const returnForm=financeIsAdmin&&submission.state==='submitted'?`<form class="finance-return-form" data-return-form><label class="finance-field"><span>Catatan pengembalian untuk revisi</span><textarea name="note" maxlength="2000" required placeholder="Tuliskan bagian yang perlu diperbaiki"></textarea></label><button class="btn btn-light" type="submit">Kembalikan untuk revisi</button></form>`:'';
  const activities=(submission.activities||[]).length?`<details class="finance-activity"><summary>Riwayat aktivitas (${submission.activities.length})</summary><ol>${submission.activities.map(financeActivityMarkup).join('')}</ol></details>`:'<p class="finance-no-activity">Belum ada aktivitas tercatat.</p>';

  return `<article class="finance-submission" data-submission="${submission.id}">
    <header class="finance-submission-header"><div><span class="finance-submission-number">PENGAJUAN ${submission.slot}</span><h2>Pengajuan ${submission.slot}</h2><span class="finance-state-pill state-${financeEscape(submission.state)}">${financeStateLabel(submission.state)}</span>${userInfo}</div><div class="finance-amount"><span>Total pengajuan</span><strong>${formatFinanceAmount(submission.amount)}</strong></div></header>
    <section class="finance-section"><div class="finance-section-heading"><div><h3>Item kebutuhan</h3><p>Rincian barang dan anggaran pengajuan.</p></div></div><div class="finance-items-list">${itemRows}</div>${editForm}</section>
    <section class="finance-section finance-approval-section"><div class="finance-section-heading"><div><h3>Progres persetujuan</h3><p>${approved?'Semua persetujuan telah diberikan.':`${approvals.filter(([key])=>submission[key]).length} dari 3 persetujuan diterima.`}</p></div></div><div class="finance-approval-list">${approvalView}</div>${adminApprovalForm}</section>
    <section class="finance-section finance-disbursement-section"><div class="finance-section-heading"><div><h3>Status pencairan</h3><p>${approved?'Persetujuan lengkap.':'Status dapat diubah setelah semua persetujuan lengkap.'}</p></div></div><div class="finance-disbursement-row">${disbursement}</div>${returnForm}</section>
    <section class="finance-section"><h3>Aktivitas</h3>${activities}</section>
  </article>`;
}

function renderFinancePeriod(period){
  const submissions=period.submissions||[];
  $('financePeriodLabel').textContent=new Date(`${period.month}-01T00:00:00`).toLocaleDateString('id-ID',{month:'long',year:'numeric'});
  $('financeSubmissionCount').textContent=financeIsAdmin?`${submissions.length} pengajuan`: `${submissions.length} dari 3 pengajuan`;
  $('financePeriodTotal').textContent=formatFinanceAmount(submissions.reduce((total,submission)=>total+Number(submission.amount||0),0));
  if(submissions.length){
    financeSubmissions.innerHTML=submissions.map(financeSubmissionMarkup).join('');
  }else if(financeIsAdmin){
    financeSubmissions.innerHTML='<div class="empty">Belum ada pengajuan pada periode ini.</div>';
  }else{
    financeSubmissions.innerHTML='<div class="empty">Belum ada pengajuan. Buat pengajuan pertama untuk periode ini.</div>';
  }
  const createButton=$('createFinanceSubmission');
  if(createButton)createButton.disabled=submissions.length>=3;
}

async function loadFinancePeriod(){
  const month=financeMonthInput.value;
  if(!/^\d{4}-(0[1-9]|1[0-2])$/.test(month)){toast('Pilih periode bulan yang valid.','error');return}
  const requestId=++financePeriodRequest;
  financeSubmissions.innerHTML='<div class="empty">Memuat pengajuan...</div>';
  try{
    const response=await api(`/finance/periods/${month}`);
    if(requestId===financePeriodRequest)renderFinancePeriod(response.data);
  }catch(error){
    if(requestId!==financePeriodRequest)return;
    financeSubmissions.innerHTML='<div class="empty">Rencana keuangan tidak dapat dimuat.</div>';
    toast(error.message,'error');
  }
}

function financeSubmissionUrl(submissionId,suffix){return `/finance/submissions/${submissionId}/${suffix}`}

async function loadAnnualReport(){
  const yearInput=$('financeReportYear');
  if(!yearInput)return;
  const year=Number(yearInput.value);
  if(!Number.isInteger(year)||year<2000||year>2100){toast('Masukkan tahun laporan yang valid.','error');return}
  $('financeAnnualRows').innerHTML='<tr><td colspan="3">Memuat laporan...</td></tr>';
  try{
    const response=await api(`/finance/reports/${year}`);
    const report=response.data;
    $('financeAnnualTotal').textContent=formatFinanceAmount(report.total);
    $('financeAnnualRows').innerHTML=report.months.length?report.months.map(row=>`<tr><td>${new Date(`${row.month}-01T00:00:00`).toLocaleDateString('id-ID',{month:'long',year:'numeric'})}</td><td>${row.submissions_count}</td><td>${formatFinanceAmount(row.total_amount)}</td></tr>`).join(''):'<tr><td colspan="3">Belum ada pengajuan pada tahun ini.</td></tr>';
  }catch(error){$('financeAnnualRows').innerHTML='<tr><td colspan="3">Laporan tidak dapat dimuat.</td></tr>';toast(error.message,'error')}
}

financeMonthInput.addEventListener('change',loadFinancePeriod);
const financeHistoryPeriods=$('financeHistoryPeriods');
const financeHistory=$('financeHistory');

async function loadFinanceHistory(){
  try{
    const response=await api('/finance/history');
    financeHistoryPeriods.innerHTML=response.data.length?response.data.map(period=>`<button type="button" data-history-month="${financeEscape(period.month)}">${new Date(`${period.month}-01T00:00:00`).toLocaleDateString('id-ID',{month:'long',year:'numeric'})}</button>`).join(''):'<span>Belum ada periode terdahulu.</span>';
  }catch(error){financeHistoryPeriods.innerHTML='<span>Riwayat tidak dapat dimuat.</span>';toast(error.message,'error')}
}

financeHistory.addEventListener('click',event=>{
  const periodButton=event.target.closest('[data-history-month]');
  if(!periodButton)return;
  financeMonthInput.value=periodButton.dataset.historyMonth;
  loadFinancePeriod();
  financeHistory.open=false;
});

financeSubmissions.addEventListener('click',async event=>{
  const addButton=event.target.closest('[data-add-item]');
  if(addButton){addButton.closest('[data-submission]').querySelector('.finance-item-entries').insertAdjacentHTML('beforeend',financeItemMarkup());return}
  const removeButton=event.target.closest('[data-remove-item]');
  if(removeButton){removeButton.closest('.finance-item-entry').remove();return}
  const submitButton=event.target.closest('[data-submit-submission]');
  if(submitButton){
    const card=submitButton.closest('[data-submission]');
    const itemForm=card.querySelector('[data-items-form]');
    if(itemForm&&!itemForm.reportValidity())return;
    submitButton.disabled=true;
    try{
      if(itemForm){
        const items=[...itemForm.querySelectorAll('.finance-item-entry')].map(entry=>({name:entry.querySelector('[name="name"]').value.trim(),price:entry.querySelector('[name="price"]').value,description:entry.querySelector('[name="description"]').value.trim()}));
        await api(financeSubmissionUrl(card.dataset.submission,'items'),{method:'PUT',body:{items}});
      }
      await api(financeSubmissionUrl(card.dataset.submission,'submit'),{method:'POST',body:{}});
      toast('Pengajuan berhasil dikirim.');
      await loadFinancePeriod();
    }
    catch(error){toast(Object.values(error.errors||{}).flat()[0]||error.message,'error');submitButton.disabled=false}
  }
});

const createSubmissionButton=$('createFinanceSubmission');
if(createSubmissionButton){
  createSubmissionButton.addEventListener('click',async()=>{
    createSubmissionButton.disabled=true;
    try{await api('/finance/submissions',{method:'POST',body:{month:financeMonthInput.value}});toast('Pengajuan baru dibuat.');await loadFinancePeriod()}
    catch(error){toast(Object.values(error.errors||{}).flat()[0]||error.message,'error');createSubmissionButton.disabled=false}
  });
}

financeSubmissions.addEventListener('submit',async event=>{
  const form=event.target;
  const card=form.closest('[data-submission]');
  if(!card)return;
  event.preventDefault();
  const submissionId=card.dataset.submission;
  try{
    if(form.matches('[data-items-form]')){
      const items=[...form.querySelectorAll('.finance-item-entry')].map(entry=>({name:entry.querySelector('[name="name"]').value.trim(),price:entry.querySelector('[name="price"]').value,description:entry.querySelector('[name="description"]').value.trim()}));
      await api(financeSubmissionUrl(submissionId,'items'),{method:'PUT',body:{items}});
      toast('Item dan total pengajuan tersimpan.');
      await loadFinancePeriod();
      return;
    }
    if(form.matches('[data-approval-form]')){
      const body=Object.fromEntries([...form.querySelectorAll('input[type="checkbox"]')].map(input=>[input.name,input.checked]));
      await api(financeSubmissionUrl(submissionId,'approvals'),{method:'PATCH',body});
      toast('Persetujuan dan nama pemberi persetujuan tersimpan.');
      await loadFinancePeriod();
      return;
    }
    if(form.matches('[data-disbursement-form]')){
      await api(financeSubmissionUrl(submissionId,'disbursement'),{method:'PATCH',body:{status:form.querySelector('[name="status"]').value}});
      toast('Status pencairan tersimpan.');
      await loadFinancePeriod();
      return;
    }
    if(form.matches('[data-return-form]')){
      await api(financeSubmissionUrl(submissionId,'return'),{method:'PATCH',body:{note:form.querySelector('[name="note"]').value.trim()}});
      toast('Pengajuan dikembalikan untuk revisi.');
      await loadFinancePeriod();
    }
  }catch(error){toast(Object.values(error.errors||{}).flat()[0]||error.message,'error')}
});

const annualYearInput=$('financeReportYear');
if(annualYearInput)annualYearInput.addEventListener('change',loadAnnualReport);
loadFinancePeriod();
loadFinanceHistory();
if(annualYearInput)loadAnnualReport();
</script>
@endverbatim
@endpush
@endunless

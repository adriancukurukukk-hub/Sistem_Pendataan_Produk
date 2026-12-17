@extends('layouts.app')
@use('App\Models\Product')

@section('title', $editing ? 'Perbaiki Pengajuan Produk' : 'Ajukan Produk')
@section('heading', $editing ? 'Perbaiki Pengajuan Produk' : 'Ajukan Produk')
@section('page-class', 'page-product-submission-form')

@section('content')
<form class="card submission-form" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('product-submissions.update', $submission) : route('product-submissions.store') }}" id="productSubmissionForm">
  @csrf @if($editing) @method('PUT') @endif
  <div class="submission-form-head"><div><span class="finance-eyebrow">FORMULIR PENGAJUAN</span><h1>{{ $editing ? 'Perbaiki informasi produk' : 'Ajukan Produk' }}</h1><p>Lengkapi informasi produk. Kolom bertanda * wajib diisi.</p></div><a class="btn btn-light" href="{{ route('pages.product-submissions') }}">Kembali</a></div>
  @if($errors->any())<div class="submission-errors"><strong>Periksa kembali isian Anda.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  <fieldset><legend>Informasi Dasar Produk</legend><div class="submission-grid">
    <label class="field full">Nama Produk <b>*</b><input name="name" required maxlength="255" value="{{ old('name', $submission->name) }}"></label>
    <label class="field">Kategori <b>*</b><select name="technology_category" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->name }}" @selected(old('technology_category', $submission->technology_category) === $category->name)>{{ $category->name }}</option>@endforeach</select></label>
    <label class="field">Bentuk Produk <b>*</b><select name="product_form" required><option value="">Pilih bentuk</option>@foreach(Product::PRODUCT_FORMS as $value)<option @selected(old('product_form', $submission->product_form) === $value)>{{ $value }}</option>@endforeach</select></label>
    <label class="field full">Fungsi Utama Produk <b>*</b><textarea name="main_function" required maxlength="20000">{{ old('main_function', $submission->main_function) }}</textarea></label>
    <label class="field full">Gambar Produk<input type="file" name="image" id="submissionImage" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, atau WebP, maksimal 4 MB.</small></label>
    <div class="submission-image-tools full"><div class="submission-image-preview" id="submissionImagePreview">@if($submission->image_path)<img src="{{ route('product-submissions.file', [$submission, 'image']) }}" alt="Preview gambar produk">@else<span>Preview gambar</span>@endif</div><label class="field">Zoom gambar<input type="range" id="submissionImageZoom" min="1" max="2.5" step="0.05" value="{{ old('image_zoom', $submission->image_zoom ?? 1) }}"></label><small>Geser gambar pada area preview untuk mengatur posisinya.</small><input type="hidden" name="image_position_x" id="submissionImageX" value="{{ old('image_position_x', $submission->image_position_x ?? 50) }}"><input type="hidden" name="image_position_y" id="submissionImageY" value="{{ old('image_position_y', $submission->image_position_y ?? 50) }}"><input type="hidden" name="image_zoom" id="submissionImageZoomValue" value="{{ old('image_zoom', $submission->image_zoom ?? 1) }}"></div>
  </div></fieldset>
  <fieldset><legend>Informasi Pengembangan</legend><div class="submission-grid">
    <label class="field">Status Pengembangan <b>*</b><select name="development_status" required>@foreach(Product::DEVELOPMENT_STATUSES as $value)<option @selected(old('development_status', $submission->development_status ?: 'Konsep') === $value)>{{ $value }}</option>@endforeach</select></label>
    <label class="field">Penanggung Jawab<input name="person_in_charge" maxlength="255" value="{{ old('person_in_charge', $submission->person_in_charge) }}"></label>
    <label class="field">Lead Engineer<input name="lead_engineer" maxlength="255" value="{{ old('lead_engineer', $submission->lead_engineer) }}"></label>
    <label class="field">Afiliasi<input name="affiliation" maxlength="255" value="{{ old('affiliation', $submission->affiliation) }}"></label>
    <label class="field">Tanggal Mulai<input name="start_date" type="date" value="{{ old('start_date', $submission->start_date?->format('Y-m-d')) }}"></label>
    <label class="field">Tanggal Selesai<input name="end_date" type="date" value="{{ old('end_date', $submission->end_date?->format('Y-m-d')) }}"></label>
  </div></fieldset>
  <fieldset><legend>HAKI, Pendanaan, dan Kepemilikan</legend><div class="submission-grid">
    <label class="field">Status HAKI <b>*</b><select name="haki_status" id="submissionHakiStatus" required>@foreach(Product::HAKI_STATUSES as $value)<option @selected(old('haki_status', $submission->haki_status ?: 'Belum Diajukan') === $value)>{{ $value }}</option>@endforeach</select></label>
    <label class="field">Jenis HAKI<input name="haki_type" id="submissionHakiType" maxlength="255" value="{{ old('haki_type', $submission->haki_type) }}" placeholder="Contoh: Hak Cipta"></label>
    <label class="field">Nomor HAKI<input name="haki_number" maxlength="255" value="{{ old('haki_number', $submission->haki_number) }}"></label>
    <label class="field">Sumber Pendanaan<select name="funding_source"><option value="">-</option>@foreach(Product::FUNDING_SOURCES as $value)<option @selected(old('funding_source', $submission->funding_source) === $value)>{{ $value }}</option>@endforeach</select></label>
    <label class="field">Kepemilikan Aset<select name="asset_ownership"><option value="">-</option>@foreach(Product::ASSET_OWNERSHIPS as $value)<option @selected(old('asset_ownership', $submission->asset_ownership) === $value)>{{ $value }}</option>@endforeach</select></label>
    <label class="field">Dokumen HAKI<input type="file" name="haki_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp"><small>Opsional. PDF, dokumen Office, atau gambar; maksimal 10 MB. @if($submission->haki_file_name)File saat ini: {{ $submission->haki_file_name }}@endif</small></label>
  </div></fieldset>
  <fieldset><legend>Dokumentasi Teknis</legend><div class="submission-grid">
    <label class="field full">Cara Kerja Produk<textarea name="how_it_works" maxlength="20000">{{ old('how_it_works', $submission->how_it_works) }}</textarea></label>
    <label class="field full">Deskripsi Tambahan<textarea name="description" maxlength="20000">{{ old('description', $submission->description) }}</textarea></label>
    @foreach(['languages' => 'Bahasa Pemrograman', 'frameworks' => 'Framework', 'tools' => 'Tools'] as $key => $label)<label class="field">{{ $label }}<textarea data-tech="{{ $key }}" maxlength="5000" placeholder="Pisahkan dengan koma atau baris baru">{{ implode(', ', old("tech_stack.{$key}", $submission->tech_stack[$key] ?? [])) }}</textarea></label>@endforeach
  </div></fieldset>
  <fieldset><legend>Komponen Perangkat Keras</legend><p class="submission-hint">Bagian ini dapat dikosongkan jika produk tidak menggunakan perangkat keras.</p><div id="submissionComponents"></div><button class="btn btn-light" type="button" id="addSubmissionComponent">+ Tambah Komponen</button></fieldset>
  <fieldset><legend>Tim Produk</legend><div id="submissionTeam"></div><button class="btn btn-light" type="button" id="addSubmissionMember">+ Tambah Anggota</button></fieldset>
  <fieldset><legend>Tautan dan Dokumen</legend><div class="submission-grid">
    <label class="field">Tautan Sumber<textarea data-links="source" placeholder="Satu URL per baris">{{ implode("\n", old('source_links', $submission->source_links ?? [])) }}</textarea></label>
    <label class="field">Tautan Demo<textarea data-links="demo" placeholder="Satu URL per baris">{{ implode("\n", old('demo_links', $submission->demo_links ?? [])) }}</textarea></label>
    <label class="field">Manual Book<input type="file" name="manual_book" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp"><small>Opsional. PDF, dokumen Office, atau gambar; maksimal 10 MB. @if($submission->manual_book_name)File saat ini: {{ $submission->manual_book_name }}@endif</small></label>
  </div></fieldset>
  @foreach(['tech_stack','hardware_components','team_members','source_links','demo_links'] as $field)<input type="hidden" name="_{{ $field }}_json" id="submissionJson{{ ucfirst($field) }}">@endforeach
  <div class="submission-form-actions"><a class="btn btn-light" href="{{ route('pages.product-submissions') }}">Batal</a><button class="btn btn-primary" type="submit">{{ $editing ? 'Kirim Ulang Pengajuan' : 'Tinjau & Kirim Pengajuan' }}</button></div>
</form>
<dialog class="submission-confirm" id="submissionConfirm"><div class="modal-head"><h2>Konfirmasi Pengajuan</h2><button class="modal-x" type="button" data-confirm-close aria-label="Tutup">×</button></div><div class="modal-body"><p>Pastikan informasi berikut sudah benar sebelum dikirim.</p><dl><dt>Nama produk</dt><dd id="confirmProductName"></dd><dt>Kategori</dt><dd id="confirmProductCategory"></dd><dt>Bentuk</dt><dd id="confirmProductForm"></dd></dl></div><div class="modal-foot"><button class="btn btn-light" type="button" data-confirm-close>Periksa lagi</button><button class="btn btn-primary" type="button" id="confirmProductSubmit">Kirim Sekarang</button></div></dialog>
@endsection

@push('styles')
<style>
.submission-form{display:grid;gap:22px;border-top:5px solid var(--yellow)}.submission-form-head{display:flex;align-items:center;justify-content:space-between;gap:14px}.submission-form-head h1{font-size:25px;margin:7px 0}.submission-form-head p,.submission-hint,.field small{color:var(--muted);font-size:12px}.submission-form fieldset{min-width:0;padding:18px;border:1px solid var(--border);border-radius:12px}.submission-form legend{padding:0 8px;font-size:16px;font-weight:750;color:var(--primary)}.submission-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.submission-grid .full,.submission-image-tools.full{grid-column:1/-1}.submission-form .field{display:grid;gap:7px;font-size:13px;font-weight:650}.submission-form .field b{color:#b7342b}.submission-form textarea{min-height:84px;resize:vertical}.submission-form-actions{display:flex;justify-content:flex-end;gap:10px}.submission-errors{padding:14px;border-radius:10px;background:#fff0ee;color:#9b2c24}.submission-errors ul{margin:8px 0 0;padding-left:20px}.submission-image-tools{display:grid;grid-template-columns:minmax(140px,220px) 1fr;align-items:center;gap:12px}.submission-image-preview{position:relative;width:100%;aspect-ratio:16/9;overflow:hidden;border:1px dashed var(--border);border-radius:10px;background:#f1f5fa;display:grid;place-items:center;color:var(--muted);cursor:grab}.submission-image-preview img{width:100%;height:100%;object-fit:cover;transform-origin:center}.submission-confirm{width:min(480px,calc(100vw - 24px));border:0;border-radius:16px;padding:0}.submission-confirm::backdrop{background:#061b33aa;backdrop-filter:blur(4px)}.submission-confirm dl{display:grid;grid-template-columns:130px 1fr;gap:8px}.submission-confirm dt{font-weight:700}.submission-confirm dd{margin:0}.submission-dynamic-row{display:grid;grid-template-columns:1fr 1.5fr auto;gap:10px;align-items:center;margin:10px 0;padding:12px;border:1px solid var(--border);border-radius:10px}.submission-dynamic-row input,.submission-dynamic-row textarea{width:100%;padding:10px;border:1px solid var(--border);border-radius:8px}.submission-dynamic-row textarea{min-height:55px}.submission-dynamic-row.member{grid-template-columns:1fr auto}.submission-dynamic-row button{border:0;color:#9b2c24;background:transparent;cursor:pointer}.submission-dynamic-row .field-error{grid-column:1/-1;color:#a33226;font-size:12px}
@media(max-width:650px){.submission-grid{grid-template-columns:1fr}.submission-grid .full,.submission-image-tools.full{grid-column:auto}.submission-image-tools{grid-template-columns:1fr}.submission-image-preview{max-width:100%}.submission-dynamic-row{grid-template-columns:1fr}.submission-dynamic-row.member{grid-template-columns:1fr}.submission-form-head{align-items:flex-start}.submission-form fieldset{padding:13px}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const form=document.getElementById('productSubmissionForm');
  const initialComponents=@json(old('hardware_components', $submission->hardware_components ?? []));
  const initialTeam=@json(old('team_members', $submission->team_members ?? []));
  const confirmDialog=document.getElementById('submissionConfirm');
  const addRow=(container,member=false,data={})=>{
    const row=document.createElement('div');row.className=`submission-dynamic-row${member?' member':''}`;
    if(member){row.innerHTML='<input type="text" maxlength="255" placeholder="Nama anggota tim"><button type="button" aria-label="Hapus anggota">Hapus</button>';row.querySelector('input').value=data.name||''}
    else{row.innerHTML='<input type="text" maxlength="255" placeholder="Nama komponen"><textarea maxlength="5000" placeholder="Penjelasan komponen"></textarea><button type="button" aria-label="Hapus komponen">Hapus</button>';row.querySelector('input').value=data.name||'';row.querySelector('textarea').value=data.description||''}
    row.querySelector('button').addEventListener('click',()=>row.remove());container.append(row);
  };
  initialComponents.forEach(item=>addRow(document.getElementById('submissionComponents'),false,item));
  initialTeam.forEach(item=>addRow(document.getElementById('submissionTeam'),true,item));
  document.getElementById('addSubmissionComponent').addEventListener('click',()=>addRow(document.getElementById('submissionComponents')));
  document.getElementById('addSubmissionMember').addEventListener('click',()=>addRow(document.getElementById('submissionTeam'),true));
  document.getElementById('submissionHakiStatus').addEventListener('change',event=>{const registered=event.target.value==='Terdaftar';document.getElementById('submissionHakiType').required=registered;document.querySelector('[name="haki_number"]').required=registered});
  document.getElementById('submissionHakiStatus').dispatchEvent(new Event('change'));
  const preview=document.getElementById('submissionImagePreview');const zoom=document.getElementById('submissionImageZoom');const imageX=document.getElementById('submissionImageX');const imageY=document.getElementById('submissionImageY');let currentImage=preview.querySelector('img');
  const syncZoom=()=>{document.getElementById('submissionImageZoomValue').value=zoom.value;if(currentImage)currentImage.style.transform=`scale(${zoom.value})`};
  const syncPosition=()=>{if(currentImage)currentImage.style.objectPosition=`${imageX.value}% ${imageY.value}%`};
  zoom.addEventListener('input',syncZoom);syncZoom();syncPosition();
  document.getElementById('submissionImage').addEventListener('change',event=>{const file=event.target.files[0];if(!file)return;if(currentImage)currentImage.remove();currentImage=document.createElement('img');currentImage.alt='Preview gambar produk';currentImage.src=URL.createObjectURL(file);preview.replaceChildren(currentImage);syncZoom()});
  let dragging=false;preview.addEventListener('pointerdown',event=>{if(!currentImage)return;dragging=true;preview.setPointerCapture(event.pointerId)});preview.addEventListener('pointermove',event=>{if(!dragging||!currentImage)return;const box=preview.getBoundingClientRect();imageX.value=Math.round(Math.max(0,Math.min(100,(event.clientX-box.left)/box.width*100)));imageY.value=Math.round(Math.max(0,Math.min(100,(event.clientY-box.top)/box.height*100)));syncPosition()});preview.addEventListener('pointerup',()=>dragging=false);
  const parseItems=value=>value.split(/[\n,]+/).map(item=>item.trim()).filter(Boolean);
  const parseUrls=value=>value.split(/\r?\n/).map(item=>item.trim()).filter(Boolean);
  const writeJson=()=>{
    const values={tech_stack:{},hardware_components:[],team_members:[],source_links:[],demo_links:[]};
    document.querySelectorAll('[data-tech]').forEach(input=>values.tech_stack[input.dataset.tech]=parseItems(input.value));
    document.querySelectorAll('#submissionComponents .submission-dynamic-row').forEach(row=>{const [name,description]=row.querySelectorAll('input,textarea');if(name.value.trim()||description.value.trim())values.hardware_components.push({name:name.value.trim(),description:description.value.trim()})});
    document.querySelectorAll('#submissionTeam .submission-dynamic-row input').forEach(input=>{if(input.value.trim())values.team_members.push({name:input.value.trim()})});
    document.querySelectorAll('[data-links]').forEach(input=>values[`${input.dataset.links}_links`]=parseUrls(input.value));
    Object.entries(values).forEach(([key,value])=>document.getElementById(`submissionJson${key.replace(/(^|_)([a-z])/g,(_,__,letter)=>letter.toUpperCase())}`).value=JSON.stringify(value));
  };
  const startDate=form.elements.start_date;const endDate=form.elements.end_date;
  const validateDates=()=>endDate.setCustomValidity(startDate.value&&endDate.value&&endDate.value<startDate.value?'Tanggal selesai tidak boleh lebih awal daripada tanggal mulai.':'');
  startDate.addEventListener('change',validateDates);endDate.addEventListener('change',validateDates);
  document.querySelectorAll('[data-links]').forEach(input=>input.addEventListener('input',()=>input.setCustomValidity('')));
  form.querySelectorAll('input[type="file"]').forEach(input=>input.addEventListener('change',()=>{const file=input.files[0];const maxSize=input.name==='image'?4*1024*1024:10*1024*1024;input.setCustomValidity(file&&file.size>maxSize?`Ukuran file maksimal ${input.name==='image'?'4':'10'} MB.`:'')}));
  form.addEventListener('submit',event=>{
    writeJson();validateDates();
    const invalidUrl=[...document.querySelectorAll('[data-links]')].flatMap(input=>parseUrls(input.value).map(value=>({input,value}))).find(({value})=>{try{const url=new URL(value);return !['http:','https:'].includes(url.protocol)}catch{return true}});
    if(invalidUrl){invalidUrl.input.setCustomValidity(`URL tidak valid: ${invalidUrl.value}`);invalidUrl.input.reportValidity();event.preventDefault();return}
    if(!form.checkValidity()){event.preventDefault();form.reportValidity();return}
    if(form.dataset.confirmed==='true')return;
    event.preventDefault();document.getElementById('confirmProductName').textContent=form.elements.name.value;document.getElementById('confirmProductCategory').textContent=form.elements.technology_category.value;document.getElementById('confirmProductForm').textContent=form.elements.product_form.value;confirmDialog.showModal()
  });
  document.querySelectorAll('[data-confirm-close]').forEach(button=>button.addEventListener('click',()=>confirmDialog.close()));
  document.getElementById('confirmProductSubmit').addEventListener('click',()=>{form.dataset.confirmed='true';confirmDialog.close();form.requestSubmit()});
});
</script>
@endpush

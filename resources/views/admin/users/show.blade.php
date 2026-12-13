@extends('layouts.app')

@section('title', 'Profil Pengguna')
@section('heading', 'Profil Pengguna')
@section('page-class', 'page-admin-user-detail')

@php($isSelf = auth()->user()->is($user))
@php($submissionStatusLabels = ['waiting_review' => 'Pending', 'under_review' => 'Under Review', 'testing' => 'Dalam Pengujian', 'needs_changes' => 'Revision Required', 'approved' => 'Approved', 'rejected' => 'Rejected'])

@section('content')
<section class="finance-intro admin-user-intro">
  <div><span class="finance-eyebrow">PROFIL PENGGUNA</span><h1>{{ $user->name }}</h1><p>{{ $user->email }}</p></div>
  <a class="btn btn-light" href="{{ route('admin.users.index') }}">Kembali ke daftar</a>
</section>

@if(session('success'))<div class="admin-user-flash">{{ session('success') }}</div>@endif
@if($errors->any())<div class="admin-user-errors">{{ $errors->first() }}</div>@endif

<div class="admin-user-detail-grid">
  <section class="card admin-user-profile">
    <div class="admin-user-avatar" aria-hidden="true">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
    <div><h2>{{ $user->name }}</h2><p>{{ $user->email }}</p><small>Terdaftar {{ $user->created_at?->format('d M Y H:i') ?? '—' }}</small></div>
    <dl><div><dt>Role</dt><dd>{{ $user->isAdministrator() ? 'Administrator' : 'Pengguna' }}</dd></div><div><dt>Status akun</dt><dd>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</dd></div><div><dt>Total pengajuan</dt><dd>{{ $submissions->total() }}</dd></div></dl>
  </section>

  <section class="card admin-user-access">
    <div class="content-header"><div><h3>Akses Akun</h3><p>Perubahan akses akan berlaku pada login dan permintaan berikutnya.</p></div></div>
    @if($isSelf)<p class="admin-user-self-note">Akun yang sedang digunakan tidak dapat dinonaktifkan atau diubah rolenya.</p>@endif
    <form method="POST" action="{{ route('admin.users.update', $user) }}" onsubmit="return confirm('Simpan perubahan role dan status akun ini?')">
      @csrf @method('PATCH')
      <label class="field">Role<select name="role" @disabled($isSelf)><option value="user" @selected($user->role === 'user')>Pengguna</option><option value="admin" @selected($user->role === 'admin')>Administrator</option></select></label>
      @if($isSelf)<input type="hidden" name="role" value="admin">@endif
      <label class="field">Status akun<select name="is_active" @disabled($isSelf)><option value="1" @selected($user->is_active)>Aktif</option><option value="0" @selected(! $user->is_active)>Nonaktif</option></select></label>
      @if($isSelf)<input type="hidden" name="is_active" value="1">@endif
      <button class="btn btn-primary" type="submit">Simpan akses</button>
    </form>
  </section>
</div>

<section class="card admin-user-submissions">
  <div class="content-header"><div><h3>Riwayat Pengajuan Produk</h3><p>Daftar pengajuan yang dibuat oleh pengguna ini.</p></div></div>
  <div class="table-wrapper"><table><thead><tr><th>Nomor</th><th>Produk</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
    @forelse($submissions as $submission)
      <tr><td>{{ $submission->number }}</td><td>{{ $submission->name }}</td><td>{{ $submission->technology_category }}</td><td><span class="submission-status status-{{ $submission->status }}">{{ $submissionStatusLabels[$submission->status] ?? $submission->status }}</span></td><td>{{ $submission->created_at?->format('d/m/Y H:i') }}</td><td><a class="btn btn-light" href="{{ route('pages.product-submissions.show', $submission) }}">Lihat detail</a></td></tr>
    @empty
      <tr><td colspan="6" class="empty">Pengguna ini belum mengirim pengajuan.</td></tr>
    @endforelse
  </tbody></table></div>
  {{ $submissions->links() }}
</section>
@endsection

@push('styles')
<style>
.admin-user-intro{align-items:center}.admin-user-intro h1{font-size:25px}.admin-user-flash,.admin-user-errors{margin-bottom:14px;padding:12px 15px;border-radius:10px}.admin-user-flash{background:#e2f7ed;color:#17613e}.admin-user-errors{background:#fff0ee;color:#a33226}.admin-user-detail-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(280px,.8fr);gap:14px;margin-bottom:16px}.admin-user-profile,.admin-user-access{padding:20px}.admin-user-profile{display:grid;grid-template-columns:54px 1fr;gap:6px 14px;align-content:start}.admin-user-avatar{grid-row:span 2;display:grid;place-items:center;width:52px;height:52px;border-radius:15px;background:var(--tint);color:var(--primary);font-size:20px;font-weight:800}.admin-user-profile h2{font-size:18px}.admin-user-profile p,.admin-user-profile small{color:var(--muted);font-size:12px}.admin-user-profile dl{grid-column:1/-1;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:10px}.admin-user-profile dl>div{padding:11px;border:1px solid var(--border);border-radius:11px}.admin-user-profile dt{color:var(--muted);font-size:11px}.admin-user-profile dd{margin-top:4px;color:var(--primary);font-size:14px;font-weight:700}.admin-user-access form{display:grid;gap:12px}.admin-user-self-note{margin-bottom:12px;padding:10px;border-radius:9px;background:#fff4d6;color:#765700;font-size:12px;line-height:1.5}.admin-user-submissions{border-top:4px solid var(--yellow)}
html[data-theme="dark"] .admin-user-flash{background:#102820;color:#8be4ac}html[data-theme="dark"] .admin-user-errors{background:#3a1c2a;color:#ff9aaa}html[data-theme="dark"] .admin-user-self-note{background:#302b18;color:#e4ff75}
@media(max-width:850px){.admin-user-detail-grid{grid-template-columns:1fr}}@media(max-width:520px){.admin-user-profile dl{grid-template-columns:1fr}.admin-user-intro{align-items:flex-start;flex-direction:column}}
</style>
@endpush

@extends('layouts.app')

@section('title', 'Pengguna')
@section('heading', 'Pengguna')
@section('page-class', 'page-admin-users')

@section('content')
<section class="card admin-user-card">
  <div class="content-header">
    <div><h3>Manajemen Pengguna</h3><p>Lihat profil, riwayat pengajuan, role, dan status akun.</p></div>
  </div>
  <form method="GET" class="filters admin-user-filters">
    <div class="search"><x-icon name="search" /><input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna"></div>
    <select name="role" aria-label="Filter role"><option value="">Semua Role</option><option value="admin" @selected(request('role') === 'admin')>Administrator</option><option value="user" @selected(request('role') === 'user')>Pengguna</option></select>
    <select name="active" aria-label="Filter status akun"><option value="">Semua Status Akun</option><option value="1" @selected(request('active') === '1')>Aktif</option><option value="0" @selected(request('active') === '0')>Nonaktif</option></select>
    <select name="sort" aria-label="Urutkan pengguna"><option value="created_at" @selected(request('sort', 'created_at') === 'created_at')>Tanggal daftar</option><option value="name" @selected(request('sort') === 'name')>Nama</option><option value="role" @selected(request('sort') === 'role')>Role</option></select>
    <select name="direction" aria-label="Arah urutan"><option value="desc" @selected(request('direction', 'desc') === 'desc')>Terbaru / Z–A</option><option value="asc" @selected(request('direction') === 'asc')>Terlama / A–Z</option></select>
    <button class="btn btn-primary" type="submit">Terapkan</button>
    <a class="btn btn-light" href="{{ route('admin.users.index') }}">Bersihkan</a>
  </form>
  <div class="table-wrapper admin-user-table-wrap">
    <table class="admin-user-table">
      <thead><tr><th>Pengguna</th><th>Role</th><th>Status Akun</th><th>Jumlah Pengajuan</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
      <tbody>
      @forelse($users as $user)
        <tr>
          <td><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small></td>
          <td><span class="admin-user-role {{ $user->isAdministrator() ? 'is-admin' : '' }}">{{ $user->isAdministrator() ? 'Administrator' : 'Pengguna' }}</span></td>
          <td><span class="admin-user-status {{ $user->is_active ? 'is-active' : 'is-inactive' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
          <td>{{ $user->product_submissions_count }}</td>
          <td>{{ $user->created_at?->format('d/m/Y') ?? '—' }}</td>
          <td><a class="btn btn-light" href="{{ route('admin.users.show', $user) }}">Lihat profil</a></td>
        </tr>
      @empty
        <tr><td colspan="6" class="empty">Tidak ada pengguna yang cocok dengan filter.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  {{ $users->links() }}
</section>
@endsection

@push('styles')
<style>
.admin-user-card{border-top:4px solid var(--yellow)}.admin-user-filters .search{min-width:230px}.admin-user-filters select{min-width:140px}.admin-user-table{min-width:850px}.admin-user-table td strong,.admin-user-table td small{display:block}.admin-user-table td small{margin-top:3px;color:var(--muted);font-size:11px}.admin-user-role,.admin-user-status{display:inline-flex;padding:5px 9px;border-radius:999px;background:#edf3fb;color:#355b80;font-size:11px;font-weight:700;white-space:nowrap}.admin-user-role.is-admin{background:#fff4d6;color:#765700}.admin-user-status.is-active{background:#e2f7ed;color:#167044}.admin-user-status.is-inactive{background:#fde9e7;color:#a33226}
html[data-theme="dark"] .admin-user-role,html[data-theme="dark"] .admin-user-status{background:#14263b;color:#b5f6ff}html[data-theme="dark"] .admin-user-role.is-admin{background:#302b18;color:#e4ff75}html[data-theme="dark"] .admin-user-status.is-active{background:#102820;color:#8be4ac}html[data-theme="dark"] .admin-user-status.is-inactive{background:#3a1c2a;color:#ff9aaa}
@media(max-width:700px){.admin-user-filters .search{min-width:100%}.admin-user-filters select{flex:1;min-width:calc(50% - 5px)}}
</style>
@endpush

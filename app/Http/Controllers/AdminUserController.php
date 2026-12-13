<?php

namespace App\Http\Controllers;

use App\Models\ProductSubmission;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', Rule::in(['admin', 'user'])],
            'active' => ['nullable', Rule::in(['0', '1'])],
            'sort' => ['nullable', Rule::in(['name', 'created_at', 'role'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $users = User::query()
            ->withCount('productSubmissions')
            ->when(filled($filters['search'] ?? null), function (Builder $query) use ($filters): void {
                $search = '%'.trim($filters['search']).'%';
                $query->where(fn (Builder $users): Builder => $users
                    ->whereLike('name', $search)
                    ->orWhereLike('email', $search));
            })
            ->when(isset($filters['role']), fn (Builder $query): Builder => $query->where('role', $filters['role']))
            ->when(isset($filters['active']), fn (Builder $query): Builder => $query->where('is_active', (bool) $filters['active']))
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $submissions = ProductSubmission::query()
            ->where('user_id', $user->getKey())
            ->latest()
            ->paginate(10);

        return view('admin.users.show', compact('user', 'submissions'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'user'])],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->user()->is($user) && ($validated['role'] !== 'admin' || ! $validated['is_active'])) {
            return back()->withErrors(['account' => 'Akun administrator yang sedang digunakan tidak dapat dinonaktifkan atau diubah rolenya.']);
        }

        DB::transaction(function () use ($user, $validated): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $removesActiveAdmin = $lockedUser->role === 'admin'
                && $lockedUser->is_active
                && ($validated['role'] !== 'admin' || ! $validated['is_active']);

            if ($removesActiveAdmin) {
                $activeAdministrators = User::query()
                    ->where('role', 'admin')
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->count();
                if ($activeAdministrators <= 1) {
                    throw ValidationException::withMessages([
                        'role' => 'Setidaknya satu administrator aktif harus dipertahankan.',
                    ]);
                }
            }

            $lockedUser->forceFill($validated)->save();
        });

        return back()->with('success', 'Role dan status akun berhasil diperbarui.');
    }
}

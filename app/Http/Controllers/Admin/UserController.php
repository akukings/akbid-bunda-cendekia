<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        if (! array_key_exists($role, User::roleOptions())) {
            $role = '';
        }

        $users = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role !== '', fn ($query) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.users.index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'counts' => [
                'all' => User::query()->count(),
                'admin' => User::query()->where('role', User::ROLE_ADMIN)->count(),
                'editor' => User::query()->where('role', User::ROLE_EDITOR)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.users.create', [
            'user' => new User([
                'role' => User::ROLE_EDITOR,
            ]),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::query()->create($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna "'.$user->name.'" berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('pages.admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $currentUser = $request->user();

        if ($user->is($currentUser) && $data['role'] !== User::ROLE_ADMIN) {
            return redirect()
                ->route('admin.users.edit', $user)
                ->withInput()
                ->with('error', 'Anda tidak dapat menurunkan peran akun sendiri.');
        }

        if (
            $user->role === User::ROLE_ADMIN
            && $data['role'] !== User::ROLE_ADMIN
            && User::query()->where('role', User::ROLE_ADMIN)->count() <= 1
        ) {
            return redirect()
                ->route('admin.users.edit', $user)
                ->withInput()
                ->with('error', 'Minimal harus ada satu akun admin yang aktif.');
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna "'.$user->name.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->role === User::ROLE_ADMIN && User::query()->where('role', User::ROLE_ADMIN)->count() <= 1) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Minimal harus ada satu akun admin yang aktif.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna "'.$name.'" berhasil dihapus.');
    }
}

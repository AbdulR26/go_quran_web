<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = User::with('roles');

            return DataTables::of($query)
                ->addColumn('avatar', function (User $user) {
                    $initial = strtoupper(substr($user->name, 0, 1));
                    return '<div class="avatar-circle" style="width: 40px; height: 40px; border-radius: 50%; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; margin: 0 auto;">' . $initial . '</div>';
                })
                ->editColumn('name', function (User $user) {
                    return '<div style="font-weight: 600; color: var(--primary-color);">' . e($user->name) . '</div>' .
                        '<div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">' . e($user->email) . '</div>';
                })
                ->addColumn('roles', function (User $user) {
                    $badges = '';
                    foreach ($user->roles as $role) {
                        $bg = $role->name === 'admin' ? 'rgba(239, 68, 68, 0.1)' : ($role->name === 'penulis' ? 'rgba(245, 158, 11, 0.1)' : 'rgba(59, 130, 246, 0.1)');
                        $color = $role->name === 'admin' ? '#ef4444' : ($role->name === 'penulis' ? '#f59e0b' : '#3b82f6');
                        $badges .= '<span class="badge-count" style="font-size:12px;font-weight:500;background:' . $bg . ';color:' . $color . ';margin-right:4px;">' . e($role->name) . '</span>';
                    }
                    return $badges;
                })
                ->editColumn('created_at', function (User $user) {
                    return $user->created_at ? $user->created_at->format('d M Y H:i') : '-';
                })
                ->addColumn('action', function (User $user) {
                    $btn = '<div class="action-group" style="justify-content: center;">';
                    $btn .= '<a href="' . route('users.edit', $user->id) . '" class="btn-action btn-edit"><i class="bi bi-pencil"></i> Edit</a>';
                    if ($user->id !== auth()->id()) {
                        $btn .= '<form action="' . route('users.destroy', $user->id) . '" method="POST" style="margin: 0; display: inline-block;">' .
                                csrf_field() . method_field('DELETE') .
                                '<button type="button" class="btn-action btn-delete btn-confirm-delete" data-name="' . e($user->name) . '"><i class="bi bi-trash"></i> Hapus</button>' .
                                '</form>';
                    } else {
                        $btn .= '<button type="button" class="btn-action btn-delete" style="opacity: 0.5; cursor: not-allowed;" disabled title="Anda tidak dapat menghapus akun Anda sendiri"><i class="bi bi-trash"></i> Hapus</button>';
                    }
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['avatar', 'name', 'roles', 'action'])
                ->make(true);
        }

        $stats = [
            'total' => User::count(),
            'admin' => User::role('admin')->count(),
            'penulis' => User::role('penulis')->count(),
            'user' => User::role('user')->count(),
        ];

        return view('users.index', compact('stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);

        $user = $this->userRepository->create($data);
        $this->userRepository->syncRoles($user, $request->input('roles'));

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): RedirectResponse
    {
        return redirect()->route('users.edit', $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            abort(404);
        }

        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, int $id): RedirectResponse
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            abort(404);
        }

        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        $this->userRepository->update($user, $data);
        $this->userRepository->syncRoles($user, $request->input('roles'));

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            abort(404);
        }

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $this->userRepository->delete($user);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}

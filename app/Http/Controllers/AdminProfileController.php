<?php

namespace App\Http\Controllers;

use App\Models\AdminUser;
use App\Models\Ahli;
use App\Models\Pekerja;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        return redirect()->route('admin.users.students');
    }

    public function students(Request $request): View|RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        $role = 'admin';
        $user = AdminUser::query()->find($request->session()->get('auth_id'));

        return view('admin.admin_users.students', [
            'role' => $role,
            'user' => $user,
            'students' => Ahli::query()->orderBy('nama')->get(),
        ]);
    }

    public function staff(Request $request): View|RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        $role = 'admin';
        $user = AdminUser::query()->find($request->session()->get('auth_id'));

        return view('admin.admin_users.staff', [
            'role' => $role,
            'user' => $user,
            'staff' => Pekerja::query()->orderBy('nama')->get(),
        ]);
    }

    public function create(Request $request, string $type): View|RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        abort_unless(in_array($type, ['student', 'staff'], true), 404);

        $role = 'admin';
        $user = AdminUser::query()->find($request->session()->get('auth_id'));

        return view('admin.admin_users.create', [
            'type' => $type,
            'role' => $role,
            'user' => $user,
        ]);
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'no_matrik' => ['required', 'string', 'max:20', 'unique:ahli,no_matrik'],
            'nama' => ['required', 'string', 'max:100'],
            'nric' => ['required', 'string', 'max:20', 'unique:ahli,nric'],
            'semester' => ['nullable', 'string', 'max:10'],
            'program' => ['nullable', 'string', 'max:50'],
            'no_tel' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100', 'unique:ahli,email'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        Ahli::query()->create([
            'no_matrik' => $validated['no_matrik'],
            'nama' => $validated['nama'],
            'nric' => $validated['nric'],
            'semester' => $validated['semester'] ?? null,
            'program' => $validated['program'] ?? null,
            'no_tel' => $validated['no_tel'] ?? null,
            'email' => $validated['email'] ?? null,
            'password_hash' => Hash::make($validated['password'] ?? $validated['nric']),
            'tarikh_daftar' => now()->toDateString(),
            'status_aktif' => true,
        ]);

        return redirect()
            ->route('admin.users.students')
            ->with('status', 'Student berjaya ditambah. Password default: NRIC.');
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'no_pekerja' => ['required', 'string', 'max:20', 'unique:pekerja,no_pekerja'],
            'nama' => ['required', 'string', 'max:100'],
            'nric' => ['required', 'string', 'max:20', 'unique:pekerja,nric'],
            'jawatan' => ['nullable', 'string', 'max:50'],
            'no_tel' => ['nullable', 'string', 'max:15'],
            'email' => ['nullable', 'email', 'max:100', 'unique:pekerja,email'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        Pekerja::query()->create([
            'no_pekerja' => $validated['no_pekerja'],
            'nama' => $validated['nama'],
            'nric' => $validated['nric'],
            'jawatan' => $validated['jawatan'] ?? null,
            'no_tel' => $validated['no_tel'] ?? null,
            'email' => $validated['email'] ?? null,
            'password_hash' => Hash::make($validated['password'] ?? 'staff12345'),
            'status_aktif' => true,
        ]);

        return redirect()
            ->route('admin.users.staff')
            ->with('status', 'Staff berjaya ditambah. Password default: staff12345.');
    }

    public function edit(Request $request, string $type, int $id): View|RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        $user = $this->findUser($type, $id);

        abort_if(! $user, 404);

        $role = 'admin';
        $adminUser = AdminUser::query()->find($request->session()->get('auth_id'));

        return view('admin.admin_users.edit', [
            'type' => $type,
            'profile' => $user,
            'role' => $role,
            'user' => $adminUser,
        ]);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        $user = $this->findUser($type, $id);

        abort_if(! $user, 404);

        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'nric' => ['nullable', 'string', 'max:20'],
            'no_tel' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'password' => ['nullable', 'string', 'min:6'],
        ];

        if ($type === 'student') {
            $rules['nric'][] = Rule::unique('ahli', 'nric')->ignore($id, 'id_ahli');
            $rules['email'][] = Rule::unique('ahli', 'email')->ignore($id, 'id_ahli');
            $rules['semester'] = ['nullable', 'string', 'max:10'];
            $rules['program'] = ['nullable', 'string', 'max:50'];
        } else {
            $rules['nric'][] = Rule::unique('pekerja', 'nric')->ignore($id, 'id_pekerja');
            $rules['email'][] = Rule::unique('pekerja', 'email')->ignore($id, 'id_pekerja');
            $rules['jawatan'] = ['nullable', 'string', 'max:50'];
        }

        $validated = $request->validate($rules);

        $user->fill(collect($validated)->except('password')->all());

        if (! empty($validated['password'])) {
            $user->password_hash = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route($type === 'student' ? 'admin.users.students' : 'admin.users.staff')
            ->with('status', 'Profil berjaya dikemaskini.');
    }

    public function destroy(Request $request, string $type, int $id): RedirectResponse
    {
        if (! $this->isAdmin($request)) {
            return redirect()->route('login');
        }

        $user = $this->findUser($type, $id);

        abort_if(! $user, 404);

        try {
            $user->delete();
        } catch (QueryException) {
            return redirect()
                ->route($type === 'student' ? 'admin.users.students' : 'admin.users.staff')
                ->withErrors(['delete' => 'Rekod tidak boleh dipadam kerana masih mempunyai data berkaitan.']);
        }

        return redirect()
            ->route($type === 'student' ? 'admin.users.students' : 'admin.users.staff')
            ->with('status', $type === 'student' ? 'Student berjaya dipadam.' : 'Staff berjaya dipadam.');
    }

    private function isAdmin(Request $request): bool
    {
        return $request->session()->get('auth_role') === 'admin';
    }

    private function findUser(string $type, int $id): Ahli|Pekerja|null
    {
        return match ($type) {
            'student' => Ahli::query()->find($id),
            'staff' => Pekerja::query()->find($id),
            default => null,
        };
    }
}

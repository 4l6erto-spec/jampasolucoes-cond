<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private const ROLES = ['administrador', 'sindico', 'portaria', 'morador'];

    public function units()
    {
        $this->authorizeAdmin();

        return view('admin.units.index', [
            'units' => Unit::withCount('users')->orderBy('block')->orderBy('number')->paginate(25),
        ]);
    }

    public function createUnit()
    {
        $this->authorizeAdmin();

        return view('admin.units.form', ['unit' => new Unit(), 'editing' => false]);
    }

    public function storeUnit(Request $request)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'block' => ['nullable', 'string', 'max:100'],
            'number' => ['required', 'string', 'max:50'],
            'floor' => ['nullable', 'integer', 'min:-5', 'max:300'],
            'active' => ['sometimes', 'boolean'],
        ]);
        $data['active'] = $request->boolean('active');
        Unit::create($data);

        return redirect()->route('admin.units.index')->with('success', 'Unidade cadastrada.');
    }

    public function editUnit(Unit $unit)
    {
        $this->authorizeAdmin();

        return view('admin.units.form', compact('unit') + ['editing' => true]);
    }

    public function updateUnit(Request $request, Unit $unit)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'block' => ['nullable', 'string', 'max:100'],
            'number' => ['required', 'string', 'max:50'],
            'floor' => ['nullable', 'integer', 'min:-5', 'max:300'],
            'active' => ['sometimes', 'boolean'],
        ]);
        $data['active'] = $request->boolean('active');
        $unit->update($data);

        return redirect()->route('admin.units.index')->with('success', 'Unidade atualizada.');
    }

    public function users()
    {
        $this->authorizeAdmin();

        return view('admin.users.index', [
            'users' => User::with('unit')->orderBy('name')->paginate(25),
        ]);
    }

    public function createUser()
    {
        $this->authorizeAdmin();

        return view('admin.users.form', [
            'user' => new User(),
            'units' => Unit::where('active', true)->orderBy('block')->orderBy('number')->get(),
            'editing' => false,
            'roles' => self::ROLES,
        ]);
    }

    public function storeUser(Request $request)
    {
        $this->authorizeAdmin();
        $data = $this->validateUser($request);
        $data['password'] = Hash::make($data['password']);
        $data['active'] = $request->boolean('active');
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Usuário cadastrado.');
    }

    public function editUser(User $user)
    {
        $this->authorizeAdmin();

        return view('admin.users.form', [
            'user' => $user,
            'units' => Unit::where('active', true)->orderBy('block')->orderBy('number')->get(),
            'editing' => true,
            'roles' => self::ROLES,
        ]);
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorizeAdmin();
        $data = $this->validateUser($request, $user);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['active'] = $request->boolean('active');
        if ($request->user()->is($user) && ! $data['active']) {
            return back()->withInput()->withErrors(['active' => 'Não é possível desativar a própria conta.']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Usuário atualizado.');
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in(self::ROLES)],
            'unit_id' => ['nullable', 'required_if:role,morador', 'exists:units,id'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:12', 'confirmed'],
            'active' => ['sometimes', 'boolean'],
        ]);
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}

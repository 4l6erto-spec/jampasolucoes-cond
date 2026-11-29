@extends('operations.layout')

@section('content')
    <h1>{{ $editing ? 'Editar usuário' : 'Cadastrar usuário' }}</h1>
    <div class="box">
        <form method="post" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif
            <label for="name">Nome</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required>
            <label for="email">E-mail</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            <label for="phone">Telefone</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
            <label for="role">Perfil</label>
            <select id="role" name="role" required>
                @foreach ($roles as $role)
                    <option value="{{ $role }}" @selected(old('role', $user->role ?: 'morador') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            <label for="unit_id">Unidade (obrigatória para morador)</label>
            <select id="unit_id" name="unit_id"><option value="">Sem unidade</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}" @selected((string) old('unit_id', $user->unit_id) === (string) $unit->id)>{{ $unit->label() }}</option>
                @endforeach
            </select>
            <label for="password">{{ $editing ? 'Nova senha (deixe vazio para manter)' : 'Senha (mínimo 12 caracteres)' }}</label>
            <input id="password" type="password" name="password" @required(! $editing) minlength="12" autocomplete="new-password">
            <label for="password_confirmation">Confirme a senha</label><input id="password_confirmation" type="password" name="password_confirmation" @required(! $editing) minlength="12" autocomplete="new-password">
            <label><input type="checkbox" name="active" value="1" @checked(old('active', $user->exists ? $user->active : true)) style="width:auto"> Usuário ativo</label>
            <button class="btn" type="submit">Salvar</button>
        </form>
    </div>
@endsection

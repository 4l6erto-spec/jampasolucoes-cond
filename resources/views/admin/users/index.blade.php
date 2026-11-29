@extends('operations.layout')

@section('content')
    <h1>Usuários</h1>
    <p><a class="btn" href="{{ route('admin.users.create') }}">Cadastrar usuário</a></p>
    <div class="box">
        <table>
            <thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Unidade</th><th>Telefone</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ ucfirst($user->role) }}</td>
                        <td>{{ $user->unit?->label() ?? '—' }}</td><td>{{ $user->phone ?? '—' }}</td>
                        <td>{{ $user->active ? 'Ativo' : 'Inativo' }}</td>
                        <td><a href="{{ route('admin.users.edit', $user) }}">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Nenhum usuário cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $users->links() }}
    </div>
@endsection

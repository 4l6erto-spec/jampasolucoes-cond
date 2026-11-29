@extends('operations.layout')

@section('content')
    <h1>Unidades</h1>
    <p><a class="btn" href="{{ route('admin.units.create') }}">Cadastrar unidade</a></p>
    <div class="box">
        <table>
            <thead><tr><th>Bloco</th><th>Unidade</th><th>Andar</th><th>Moradores/usuários</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($units as $unit)
                    <tr>
                        <td>{{ $unit->block ?: '—' }}</td><td>{{ $unit->number }}</td><td>{{ $unit->floor ?? '—' }}</td>
                        <td>{{ $unit->users_count }}</td><td>{{ $unit->active ? 'Ativa' : 'Inativa' }}</td>
                        <td><a href="{{ route('admin.units.edit', $unit) }}">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">Nenhuma unidade cadastrada.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $units->links() }}
    </div>
@endsection

@extends('operations.layout')

@section('content')
    <h1>{{ $editing ? 'Editar unidade' : 'Cadastrar unidade' }}</h1>
    <div class="box">
        <form method="post" action="{{ $editing ? route('admin.units.update', $unit) : route('admin.units.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif
            <label for="block">Bloco (opcional)</label><input id="block" name="block" value="{{ old('block', $unit->block) }}">
            <label for="number">Número/identificação</label><input id="number" name="number" value="{{ old('number', $unit->number) }}" required>
            <label for="floor">Andar</label><input id="floor" type="number" name="floor" value="{{ old('floor', $unit->floor) }}">
            <label><input type="checkbox" name="active" value="1" @checked(old('active', $unit->exists ? $unit->active : true)) style="width:auto"> Unidade ativa</label>
            <button class="btn" type="submit">Salvar</button>
        </form>
    </div>
@endsection

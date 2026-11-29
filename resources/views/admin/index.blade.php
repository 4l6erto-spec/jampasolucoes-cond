@extends('operations.layout')

@section('content')
    <h1>Administração</h1>
    <div class="box">
        <p>Gerencie as unidades e os acessos dos moradores e da equipe.</p>
        <p><a class="btn" href="{{ route('admin.units.index') }}">Gerenciar unidades</a></p>
        <p><a class="btn" href="{{ route('admin.users.index') }}">Gerenciar usuários</a></p>
    </div>
@endsection

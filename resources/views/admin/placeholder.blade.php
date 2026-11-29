@extends('operations.layout')

@section('content')
    <h1>Unidade cadastrada</h1>
    <p>A unidade {{ $unit->label() }} foi cadastrada.</p>
@endsection

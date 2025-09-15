@extends('layouts.admin')

@section('content')

    <div>
        <h1>hello world</h1>
        <a href="{{ route('user.create') }}">Cadastrar</a>
    </div>

@endsection


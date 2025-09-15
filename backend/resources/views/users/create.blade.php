@extends('layouts.admin')

@section('content')
    <div class="main-container">

        <h1>Cadastrar Usuário</h1>

        <form action="{{ route('user.store') }}" method="POST">
            @csrf

            @if (session('success'))
                <p style="color: #086">
                    foi
                </p>
            @endif


            <label for="name">Nome</label>

            <input type="text" name='name' id='name' placeholder="digite seu nome" value="{{ old('name') }}"
                required><br><br>

            <label for="email">Email</label>
            <input type="email" name='email' id='email' placeholder="digite seu email" value="{{ old('email') }}"
                required><br><br>

            <label for="password">Senha</label>
            <input type="password" name='password' id='password' placeholder="digite sua senha" required
                value="{{ old('password') }}"><br><br>

            <button type="submit">Cadastrar</button>

        </form>
    </div>
@endsection

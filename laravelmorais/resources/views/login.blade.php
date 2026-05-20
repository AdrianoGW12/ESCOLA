@extends('app')

@section('titulo', 'Login')

@section('vite')
@vite(['resources/css/login.css'])
@endsection

@section('conteudo')

<div class="auth-container">

    <div class="row g-0">

        <!-- LADO ESQUERDO -->

        <div class="col-lg-5">

            <div class="left-side">

                <h1>Escola Recriar</h1>

                <p>
                    Plataforma de matrícula online rápida, segura e moderna.
                </p>

                <p>
                    Faça login para acompanhar sua solicitação
                    ou crie uma conta para iniciar uma nova matrícula.
                </p>

            </div>

        </div>

        <!-- LADO DIREITO -->

        <div class="col-lg-7">

            <div class="right-side">

                <!-- BOTÕES -->

                <div class="tabs">

                    <button type="button" class="tab-btn active" onclick="showLogin()">
                        Login
                    </button>

                    <button type="button" class="tab-btn" onclick="showCadastro()">
                        Cadastro
                    </button>

                </div>

                <!-- LOGIN -->

                @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

                @endif

                @if($errors->login->any())

                <div class="alert alert-danger">

                    <ul>

                        @foreach($errors->login->all() as $erro)

                        <li>{{ $erro }}</li>

                        @endforeach

                    </ul>

                </div>

                @endif

                <div id="loginForm">

                    <h2 class="form-title">
                        Entrar na Plataforma
                    </h2>

                    <form action="{{ route('usuarios.auth') }}" method="POST">

                        @csrf

                        <input
                            type="email"
                            class="form-control"
                            placeholder="Digite seu e-mail"
                            name="email">

                        <input
                            type="password"
                            class="form-control"
                            placeholder="Digite sua senha"
                            name="senha">

                        <button type="submit" class="btn-auth">
                            Entrar
                        </button>

                    </form>

                    <div class="extra-link">
                        <a href="#">
                            Esqueceu sua senha?
                        </a>
                    </div>

                </div>

                <!-- CADASTRO -->

                <div id="cadastroForm" style="display: none;">

                    <h2 class="form-title">
                        Criar Conta
                    </h2>

                    @if($errors->cadastro->any())

                    <div class="alert alert-danger">

                        <ul>

                            @foreach($errors->cadastro->all() as $erro)

                            <li>{{ $erro }}</li>

                            @endforeach

                        </ul>

                    </div>

                    @endif

                    <form action="{{ route('usuarios.store') }}" method="POST">

                        @csrf

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Nome completo"
                            name="nome"
                            value="{{ old('nome') }}">

                        <input
                            type="email"
                            class="form-control"
                            placeholder="E-mail"
                            name="email"
                            value="{{ old('email') }}">

                        <input
                            type="tel"
                            class="form-control"
                            placeholder="Telefone"
                            name="telefone"
                            value="{{ old('telefone') }}">

                        <input
                            type="password"
                            class="form-control"
                            placeholder="Crie uma senha"
                            name="senha">

                        <button type="submit" class="btn-auth">
                            Criar Conta
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Chat GPT :( -->

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const loginForm = document.getElementById("loginForm");
        const cadastroForm = document.getElementById("cadastroForm");

        const buttons = document.querySelectorAll(".tab-btn");

        window.showLogin = function() {

            loginForm.style.display = "block";
            cadastroForm.style.display = "none";

            buttons[0].classList.add("active");
            buttons[1].classList.remove("active");

        }

        window.showCadastro = function() {

            loginForm.style.display = "none";
            cadastroForm.style.display = "block";

            buttons[1].classList.add("active");
            buttons[0].classList.remove("active");

        }

        const erroCadastro = "{{ $errors->cadastro->any() }}";
        const erroLogin = "{{ $errors->login->any() }}";

        if (erroCadastro == "1") {
            showCadastro();
        }

        if (erroLogin == "1") {
            showLogin();
        }

    });
</script>

@endsection
@extends('app')

@section('titulo', 'Painel do Responsável')

@section('vite')
@vite(['resources/css/dashResponsavel.css'])
@endsection

@section('navbar')
@include('partes.navbarlogado')
@endsection

@section('conteudo')

<section class="hero">

    <div class="container">

        <h1>Olá, {{ session('usuario.nome') }} 👋</h1>

        <p>
            Bem-vindo ao Portal da Escola Recriar.
            Gerencie matrículas, acompanhe documentos e visualize o andamento das solicitações.
        </p>

    </div>

</section>

<!-- DASHBOARD -->

<section class="dashboard">

    <div class="container">

        <div class="row g-4">

            <!-- NOVA MATRÍCULA -->

            <div class="col-lg-4">

                <div class="card-custom">

                    <div class="card-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>

                    <h3 class="card-title">
                        Nova Matrícula
                    </h3>

                    <p>
                        Inicie uma nova matrícula online de forma rápida e segura.
                    </p>

                    <a href="{{ route('novamatricula') }}" class="btn-main">
                        Iniciar Matrícula
                    </a>

                </div>

            </div>


            <!-- PERFIL -->

            <div class="col-lg-6">

                <div class="card-custom">

                    <div class="card-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>

                    <h3 class="card-title">
                        Meus Dados
                    </h3>

                    <p>
                        Atualize telefone, endereço, senha e informações pessoais.
                    </p>

                    <a href="{{ route('perfilresponsavel') }}" class="btn-main">
                        Editar Perfil
                    </a>

                </div>

            </div>

            <!-- AVISOS -->

            <div class="col-lg-6">

                <div class="card-custom">

                    <div class="card-icon">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>

                    <h3 class="card-title">
                        Avisos da Escola
                    </h3>

                    @if($ultimoAviso)

                    <h5>

                        {{ $ultimoAviso->titulo }}

                    </h5>

                    <p>

                        {{ $ultimoAviso->descricao }}

                    </p>

                    <small>

                        Publicado em:
                        {{ \Carbon\Carbon::parse($ultimoAviso->created_at)->format('d/m/Y') }}

                    </small>

                    @else

                    <p>

                        Nenhum aviso disponível no momento.

                    </p>

                    @endif

                    <a href="{{ route('avisos.responsavel') }}" class="btn-main mt-3" id="btnaviso">
                        Ver todos os avisos
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script> -->
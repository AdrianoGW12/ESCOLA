@extends('app')

@section('titulo', 'Painel Administrativo')

@section('vite')
@vite(['resources/css/dashAdmin.css'])
@endsection

@section('navbar')
@include('partes.navbaradmin')
@endsection

@section('conteudo')

<!-- HERO -->

<section class="hero-admin">

    <div class="container">

        <div class="hero-content">

            <div>

                <span class="badge-admin">
                    Painel Administrativo
                </span>

                <h1>
                    Bem-vindo, Administrador
                </h1>

                <p>
                    Gerencie matrículas, acompanhe solicitações,
                    publique avisos e administre toda a plataforma escolar.
                </p>

            </div>

            <div class="hero-icon">
                <i class="bi bi-buildings-fill"></i>
            </div>

        </div>

    </div>

</section>

<!-- DASHBOARD -->

<section class="dashboard-admin">

    <div class="container">

        <div class="row g-4">

            <!-- PRÉ MATRÍCULAS -->

            <div class="col-xl-6">

                <div class="admin-card">

                    <div class="card-top">

                        <div class="card-icon blue">
                            <i class="bi bi-journal-check"></i>
                        </div>

                    </div>

                    <h3>
                        Pré-Matrículas
                    </h3>

                    <p>
                        Analise solicitações, visualize documentos
                        e aprove ou rejeite matrículas.
                    </p>

                    <div class="student-list">


                    </div>

                    <a href="#" class="btn-admin">
                        Gerenciar Matrículas
                    </a>

                </div>

            </div>

            <!-- AVISO 1 -->

            <div class="col-xl-3 col-md-6">

                <div class="admin-card">

                    <div class="card-icon orange">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>

                    <h3>
                        Aviso Importante
                    </h3>

                    <p>
                        As matrículas para o ano letivo de 2026
                        já estão oficialmente abertas.
                    </p>

                    <a href="{{ route('avisos.admin') }}" class="btn-admin-outline">
                        Editar Aviso
                    </a>

                </div>

            </div>

            <!-- ALUNOS -->

            <div class="col-lg-4">

                <div class="admin-card">

                    <div class="card-icon purple">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <h3>
                        Alunos Matriculados
                    </h3>

                    <div class="stat-number">
                        1
                    </div>

                    <p>
                        Total de alunos ativos na escola.
                    </p>

                    <a href="#" class="btn-admin-outline">
                        Ver Alunos
                    </a>

                </div>

            </div>

        </div>

    </div>

    </div>

</section>

@endsection
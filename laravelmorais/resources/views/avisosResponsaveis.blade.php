@extends('app')

@section('titulo', 'Todos Avisos')

@section('vite')
@vite(['resources/css/avisosAdmin.css'])
@endsection

@section('navbar')
@include('partes.navbaradmin')
@endsection

@section('conteudo')

<!-- HERO -->

<section class="hero-avisos">

    <div class="container">

        <div class="hero-content">

            <div>

                <span class="badge-admin">
                    Área do Responsável
                </span>

                <h1>
                    Avisos Escolares
                </h1>

                <p>
                    Acompanhe comunicados, eventos e informações importantes enviados pela escola.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- LISTA -->

<!-- <section class="lista-avisos">

    <div class="container">


        <div class="aviso-card">

            <div class="aviso-top">

                <div class="aviso-icon orange">
                    <i class="bi bi-megaphone-fill"></i>
                </div>

                <span class="status-publicado">
                    Publicado
                </span>

            </div>

            <h2>
                Matrículas 2026 Abertas
            </h2>

            <p>
                Informamos que as matrículas para o ano letivo de 2026 já estão abertas.
                Os responsáveis devem enviar a documentação até o prazo final.
            </p>

            <div class="aviso-footer">

                <span>
                    Publicado em: 18/05/2026
                </span>

                <div class="acoes">

                    <a href="#" class="btn-edit">
                        <i class="bi bi-pencil-fill"></i>
                        Editar
                    </a>

                    <button class="btn-delete">
                        <i class="bi bi-trash-fill"></i>
                        Excluir
                    </button>

                </div>

            </div>

        </div>

    </div>

</section> -->
<section class="lista-avisos">

    <div class="container">

        @foreach($avisos as $aviso)

        <div class="aviso-card">

            <div class="aviso-top">

                <div class="aviso-icon orange">

                    <i class="bi bi-megaphone-fill"></i>

                </div>

            </div>

            <h2>

                {{ $aviso->titulo }}

            </h2>

            <p>

                {{ $aviso->descricao }}

            </p>

            <div class="aviso-footer">

                <span>

                    Publicado em:
                    {{ \Carbon\Carbon::parse($aviso->created_at)->format('d/m/Y') }}

                </span>


            </div>

        </div>

        @endforeach

    </div>

</section>

<!-- MODAL -->

<script>
    const abrirModal = document.getElementById('abrirModal');

    const fecharModal = document.getElementById('fecharModal');

    const modal = document.getElementById('modalAviso');

    abrirModal.addEventListener('click', (e) => {

        e.preventDefault();

        modal.classList.add('active');

    });

    fecharModal.addEventListener('click', () => {

        modal.classList.remove('active');

    });
</script>

@endsection
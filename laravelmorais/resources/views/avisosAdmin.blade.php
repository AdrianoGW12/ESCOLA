@extends('app')

@section('titulo', 'Gerenciar Avisos')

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
                    Administração Escolar
                </span>

                <h1>
                    Gerenciar Avisos
                </h1>

                <p>
                    Crie, edite e organize os avisos exibidos no painel dos responsáveis.
                </p>

            </div>

            <a href="#" class="btn-new" id="abrirModal">

                <i class="bi bi-plus-circle-fill"></i>

                Novo Aviso

            </a>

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

                <span class="status-publicado">

                    Publicado

                </span>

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

                <div class="acoes">

                    <button class="btn-edit" data-id="{{ $aviso->id }}" data-titulo="{{ $aviso->titulo }}" data-descricao="{{ $aviso->descricao }}">

                        <i class="bi bi-pencil-fill"></i>Editar

                    </button>

                    <a
                        href="{{ route('avisos.destroy', $aviso->id) }}"
                        class="btn-delete">

                        <i class="bi bi-trash-fill"></i>

                        Excluir

                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</section>

<!-- MODAL -->

<div class="modal-overlay" id="modalAviso">

    <div class="modal-custom">

        <div class="modal-header-custom">

            <h2 id="tituloModal">

                Novo Aviso

            </h2>

            <button class="close-modal" id="fecharModal">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

        <form id="formAviso" action="{{ route('avisos.store') }}" method="POST">

            @csrf

            <div id="methodField"></div>

            <div class="mb-3">

                <label class="form-label">

                    Título

                </label>

                <input
                    type="text"
                    class="form-control"
                    name="titulo"
                    required
                    id="titulo">

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Descrição

                </label>

                <textarea
                    class="form-control"
                    rows="5"
                    name="descricao"
                    required
                    id="descricao"></textarea>

            </div>

            <button type="submit" class="btn-save">

                Salvar Aviso

            </button>

        </form>

    </div>

</div>

<script>
    const abrirModal = document.getElementById('abrirModal');

    const fecharModal = document.getElementById('fecharModal');

    const modal = document.getElementById('modalAviso');

    const form = document.getElementById('formAviso');

    const titulo = document.getElementById('titulo');

    const descricao = document.getElementById('descricao');

    const tituloModal = document.getElementById('tituloModal');

    const methodField = document.getElementById('methodField');

    // NOVO AVISO

    abrirModal.addEventListener('click', (e) => {

        e.preventDefault();

        modal.classList.add('active');

        form.action = "{{ route('avisos.store') }}";

        titulo.value = '';

        descricao.value = '';

        tituloModal.innerText = 'Novo Aviso';

        methodField.innerHTML = '';

    });

    // FECHAR MODAL

    fecharModal.addEventListener('click', () => {

        modal.classList.remove('active');

    });

    // EDITAR

    document.querySelectorAll('.btn-edit').forEach(botao => {

        botao.addEventListener('click', () => {

            modal.classList.add('active');

            const id = botao.dataset.id;

            const tituloAviso = botao.dataset.titulo;

            const descricaoAviso = botao.dataset.descricao;

            titulo.value = tituloAviso;

            descricao.value = descricaoAviso;

            tituloModal.innerText = 'Editar Aviso';

            form.action = `/avisos/${id}`;

            methodField.innerHTML = `
                <input type="hidden" name="_method" value="PUT">
            `;

        });

    });
</script>

@endsection
@extends('app')

@section('titulo', 'Nova Matrícula')

@section('vite')
@vite(['resources/css/dashResponsavel.css'])
@endsection

@section('navbar')
@include('partes.navbarlogado')
@endsection

@section('conteudo')

<section class="hero" id="heronovamatricula">

    <div class="container">

        <h1>Nova Pré-Matrícula</h1>

        <p>
            Preencha os dados abaixo para iniciar o processo de matrícula do aluno.
        </p>

    </div>

</section>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<section class="matricula-section">

    <div class="container">

        <div class="card-custom">

            <form action="{{ route('prematricula.store') }}" method="POST" class="formmatricula" enctype="multipart/form-data">

                @csrf

                <!-- DADOS DO ALUNO -->

                <h2 class="section-title">
                    Dados do Aluno
                </h2>

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Nome Completo
                        </label>

                        <input
                            type="text"
                            name="nome_aluno"
                            class="form-control"
                            placeholder="Digite o nome completo">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Data de Nascimento
                        </label>

                        <input
                            type="date"
                            name="data_nascimento"
                            class="form-control">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Sexo
                        </label>

                        <select
                            name="sexo"
                            class="form-select">

                            <option value="" disabled selected>
                                Selecione
                            </option>

                            <option value="Masculino">
                                Masculino
                            </option>

                            <option value="Feminino">
                                Feminino
                            </option>

                        </select>

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            CPF do Aluno
                        </label>

                        <input
                            type="text"
                            name="cpf_aluno"
                            class="form-control"
                            placeholder="000.000.000-00">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            RG do Aluno
                        </label>

                        <input
                            type="text"
                            name="rg_aluno"
                            class="form-control"
                            placeholder="Digite o RG">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Série Desejada
                        </label>

                        <select
                            name="serie"
                            class="form-select">

                            <option value="" disabled selected>
                                Selecione a série
                            </option>

                            <option>
                                Maternal
                            </option>

                            <option>
                                Jardim I
                            </option>

                            <option>
                                Jardim II
                            </option>

                            <option>
                                1º Ano
                            </option>

                            <option>
                                2º Ano
                            </option>

                            <option>
                                3º Ano
                            </option>

                        </select>

                    </div>

                </div>

                <!-- RESPONSÁVEL -->

                <h2 class="section-title mt-5">
                    Dados do Responsável
                </h2>

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Nome do Responsável
                        </label>

                        <input
                            type="text"
                            name="nome_responsavel"
                            class="form-control"
                            placeholder="Digite o nome">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            CPF
                        </label>

                        <input
                            type="text"
                            name="cpf_responsavel"
                            class="form-control"
                            placeholder="000.000.000-00">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Telefone
                        </label>

                        <input
                            type="tel"
                            name="telefone"
                            class="form-control"
                            placeholder="(75) 99999-9999">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            E-mail
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Digite o e-mail">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Endereço
                        </label>

                        <input
                            type="text"
                            name="endereco"
                            class="form-control"
                            placeholder="Rua, número e bairro">

                    </div>

                </div>

                <!-- INFORMAÇÕES ESCOLARES -->

                <h2 class="section-title mt-5">
                    Informações Escolares
                </h2>

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Escola Anterior
                        </label>

                        <input
                            type="text"
                            name="escola_anterior"
                            class="form-control"
                            placeholder="Nome da escola anterior">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Turno Desejado
                        </label>

                        <select
                            name="turno"
                            class="form-select">

                            <option value="" disabled selected>
                                Selecione
                            </option>

                            <option>
                                Matutino
                            </option>

                            <option>
                                Vespertino
                            </option>

                        </select>

                    </div>

                </div>

                <!-- DOCUMENTOS -->

                <!-- <h2 class="section-title mt-5">
                    Upload de Documentos
                </h2>

                <div class="row g-4">

                    <div class="max-w-md mx-auto rounded-lg overflow-hidden md:max-w-xl"> -->


                <!-- <div class="col-12">

    <label class="form-label">
        Upload dos Documentos
    </label>

    <div class="upload-area">

        <img
            src="{{ asset('images/icons8-upload-de-arquivo-96.png') }}"
            alt="Upload"
            class="upload-icon"
        >

        <h5>
            Arraste arquivos aqui
        </h5>

        <p>
            ou clique para selecionar
        </p>

        <input
            type="file"
            name="documentos[]"
            multiple
            class="upload-input"
        >

    </div>

</div>



                    <div class="col-md-6">

                        <label class="form-label">
                            Certidão de Nascimento
                        </label>

                        <input
                            type="file"
                            name="certidao"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Histórico Escolar
                        </label>

                        <input
                            type="file"
                            name="historico"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Comprovante de Residência
                        </label>

                        <input
                            type="file"
                            name="comprovante"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Cartão de Vacinação
                        </label>

                        <input
                            type="file"
                            name="vacinacao"
                            class="form-control"
                        >

                    </div>

                </div> -->

                <!-- DOCUMENTOS -->

                <h2 class="section-title mt-5">
                    Upload de Documentos
                </h2>

                <div class="row g-4">

                    <!-- CERTIDÃO -->

                    <div class="col-md-3">

                        <div class="upload-box">

                            <img
                                src="{{ asset('images/icons8-upload-de-arquivo-96.png') }}"
                                alt="Upload"
                                class="upload-icon">

                            <h6>Certidão de Nascimento</h6>

                            <p class="upload-text">
                                Clique para enviar
                            </p>

                            <span class="file-name">
                                Nenhum arquivo
                            </span>

                            <input
                                type="file"
                                name="certidao"
                                class="upload-input">

                        </div>

                    </div>

                    <!-- HISTÓRICO -->

                    <div class="col-md-3">

                        <div class="upload-box">

                            <img
                                src="{{ asset('images/icons8-upload-de-arquivo-96.png') }}"
                                alt="Upload"
                                class="upload-icon">

                            <h6>Histórico Escolar</h6>

                            <p class="upload-text">Clique para enviar</p>

                            <span class="file-name">
                                Nenhum arquivo
                            </span>

                            <input
                                type="file"
                                name="historico"
                                class="upload-input">

                        </div>

                    </div>

                    <!-- COMPROVANTE -->

                    <div class="col-md-3">

                        <div class="upload-box">

                            <img
                                src="{{ asset('images/icons8-upload-de-arquivo-96.png') }}"
                                alt="Upload"
                                class="upload-icon">

                            <h6>Comprovante de Residência</h6>

                            <p class="upload-text">Clique para enviar</p>

                            <span class="file-name">Nenhum arquivo</span>

                            <input
                                type="file"
                                name="comprovante"
                                class="upload-input">

                        </div>

                    </div>

                    <!-- VACINAÇÃO -->

                    <div class="col-md-3">

                        <div class="upload-box">

                            <img
                                src="{{ asset('images/icons8-upload-de-arquivo-96.png') }}"
                                alt="Upload"
                                class="upload-icon">

                            <h6>Cartão de Vacinação</h6>

                            <p class="upload-text">Clique para enviar</p>

                            <input
                                type="file"
                                name="vacinacao"
                                class="upload-input">

                            <span class="file-name">
                                Nenhum arquivo
                            </span>

                        </div>

                    </div>

                </div>

                <!-- OBSERVAÇÕES -->

                <h2 class="section-title mt-5">
                    Observações
                </h2>

                <textarea
                    name="observacoes"
                    class="form-control"
                    rows="5"
                    placeholder="Digite informações adicionais importantes..."></textarea>

                <!-- BOTÃO -->

                <div class="text-center mt-5">

                    <button
                        type="submit"
                        class="btn-main">
                        Enviar Pré-Matrícula
                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

<!-- CHAT GPT :( -->

<script>
    const uploadInputs = document.querySelectorAll('.upload-input');

    uploadInputs.forEach(input => {

        input.addEventListener('change', function() {

            const box = this.closest('.upload-box');

            const fileName = box.querySelector('.file-name');

            if (this.files.length > 0) {

                fileName.textContent = this.files[0].name;

                box.classList.add('uploaded');

            }

        });

    });
</script>

@endsection
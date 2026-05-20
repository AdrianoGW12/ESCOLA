@extends('app')

@section('titulo', 'Pré Matrícula')

@section('vite')
@vite(['resources/css/prematricula.css'])
@endsection

@section('conteudo')

<section class="hero">
    <div class="container">
        <h1>Pré-Matrícula Online</h1>
        <p>
            Faça a matrícula do seu filho de forma rápida, segura e totalmente online.
        </p>
    </div>
</section>

<!-- CONTEÚDO -->

<section class="content">
    <div class="container">

        <div class="card-custom">

            <!-- SOBRE -->

            <div class="row mb-5">
                <div class="col-lg-6">
                    <h2 class="section-title">
                        Como funciona?
                    </h2>

                    <p>
                        Nossa pré-matrícula online facilita todo o processo de inscrição escolar.
                        Você poderá enviar os dados do aluno, anexar documentos e acompanhar
                        o status da solicitação sem precisar sair de casa.
                    </p>

                    <p>
                        Após o envio, nossa equipe analisará as informações e entrará em contato
                        para confirmar a matrícula.
                    </p>
                </div>

                <div class="col-lg-6">
                    <h2 class="section-title">
                        Documentos Necessários
                    </h2>

                    <ul class="doc-list">
                        <li>📄 RG ou Certidão de Nascimento do aluno</li>
                        <li>📄 CPF do responsável</li>
                        <li>📄 Comprovante de residência</li>
                        <li>📄 Histórico escolar</li>
                        <li>📄 Cartão de vacinação</li>
                        <li>📄 Foto 3x4 do aluno</li>
                    </ul>
                </div>
            </div>

            <!-- ETAPAS -->

            <h2 class="section-title text-center mb-4">
                Etapas da Matrícula
            </h2>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="step-box">
                        <div class="step-number">1</div>
                        <h5>Cadastro</h5>
                        <p>
                            Crie sua conta ou faça login no sistema.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-box">
                        <div class="step-number">2</div>
                        <h5>Dados do Aluno</h5>
                        <p>
                            Preencha as informações do aluno e responsável.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-box">
                        <div class="step-number">3</div>
                        <h5>Documentos</h5>
                        <p>
                            Envie os documentos necessários para análise.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-box">
                        <div class="step-number">4</div>
                        <h5>Confirmação</h5>
                        <p>
                            Aguarde a aprovação e confirmação da matrícula.
                        </p>
                    </div>
                </div>

            </div>

            <!-- BOTÃO -->

            <div class="text-center mt-5">
                <a href="{{ route('login') }}" class="galaxy-btn">
                    <span class="galaxy-btn__content">
                        <span class="galaxy-btn__text">Iniciar Matrícula</span>
                        <svg
                            class="galaxy-btn__icon"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            width="24"
                            height="24">
                            <path fill="none" d="M0 0h24v24H0z"></path>
                            <path
                                d="M13 14h-2a8.999 8.999 0 0 0-7.968 4.81A10.136 10.136 0 0 1 3 18C3 12.477 7.477 8 13 8V3l10 8-10 8v-5z"
                                fill="currentColor"></path>
                        </svg>
                    </span>
                    <span class="galaxy-btn__glow"></span>
                    <span class="galaxy-btn__stars"></span>
                </a>
            </div>

        </div>

    </div>
</section>

@endsection
@extends('app')

@section('titulo', 'Escola Recriar')

@section('vite')
@vite(['resources/css/home.css'])
@endsection

@section('conteudo')
<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1>
                    Sistema Escolar Moderno e Inteligente
                </h1>

                <p>
                    Gerencie alunos, matrículas, professores e turmas
                    em um único sistema rápido, moderno e eficiente.
                </p>

                <div class="hero-buttons">

                    <a href="{{ route('prematricula') }}" class="cssbuttons-io-button">
                        Fazer Matrícula
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="currentColor" viewBox="0 0 24 24">
                                <path d="m21.45 8.61-9-4.5a1 1 0 0 0-.89 0l-6 3-3 1.5-1 .5a1 1 0 0 0-.55.89v6h2v-5.38l2 1v3.83c0 2.06 3.12 4.56 7 4.56s7-2.49 7-4.56v-3.83l2.45-1.22c.34-.17.55-.52.55-.89s-.21-.72-.55-.89Zm-15 .29L12 6.12l6.76 3.38L12 12.88 5.24 9.5l1.21-.61ZM17 15.45c0 .76-2.11 2.56-5 2.56s-5-1.79-5-2.56v-2.83l4.55 2.28c.14.07.29.11.45.11s.31-.04.45-.11L17 12.62z"></path>
                            </svg>
                            <path d="M0 0h24v24H0z" fill="none"></path>

                            </svg>
                        </div>
                    </a>


                    <a href="#" class="btn-outline-custom">
                        Conhecer Escola
                    </a>

                </div>

            </div>

            <div class="col-lg-6 text-center">

                <img class="meninahome" src="{{ asset('images/smiling-schoolgirl-holding-books-looking-Photoroom.png') }}">

            </div>

        </div>

    </div>

</section>

<!-- FEATURES -->

<section class="py-5">

    <div class="container">

        <div class="section-title">

            <h2>
                Nosso Sistema
            </h2>

            <p>
                Facilitando o processo de matrícula e acompanhamento escolar
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">

                <div class="card card-custom">

                    <h4>👨‍👩‍👧 Responsáveis</h4>

                    <p>
                        Acompanhe informações, comunicados e dados dos alunos com facilidade.
                    </p>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="card card-custom">

                    <h4>📅 Acompanhamento Escolar</h4>

                    <p>
                        Visualize atividades, calendário e atualizações da rotina escolar.
                    </p>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="card card-custom">

                    <h4>📋 Organização Escolar</h4>

                    <p>
                        Gerencie informações importantes da escola com mais controle e agilidade.
                    </p>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="card card-custom">

                    <h4>📝 Matrícula Online</h4>

                    <p>
                        Realize matrículas e atualizações cadastrais de forma rápida e organizada.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- INFO -->

<section class="info-section">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 info-image">

                <img src="{{ asset('images/front-view-woman-reading-something-her-students.jpg') }}">
            </div>

            <div class="col-lg-6">

                <h2>
                    Crescendo com cuidado e aprendizado
                </h2>

                <p>
                    Nossa escola valoriza cada etapa da infância, oferecendo um ambiente acolhedor onde as crianças aprendem, brincam e desenvolvem suas habilidades com alegria.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- CONTACT -->

<section class="contact">

    <div class="container">

        <h2>
            Entre em contato
        </h2>

        <p>📍 Rua Intendente Abdon, 980 - Queimadinha, Feira de Santana - BA <br>
            📍 Av. Artêmia Pires, 8742 - Sim, Feira de Santana - BA</p>
        <p>📞 (75) 98276-8945</p>
        <p>✉️ @escolarecriar_sim</p>

    </div>

</section>
@endsection
@extends('app')

@section('titulo', 'Meu Perfil')

@section('vite')
@vite(['resources/css/dashResponsavel.css'])
@vite(['resources/css/perfilresponsavel.css'])
@endsection

@section('navbar')
@include('partes.navbarlogado')
@endsection

@section('conteudo')

<section class="hero-profile">

    <div class="container">

        <div class="profile-header">

            <div class="profile-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>

                <h1>
                    Meu Perfil
                </h1>

                <p>
                    Atualize suas informações pessoais e mantenha seus dados sempre corretos.
                </p>

            </div>

        </div>

    </div>

</section>

<section class="profile-section">

    <div class="container">

        <div class="profile-card">

            <form action="" method="POST">

                @csrf

                <!-- DADOS PESSOAIS -->

                <h2 class="section-title">
                    Dados Pessoais
                </h2>

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Nome Completo
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="nome"
                            value="{{ session('usuario_nome') }}">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            E-mail
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            value="adriano@email.com">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            CPF
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="cpf"
                            placeholder="000.000.000-00">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Telefone
                        </label>

                        <input
                            type="tel"
                            class="form-control"
                            name="telefone"
                            placeholder="(75) 99999-9999">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Data de Nascimento
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            name="data_nascimento">

                    </div>

                </div>

                <!-- ENDEREÇO -->

                <h2 class="section-title mt-5">
                    Endereço
                </h2>

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Rua
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="rua"
                            placeholder="Digite sua rua">

                    </div>

                    <div class="col-md-2">

                        <label class="form-label">
                            Número
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="numero">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Bairro
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="bairro">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Cidade
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="cidade">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Estado
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="estado">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            CEP
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="cep"
                            placeholder="00000-000">

                    </div>

                </div>

                <!-- SEGURANÇA -->

                <h2 class="section-title mt-5">
                    Segurança
                </h2>

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Nova Senha
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            name="nova_senha"
                            placeholder="Digite uma nova senha">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Confirmar Senha
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            name="confirmar_senha"
                            placeholder="Confirme a senha">

                    </div>

                </div>

                <!-- BOTÕES -->

                <div class="profile-actions">

                    <button
                        type="submit"
                        class="btn-save">
                        Salvar Alterações
                    </button>

                    <button
                        type="reset"
                        class="btn-cancel">
                        Cancelar
                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

@endsection
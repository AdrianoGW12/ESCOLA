<nav class="navbar navbar-expand-lg fixed-top">

    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            <img class="logonavbar" src="{{ asset('images/iconelogo.png') }}">
            Escola Recriar
        </a>

        <button
            class="navbar-toggler bg-light"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Início
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Sobre
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Cursos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Contato
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        Entrar
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>
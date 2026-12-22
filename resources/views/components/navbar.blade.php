<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{route('homepage')}}"><img src="/img/cap_bianco.png" alt="Logo del blog" class="custom-logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link 
                    @if(Route::currentRouteName() == 'homepage') active @endif                   
                    " href="{{route('homepage')}}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(Route::currentRouteName() == 'about-us') active @endif                   
                    " href="{{route('about-us')}}">About Us</a>
                </li>
                 <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        I miei articoli
                        </a>
                        <ul class="dropdown-menu">
                        <li><a class="dropdown-item @if(Route::currentRouteName() == 'services') active @endif" href="{{route('services')}}">Tutti i miei articoli</a></li>
                        </ul>
                    </li>
                <li class="nav-item">
                    <a class="nav-link @if(Route::currentRouteName() == 'contacts') active @endif" href="{{route('contacts')}}">Contacts</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
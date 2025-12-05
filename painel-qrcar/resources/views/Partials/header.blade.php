{{-- Abrir e fechar menu --}}
<div class="logo-wrapper d-flex align-items-center col-auto">
    <a href="{{ route('home') }}">
        <img class="light-logo img-fluid" src="{{ asset('/assets/images/logo/logo-dark.png') }}" alt="logo" />
        <img class="dark-logo img-fluid" src="{{ asset('/assets/images/logo/logo-dark.png') }}" alt="logo" />
    </a>
    <a class="close-btn toggle-sidebar" href="javascript:void(0)">
        <svg class="svg-color">
            <use href="{{ asset('/assets/svg/iconly-sprite.svg#Category') }}"></use>
        </svg></a>
</div>


<div class="page-main-header col">
    <div class="header-left"></div>

    <div class="nav-right">
        <ul class="header-right">
            {{-- Thema Claro/Escuro --}}
            <li class="search d-lg-none d-flex"> 
                <a href="javascript:void(0)">
                    <svg>
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Search') }}"></use>
                    </svg>
                </a>
            </li>
            {{-- <li> 
                <a class="dark-mode" href="javascript:void(0)">
                    <svg>
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#moondark') }}"></use>
                    </svg>
                </a>
            </li> --}}
            {{-- Fim Thema --}}
           
            {{-- Notificações --}}
            <li class="custom-dropdown">
                <a href="javascript:void(0)">
                    <svg>
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#notification') }}"></use>
                    </svg>
                </a>
                <span class="badge rounded-pill badge-primary" id="notification-icon-badge">{{ $totalNotificacoesNaoLidas }}</span>
                
                <div class="custom-menu notification-dropdown py-0 overflow-hidden">
                    <div class="d-flex justify-content-between align-items-start px-3 py-2 bg-primary-light dropdown-title">
                        <div class="">
                            <h3 class="title  m-0">Notificações</h3>
                            <span class="font-bold" id="notification-data"></span>
                        </div>
                        <div class="font-primary align-self-center">
                            <a href="/notificacoes">Ver Todas</a>
                        </div>
                    </div>
                
                    <ul class="activity-timeline">
                        @include('partials.itensNotificacao')
                    </ul>
                </div>
                

            </li>
            {{-- Fim notificações --}}


            {{-- Full Screen --}}
            <li>
                <a class="full-screen" href="javascript:void(0)">
                    <svg>
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#scanfull') }}"></use>
                    </svg>
                </a>
            </li>
            {{-- FIM Screen --}}

            {{-- PROFILE --}}
            <li class="profile-nav custom-dropdown">
                <div class="user-wrap">
                    <div class="user-img"><img src="{{ asset('/assets/profile_images/' . $image) }}" alt="user" />
                    </div>
                    <div class="user-content">
                        <h6>{{ Str::upper(Str::words($user->name, 2)) }}</h6>
                        <p class="mb-0">{{ Str::ucfirst($user->role->name) }}<i class="fa-solid fa-chevron-down"></i></p>
                    </div>
                </div>
                <div class="custom-menu overflow-hidden">
                    <ul class="profile-body">
                        {{-- <li class="d-flex">
                            <svg class="svg-color">
                                <use href="{{ asset('/assets/svg/iconly-sprite.svg#Profile') }}"></use>
                            </svg><a class="ms-2" href="user-profile.html">Conta</a>
                        </li> --}}
                        <li class="d-flex">
                            <svg class="svg-color">
                                <use href="{{ asset('/assets/svg/iconly-sprite.svg#Login') }}"></use>
                            </svg><a class="ms-2" href="{{ route('logout') }}">Sair</a>
                        </li>
                    </ul>
                </div>
            </li>
            {{-- FIM PROFILE --}}
        </ul>
    </div>
</div>

{{-- Teste --}}
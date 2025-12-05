<!-- Page sidebar start-->
<aside class="page-sidebar">
    <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
    <div class="main-sidebar" id="main-sidebar">
        <ul class="sidebar-menu" id="simple-bar">
            <li class="pin-title sidebar-main-title">
                <div>
                    <h5 class="sidebar-title f-w-700">Fixado</h5>
                </div>
            </li>

            {{-- Principal --}}
            <li class="sidebar-main-title">
                <div>
                    <h5 class="f-w-700 sidebar-title">PRINCIPAL</h5>
                </div>
            </li>

            <li class="sidebar-list">
                <i class="fa-solid fa-thumbtack"></i>
                <a class="sidebar-link" href="{{ route('home') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Home-dashboard') }}"></use>
                    </svg>
                    <h6>Dashboards</h6>
                </a>
            </li>

             <li class="sidebar-list">
                <a class="sidebar-link" href="{{ route('users') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Profile') }}"></use>
                    </svg>
                    <h6 class="f-w-600">Usuários</h6>
                </a>
            </li>

            <li class="sidebar-list">
                <a class="sidebar-link" href="{{ route('perfis.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Profile') }}"></use>
                    </svg>
                    <h6 class="f-w-600">Perfis</h6>
                </a>
            </li>

            <li class="sidebar-list"> 
                <a class="sidebar-link" href="javascript:void(0)">
                    <svg class="stroke-icon">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Activity') }}"></use>
                    </svg>
                    <h6 class="f-w-600">Marketing</h6><i class="iconly-Arrow-Right-2 icli"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('slides.index') }}">Slides</a></li>

                    <li><a href="{{ route('popups.index') }}">Popups</a></li>
                </ul>
            </li>

            <li class="sidebar-list">
                <a class="sidebar-link" href="{{ route('assinantes.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Profile') }}"></use>
                    </svg>
                    <h6 class="f-w-600">Assinantes</h6>
                </a>
            </li>

            <li class="sidebar-list">
                <a class="sidebar-link" href="{{ route('planos.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Profile') }}"></use>
                    </svg>
                    <h6 class="f-w-600">Planos</h6>
                </a>
            </li>

            <li class="sidebar-list">
                <a class="sidebar-link" href="{{ route('perfis.index') }}">
                    <svg class="stroke-icon">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Profile') }}"></use>
                    </svg>
                    <h6 class="f-w-600">Notificações</h6>
                </a>
            </li>

            <li class="sidebar-list"> 
                <a class="sidebar-link" href="javascript:void(0)">
                    <svg class="stroke-icon">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#Activity') }}"></use>
                    </svg>
                    <h6 class="f-w-600">Gerenciar Ficha Técnica</h6><i class="iconly-Arrow-Right-2 icli"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('gerenciarCarros.index') }}">Carros</a></li>
                    <li><a href="{{ route('popups.index') }}">Motos</a></li>
                    <li><a href="{{ route('popups.index') }}">Caminhões</a></li>
                </ul>
            </li>

           
        </ul>
    </div>
    <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
</aside>
<!-- Page sidebar end-->
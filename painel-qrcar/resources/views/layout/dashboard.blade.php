<!DOCTYPE html >
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Painel administrativo QRCAR">
    <meta name="author" content="Criacao Online">
    <title>Painel QRCAR</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon icon-->
    <link rel="icon" href="{{ asset('/assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('/images/favicon.png') }}" type="image/x-icon">
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&amp;display=swap" rel="stylesheet">
    <!-- Flag icon css -->
    <link rel="stylesheet" href="{{ asset('/assets/css/vendors/flag-icon.css') }}">
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{ asset('/assets/css/iconly-icon.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/bulk-style.css') }}">
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{ asset('/assets/css/themify.css') }}">
    <!--fontawesome-->
    <link rel="stylesheet" href="{{ asset('/assets/css/fontawesome-min.css') }}">
    <!-- Whether Icon css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/vendors/weather-icons/weather-icons.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/vendors/scrollbar.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/vendors/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/vendors/slick.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/vendors/slick-theme.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/vendors/todo.css') }}"/>
    {{-- Filepond --}}
    <link href="{{ asset('/assets/libs/filepond/filepond.min.css') }}" rel="stylesheet" >
    <link href="{{ asset('/assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}" rel="stylesheet" >
    <link href="{{ asset('/assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.css') }}" rel="stylesheet" >
    
    <link href="{{ asset('/assets/css/toastr.min.css') }}" rel="stylesheet" >

    <link href="{{ asset('/assets/css/vendors/datatable/datatables.min.css') }}" rel="stylesheet" >

    <script src="{{ asset('/assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('/assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <!-- App css -->
    <link rel="stylesheet" href="{{ asset('/assets/scss/style.css') }}"/>
    <link id="color" rel="stylesheet" href="{{ asset('/assets/css/color-1.css') }}" media="screen"/>

  </head>
  <body>

    @php
      $user = Auth::user();
      $totalNotificacoesNaoLidas = Auth::user()->unreadNotifications->count();
      $image = $user->profile_picture ? $user->profile_picture : 'img_padrao.jpg';
    @endphp

    <!-- page-wrapper Start-->
    <!-- tap on top starts-->
    <div class="tap-top"><i class="iconly-Arrow-Up icli"></i></div>
    <!-- tap on tap ends-->
    <!-- loader-->
    <div class="loader-wrapper">
      <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
    </div>
    <div class="page-wrapper compact-wrapper" id="pageWrapper"> 
      
        <header class="page-header row" style="z-index: 999">
            @include('partials.header');
        </header>
      
      <!-- Page Body Start-->
      <div class="page-body-wrapper" style="padding-right: 0.5em;"> 

        {{-- NavBar --}}
        @include('partials.nav')
        {{-- FIM NAV --}}

        {{-- Conteudo --}}
        @yield('content')
        {{-- Conteudo --}}

        @include('modais.exclusao')
        @include('modais.edicao')

        
        {{-- Footer --}}
        @include('partials.footer')
        {{-- Fim Footer --}}

      </div>
    </div>


    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1100">
      <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
          <div class="toast-header">
              <strong class="me-auto" id="toast-title">Notificação</strong>
              <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body" id="toast-message"></div>
      </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializa o toast
        const toastEl = document.getElementById('liveToast');
        const toastTitle = document.getElementById('toast-title');
        const toastMessage = document.getElementById('toast-message');
        const toast = new bootstrap.Toast(toastEl);
        
        // Função para mostrar toast
        function showToast(type, title, message) {
            // Remove classes de tipo anteriores
            toastEl.classList.remove('bg-primary', 'bg-success', 'bg-danger', 'bg-warning');
            
            // Adiciona classe conforme o tipo
            switch(type) {
                case 'success':
                    toastEl.classList.add('bg-success');
                    break;
                case 'error':
                    toastEl.classList.add('bg-danger');
                    break;
                case 'warning':
                    toastEl.classList.add('bg-warning');
                    break;
                default:
                    toastEl.classList.add('bg-primary');
            }
            
            // Define título e mensagem
            toastTitle.textContent = title;
            toastMessage.textContent = message;
            
            // Mostra o toast
            toast.show();
        }
    
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                showToast('error', 'Erro', '{{ $error }}');
            @endforeach
        @endif
    
        @if(session('success'))
            showToast('success', 'Sucesso', '{{ session('success') }}');
        @endif
    
        @if(session('error'))
            showToast('error', 'Erro', '{{ session('error') }}');
        @endif
    });
    </script>


    <!-- jquery-->
    <script src="{{ asset('/assets/js/vendors/jquery/jquery.min.js') }}"></script>

    <!-- bootstrap js-->
    <script src="{{ asset('/assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('/assets/js/vendors/bootstrap/dist/js/popper.min.js') }}" defer></script>
    
    <!--fontawesome-->
    <script src="{{ asset('/assets/js/vendors/font-awesome/fontawesome-min.js') }}"></script>
    <!-- feather-->
    <script src="{{ asset('/assets/js/vendors/feather-icon/feather.min.js') }}"></script>
    <script src="{{ asset('/assets/js/vendors/feather-icon/custom-script.js') }}"></script>
    <script src="{{ asset('/assets/js/todo/todo.js') }}"></script>
    <!-- sidebar -->
    <script src="{{ asset('/assets/js/sidebar.js') }}"></script>
    <!-- height_equal-->
    <script src="{{ asset('/assets/js/height-equal.js') }}"></script>
    <!-- config-->
    <script src="{{ asset('/assets/js/config.js') }}"></script>
     <!-- apex-->
     <script src="{{ asset('/assets/js/chart/apex-chart/apex-chart.js') }} "></script>
     <script src="{{ asset('/assets/js/chart/apex-chart/stock-prices.js') }}"></script>
     <!-- page_apex-->
     <script src="{{ asset('/assets/js/chart/apex-chart/chart-custom.js') }}"></script>
     <!-- Waves-->
     <link href="{{ asset('/assets/libs/node-waves/waves.min.css') }}" rel="stylesheet" >

    <!-- scrollbar-->
    <script src="{{ asset('/assets/js/scrollbar/simplebar.js') }}"></script>
    <script src="{{ asset('/assets/js/scrollbar/custom.js') }}"></script>
    <!-- slick-->
    <script src="{{ asset('/assets/js/slick/slick.min.js') }}"></script>
    <script src="{{ asset('/assets/js/slick/slick.js') }}"></script>
    <!-- data_table-->
    <script src="{{ asset('/assets/js/js-datatables/datatables/jquery.dataTables.min.js') }}"></script>
    <!-- page_datatable-->
    <script src="{{ asset('/assets/js/js-datatables/datatables/datatable.custom.js') }}"></script>
    <!-- page_datatable1-->
    <script src="{{ asset('/assets/js/js-datatables/datatables/datatable.custom1.js') }}"></script>
    <!-- page_datatable-->
    <script src="{{ asset('/assets/js/datatable/datatables/datatable.custom.js') }}"></script>
    {{-- Filepond --}}
    <script src="{{ asset('/assets/libs/filepond/filepond.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-image-crop/filepond-plugin-image-crop.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-image-resize/filepond-plugin-image-resize.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/filepond-plugin-image-transform/filepond-plugin-image-transform.min.js') }}"></script>
    <!-- Sweetalert js-->
    <script src="{{ asset('/assets/js/sweetalert/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('/assets/js/sweet-alerts.js') }}"></script>
    <script src="{{ asset('/assets/js/sweetalert/sweetalert-custom.js') }}"></script>
    <!-- theme_customizer-->
    {{-- <script src="{{ asset('/assets/js/theme-customizer/customizer.js') }}"></script> --}}
    <!-- tilt-->
    <script src="{{ asset('/assets/js/animation/tilt/tilt.jquery.js') }}"></script>
    <!-- page_tilt-->
    <script src="{{ asset('/assets/js/animation/tilt/tilt-custom.js') }}"></script>
    <!-- dashboard_1-->
    <script src="{{ asset('/assets/js/dashboard/dashboard_1.js') }}"></script>
    {{-- Toast --}}
    <script src="{{ asset('/assets/js/toastr.min.js') }}"></script>
     <!-- Node Waves JS-->
     <script src="{{ asset('/assets/libs/node-waves/waves.min.js') }}"></script>
     <!-- JQUERY MASK-->
     {{-- <script src="{{ asset('/assets/js/jquery.mask.js') }}"></script> --}}
    <script src="{{ asset('/assets/libs/jQuery-Mask/jQuery-Mask-Plugin-master/dist/jquery.mask.js') }}" type="module"></script>
    <!-- Internal Choices JS -->
    <script src="{{ asset('/assets/js/choices.js') }}"></script>


    <script src="{{ asset('/assets/js/datatable_novo/datatables.min.js') }}"></script>

    <!-- custom script -->
    <script src="{{ asset('/assets/js/script.js') }}" type="module"></script>  

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#input_prestador, #input_prestador_substituto, #input_rede').select2({
                placeholder: "Selecione...",
                allowClear: true
            });
        });

        $("#input_tipo_movimento").change(function() {
            let tipoMovimento = $(this).val();
            if(tipoMovimento == 2){
                $("#substituto").removeClass("d-none")
            }else{
                $("#substituto").addClass("d-none")
            }
        });
    </script>
    <!-- notificação -->
    {{-- <script src="{{ asset('/assets/js/notification.js') }}"></script> --}}
  </body>
</html>
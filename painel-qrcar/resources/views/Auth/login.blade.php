@extends('layout.app')

@section('content')

<!-- login page start-->
<div class="container-fluid">
  <div class="row">
    <div class="col-xl-7 login_bs_validation"><img class="bg-img-cover bg-center" src="{{ asset('/assets/images/login/Imagem-login.png') }}" alt="looginpage"></div>
    <div class="col-xl-5 p-0">
      <div class="login-card login-dark login-bg">
        <div>
            <div>
                <a class="logo text-center" href="{{ route('login') }}">
                    <img class="img-fluid for-light m-auto" src="{{ asset('/assets/images/logo/logo-dark.png') }}" alt="looginpage">
                    <img class="for-dark" src="{{ asset('/assets/images/logo/logo1.png') }}" alt="logo">
                </a>
            </div>
          <div class="login-main"> 
            <form class="theme-form" action="{{ route('login.entrar') }}" method="POST">
              @csrf
              <h2 class="text-center">Acesso ao Painel</h2>
              <p class="text-center">Entre com seu email e senha para o login</p>
              <div class="form-group">
                <label class="col-form-label">Endereço de email</label>
                <input class="form-control" type="email" required="" name="login[email]" value="{{ old('login.email') }}" placeholder="Test@email.com">
              </div>
              <div class="form-group">
                <label class="col-form-label">Senha</label>
                <div class="form-input position-relative">
                  <input class="form-control" type="password" data-password-input="main" name="login[password]" required="" value="{{ old('login.password') }}" placeholder="*********">
                  <div class="show-hide" data-password-toggle="main"><span class="show"></span></div>
                </div>
              </div>
              <div class="form-group mb-0 checkbox-checked">
                {{-- <div class="form-check checkbox-solid-info">
                    <input class="form-check-input" id="solid6" type="checkbox" >
                    <label class="form-check-label" for="solid6">Lembrar senha</label>
                </div> --}}
                
                <a class="link" href="{{ route('login.recuperar-senha') }}">Esqueceu sua senha?</a>
                <div class="text-end mt-3">
                  <button class="btn btn-primary btn-block w-100" type="submit">Entrar</button>
                </div>
              </div>

              <!-- Exibir erros de validação -->
              @if ($errors->any())
              <div class="alert alert-dismissible mt-3">
                  <ul>
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>

              <div class="toast-container position-fixed bottom-0 end-0 p-3 toast-index toast-rtl">
                <div class="toast hide toast fade" id="liveToast1" role="alert" aria-live="assertive" aria-atomic="true">
                  <div class="d-flex justify-content-between alert-secondary">
                    <div class="toast-body">Your time over after 5 minute.</div>
                    <button class="btn-close btn-close-white me-2 m-auto" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
                  </div>
                </div>
              </div>
          @endif
             
              <script>
                (function() {
                'use strict';
                window.addEventListener('load', function() {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                event.preventDefault();
                event.stopPropagation();
                }
                form.classList.add('was-validated');
                }, false);
                });
                }, false);
                })();
              </script>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
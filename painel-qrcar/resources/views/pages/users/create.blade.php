@extends('layout.dashboard')

@section('content')

<div class="page-body">

    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Usuários</h2>
            <p class="mb-0 text-title-gray">
                Criar um novo usuário!
            </p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Usuários</li>
              <li class="breadcrumb-item active">Criar</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    

    <div class="col-sm-12">
        <div class="card">
            <div class="card-header pb-0 card-no-border d-flex justify-content-end align-items-center">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary" type="button">voltar</a>
            </div>
            <div class="card-body">

                <form action="{{ route('users-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                            <label for="form-text" class="form-label fs-14 text-dark">Nome completo</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" id="form-text" placeholder="">
                        </div>
                        <div class="mb-3">
                            <label for="form-email" class="form-label fs-14 text-dark">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" id="form-email" placeholder="">
                        </div>
                        
                        <div class="mb-3">
                            <label for="form-role" class="form-label fs-14 text-dark">Função</label>
                            <select name="role" class="form-select" id="form-role">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label text-default">Senha</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" name="password" id="password" value="{{ old("password") }}" placeholder="password">
                                <button class="btn btn-light" onclick="createpassword('password',this)" type="button" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="confirmpassword" class="form-label text-default">Confirmar senha</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" name="confirm-password" value="{{ old("confirm-password") }}" id="confirmpassword" placeholder="confirm password">
                                <button class="btn btn-light" onclick="createpassword('confirmpassword',this)" type="button" id="button-addon21"><i class="ri-eye-off-line align-middle"></i></button>
                            </div>
                        </div>

                        <div class="col-xl-12 mb-3">
                            <ul class="password-requirements">
                                <li class="op-5">Deve ter no mínimo 6 Dígitos</li>
                                <li class="op-5">Deve conter pelo menos uma letra Maiúscula</li>
                                <li class="op-5">Deve conter pelo menos uma letra Minúscula</li>
                                <li class="op-5">Não pode números sequenciais</li>
                            </ul>
                        </div>


                    <button class="btn btn-primary mt-5" type="submit">Cadastrar</button>
                </form>

            </div>
        </div>
    </div>

</div>

@endsection
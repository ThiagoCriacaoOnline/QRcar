@extends('layout.dashboard')

@section('content')
<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Usuários (PAINEL)</h2>
            <p class="mb-0 text-title-gray">Lista dos Usuários</p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Ususários</li>
              <li class="breadcrumb-item active">Todos</li>
            </ol>
          </div>
        </div>
      </div>
    </div>


    <!-- Zero Configuration  Starts-->
    <div class="col-sm-12">
        <div class="card">
          {{-- @if (in_array('cadastrar_usuarios', $userPermissionsDTO->getPermissions())) --}}
            <div class="card-header pb-0 card-no-border d-flex justify-content-end align-items-center">
                <a href="{{ route('users-createForm') }}" class="btn btn-primary" type="button">Cadastrar</a>
            </div>
          {{-- @endif --}}
          <div class="card-body">
            <div class="table-responsive">
              <table id="responsiveTable" class="table table-bordered text-nowrap w-100">
                  <thead>
                      <tr>
                          <th>Nome</th>
                          <th>email</th>
                          <th>Tipo</th>
                          <th>Status</th>
                          <th>Último Login</th>
                          <th>Ação</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach ($users as $user)
                          <tr>
                              <td>{{ ucfirst(trans($user->name)) }}</td>
                              <td>{{ $user->email }}</td>
                              <td>{{ $user->role->name }}</td>
                              <td>
                                  @if($user->status == true)
                                      <span class="badge text-bg-success">Ativo</span>
                                  @else
                                      <span class="badge text-bg-danger mb-4">Inativo</span>
                                  @endif
                              </td>
                              <td>{{ $user->last_login ? \Carbon\Carbon::parse($user->last_login)->format('d/m/Y - H:i:s') : '-' }}</td>
                              <td>
                                  <div class="hstack gap-2 flex-wrap align-items-center justify-content-center"> 
                                    {{-- @if (in_array('editar_usuarios', $userPermissionsDTO->getPermissions())) --}}
                                      <a href="{{ route('users-updateForm', ['id' => $user->id]) }}" class="text-info fs-14 lh-1">
                                          <i class="icon-pencil-alt"></i>
                                      </a>
                                    {{-- @endif --}}

                                    {{-- @if (in_array('excluir_usuarios', $userPermissionsDTO->getPermissions())) --}}
                                      <a href="javascript:void(0);"
                                          class="text-danger fs-14 lh-1 delete-btn"
                                          data-bs-toggle="modal"
                                          data-bs-target="#exampleModalScrollable2"
                                          data-id="{{ $user->id }}"
                                          data-index-delete="17"
                                          data-entity-id="{{ $user->id }}"
                                          data-name="{{ $user->name }}">
                                          <i class="icon-trash"></i>
                                      </a>
                                    {{-- @endif --}}
                                  </div>
                              </td>
                          </tr>
                      @endforeach    
                  </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- Zero Configuration  Ends-->

</div>

@endsection

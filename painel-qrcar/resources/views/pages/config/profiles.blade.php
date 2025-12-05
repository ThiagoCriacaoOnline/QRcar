@extends('layout.dashboard')

@section('content')
<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Perfil de usuário (PAINEL)</h2>
            <p class="mb-0 text-title-gray">Lista dos Perfis</p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Perfis</li>
              <li class="breadcrumb-item active">Todos</li>
            </ol>
          </div>
        </div>
      </div>
    </div>


    <!-- Zero Configuration  Starts-->
    <div class="col-sm-12">
        <div class="card">
            {{-- @if (in_array('cadastrar_perfil', $userPermissionsDTO->getPermissions())) --}}
                <div class="card-header pb-0 card-no-border d-flex justify-content-end align-items-center">
                    <a href="{{ route('perfil-createForm') }}" class="btn btn-primary" type="button">Cadastrar</a>
                </div>
            {{-- @endif --}}
          <div class="card-body">
            <div class="table-responsive">
              <table id="responsiveTable" class="table table-bordered text-nowrap w-100">
                    <thead>
                        <tr>
                            <th>Perfil</th>
                            <th>Descrição</th>
                            <th>Permissões</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role) 
                            <tr>
                                <td>{{ ucfirst(trans($role->name)) }}</td>
                                <td>{{ $role->description }}</td>
                                <td>
                                    @if(trim(strtolower($role->name)) == "admin")
                                        Todas
                                    @else
                                        @foreach ($role->permissions as $permission)
                                            {{ $permission->description }}
                                            <br>
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @if($role->status == true)
                                        <span class="badge text-bg-success">Ativo</span>
                                    @else
                                        <span class="badge text-bg-danger mb-4">Inativo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="hstack gap-2 flex-wrap">
                                        @if(trim(strtolower($role->name)) != "admin")
                                            
                                            {{-- @if (in_array('editar_perfil', $userPermissionsDTO->getPermissions())) --}}
                                                <a href="{{ route('perfil-editForm', ['id' => $role->id]) }}" class="text-info fs-14 lh-1">
                                                    <i class="icon-pencil-alt"></i>
                                                </a>
                                            {{-- @endif --}}

                                            {{-- @if (in_array('excluir_perfil', $userPermissionsDTO->getPermissions())) --}}
                                                <a href="javascript:void(0);"
                                                    class="text-danger fs-14 lh-1 delete-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#exampleModalScrollable2"
                                                    data-id="{{ $role->id }}"
                                                    data-index-delete="16"
                                                    data-entity-id="{{ $role->id }}"
                                                    data-name="{{ $role->name }}">
                                                    <i class="icon-trash"></i>
                                                </a>
                                            {{-- @endif --}}
                                        @endif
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
@extends('layout.dashboard')

@section('content')
<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Planos</h2>
            <p class="mb-0 text-title-gray">Lista dos Planos de Contratação</p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Planos</li>
              <li class="breadcrumb-item active">Todos</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="col-sm-12">
        <div class="card">
          {{-- @if (in_array('cadastrar_usuarios', $userPermissionsDTO->getPermissions())) --}}
            <div class="card-header pb-0 card-no-border d-flex justify-content-end align-items-center">
                <a href="{{ route('planos.create') }}" class="btn btn-primary" type="button">Cadastrar Plano</a>
            </div>
          {{-- @endif --}}

            <div class="card-body">
              <div class="table-responsive">
                <table id="responsiveTable" class="table table-bordered text-nowrap w-100">
                  <thead>
                      <tr>
                          <th>Nome</th>
                          <th>Tipo</th>
                          <th>Duração</th>
                          <th>Limite de veículos</th>
                          <th>QNT de assinantes</th>
                          <th>Status</th>
                          <th>Ação</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach ($planos as $plano)
                          <tr>
                              <td>{{ ucfirst(trans($plano->nome)) }}</td>
                              <td>{{ $plano->tipo }}</td>
                              <td>{{ $plano->duracao_dias }}</td>
                              <td>{{ $plano->limite_de_veiculos }}</td>
                              <td class="hstack gap-2 flex-wrap align-items-center justify-content-center">{{ count($plano->assinantes) }}</td>
                              <td>
                                <div class="hstack gap-2 flex-wrap align-items-center justify-content-center">
                                    <label class="form-check-label">
                                        <span class="badge badge-{{ $plano->status ? 'success' : 'danger' }}">
                                            {{ $plano->status ? 'Ativo' : 'Inativo' }}
                                        </span>
                                    </label>
                                </div>
                              </td>
                              <td>
                                  <div class="hstack gap-2 flex-wrap align-items-center justify-content-center"> 
                                    {{-- @if (in_array('editar_usuarios', $userPermissionsDTO->getPermissions())) --}}
                                      <a href="{{ route('planos.editForm', ['id' => $plano->id]) }}" class="text-info fs-14 lh-1">
                                          <i class="icon-pencil-alt"></i>
                                      </a>
                                    {{-- @endif --}}

                                    {{-- @if (in_array('excluir_usuarios', $userPermissionsDTO->getPermissions())) --}}
                                      {{-- <a href="javascript:void(0);"
                                          class="text-danger fs-14 lh-1 delete-btn"
                                          data-bs-toggle="modal"
                                          data-bs-target="#exampleModalScrollable2"
                                          data-id="{{ $plano->id }}"
                                          data-index-delete="18"
                                          data-entity-id="{{ $plano->id }}"
                                          data-name="{{ $plano->nome }}">
                                          <i class="icon-trash"></i>
                                      </a> --}}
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

</div>
@endsection
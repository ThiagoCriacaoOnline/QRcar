@extends('layout.dashboard')

@section('content')
<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Popups</h2>
            <p class="mb-0 text-title-gray">Gerencie aqui seus Popups!</p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Marketing</li>
              <li class="breadcrumb-item active">Popups</li>
            </ol>
          </div>
        </div>
      </div>
    </div>


    <!-- Zero Configuration  Starts-->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header pb-0 card-no-border d-flex justify-content-end align-items-center">
              {{-- @if (in_array('criar_popups', $userPermissionsDTO->getPermissions())) --}}
                <a href="{{ route('popups.create') }}" class="btn btn-primary" type="button">Cadastrar</a>
              {{-- @endif --}}
            </div>
          <div class="card-body">
            @if(!empty($popups) && count($popups) > 0)
            <div class="table-responsive">
              <table class="display" id="responsiveDataTable">
                <thead>
                  <tr>
                    <th>Titulo</th>
                    <th>Descrição</th>
                    <th>Ordem</th>
                    <th>Link</th>
                    <th>Data de Criação</th>
                    <th>Status</th>
                    <th>Ações</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach ($popups as $popup)
                        <tr>
                            <td>{{ $popup->title }}</td>
                            <td>{{ $popup->description }}</td>
                            <td>{{ $popup->order }}</td>
                            <td>{{ $popup->link ?? "---"}}</td>
                            <td>{{ date('H:i:s d/m/Y', strtotime($popup->created_at)) }}</td>
                            <td>
                                @if ($popup->status == true)
                                    <span class="badge text-bg-success">Ativo</span>
                                @else
                                    <span class="badge text-bg-danger mb-4">Inativo</span>
                                @endif
                            </td>
                            <td>
                                <div class="hstack gap-2 flex-wrap">
                                    {{-- @if (in_array("editar_popups", $userPermissionsDTO->getPermissions())) --}}
                                        <a href="{{ route('popups.editForm', ['id' => $popup->id]) }}" class="text-info fs-14 lh-1">
                                            <i class="icon-pencil-alt"></i>
                                        </a>
                                    {{-- @endif --}}
        
                                    {{-- @if (in_array("excluir_popups", $userPermissionsDTO->getPermissions())) --}}
                                        <a href="javascript:void(0);"
                                            class="text-danger fs-14 lh-1 delete-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#exampleModalScrollable2"
                                            data-id="{{ $popup->id }}"
                                            data-index-delete="5"
                                            data-entity-id="{{ $popup->id }}"
                                            data-name="{{ $popup->title }}">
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
            @else
              <div class="alert alert-warning" role="alert">
                Nenhum Popup cadastrado!
              </div>
            @endif
          </div>
        </div>
      </div>
      <!-- Zero Configuration  Ends-->

</div>
@endsection
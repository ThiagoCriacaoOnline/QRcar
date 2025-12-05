@extends('layout.dashboard')

@section('content')
<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Slides</h2>
            <p class="mb-0 text-title-gray">Gerencie aqui seus slides!</p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Marketing</li>
              <li class="breadcrumb-item active">Slides</li>
            </ol>
          </div>
        </div>
      </div>
    </div>


    <!-- Zero Configuration  Starts-->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header pb-0 card-no-border d-flex justify-content-end align-items-center">
              @if (in_array('criar_slides', $userPermissionsDTO->getPermissions()))
                <a href="{{ route('slides.create') }}" class="btn btn-primary" type="button">Cadastrar</a>
              @endif
            </div>
          <div class="card-body">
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
                    @foreach ($slides as $slide)
                        <tr>
                            <td>{{ $slide->title }}</td>
                            <td>{{ $slide->description }}</td>
                            <td>{{ $slide->order }}</td>
                            <td>{{ $slide->link ?? "---"}}</td>
                            <td>{{ date('H:i:s d/m/Y', strtotime($slide->created_at)) }}</td>
                            <td>
                                @if ($slide->status == true)
                                    <span class="badge text-bg-success">Ativo</span>
                                @else
                                    <span class="badge text-bg-danger mb-4">Inativo</span>
                                @endif
                            </td>
                            <td>
                                <div class="hstack gap-2 flex-wrap">
                                    @if (in_array("editar_slides", $userPermissionsDTO->getPermissions()))
                                        <a href="{{ route('slides.editForm', ['id' => $slide->id]) }}" class="text-info fs-14 lh-1">
                                            <i class="icon-pencil-alt"></i>
                                        </a>
                                    @endif
        
                                    @if (in_array("excluir_slides", $userPermissionsDTO->getPermissions()))
                                        <a href="javascript:void(0);"
                                            class="text-danger fs-14 lh-1 delete-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#exampleModalScrollable2"
                                            data-id="{{ $slide->id }}"
                                            data-index-delete="4"
                                            data-entity-id="{{ $slide->id }}"
                                            data-name="{{ $slide->title }}">
                                            <i class="icon-trash"></i>
                                        </a>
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
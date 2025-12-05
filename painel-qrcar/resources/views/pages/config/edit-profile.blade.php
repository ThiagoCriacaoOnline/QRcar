@extends('layout.dashboard')

@section('content')

<div class="page-body">

    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Slides</h2>
            <p class="mb-0 text-title-gray">
                Editar um perfil de usuário!
            </p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Configurações</li>
              <li class="breadcrumb-item">Perfis</li>
              <li class="breadcrumb-item active">Editar</li>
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

                <form action="{{ route('perfil-edit') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="id" value="{{ $role->id }}">

                    <div class="mb-3">
                        <label for="form-text" class="form-label fs-14 text-dark">Nome</label>
                        <input type="text" name="name" value="{{ old('name', $role->name ?? '')  }}" class="form-control" id="form-text" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="form-description" class="form-label fs-14 text-dark">Descrição</label>
                        <input type="text" name="description" value="{{ old('description', $role->description ?? "") }}" class="form-control" id="form-description" required>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input 
                            class="form-check-input" 
                            type="checkbox" 
                            role="switch" 
                            name="status" 
                            id="flexSwitchCheckChecked" 
                            @checked($role->status == true)
                        >
                            <label class="form-check-label" for="flexSwitchCheckChecked">Mater perfil ativo ?</label>
                        </div>
                    </div>

                    <div class="mb-3" data-box-information>
                            <label class="form-label fs-14 text-dark">Marcar permissões</label>
                            <div class="row">
                                @php
                                    // Agrupar as permissões por grupo (igual ao primeiro exemplo)
                                    $groupedPermissions = [];
                                    foreach ($permissions as $permissao) {
                                        $groupedPermissions[$permissao->group][] = $permissao;
                                    }
                                @endphp
                        
                                @foreach($groupedPermissions as $groupName => $permissionsInGroup)
                                    <div class="col-md-4 mb-4"> <!-- Cada grupo em uma coluna -->
                                        <div class="card h-100" style="border: 1px solid #ccc;">
                                            <div class="card-header bg-primary">
                                                <h6 class="fw-semibold mb-0">{{ $groupName }}</h6>
                                            </div>
                                            <div class="card-body">
                                                @foreach($permissionsInGroup as $permissao)
                                                    <div class="form-check mb-2">
                                                        <input 
                                                            class="form-check-input" 
                                                            type="checkbox" 
                                                            id="flexCheckChecked-{{$permissao->id}}" 
                                                            value="{{$permissao->id}}" 
                                                            name="permissions[]" 
                                                            data-add-information
                                                            {{ in_array($permissao->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="flexCheckChecked-{{$permissao->id}}">
                                                            {{$permissao->description}}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>


                    <button class="btn btn-primary mt-5" type="submit">Editar</button>
                </form>

            </div>
        </div>
    </div>

</div>

@endsection
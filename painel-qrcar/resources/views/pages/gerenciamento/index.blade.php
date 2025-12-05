@extends('layout.dashboard')

@section('content')
<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Ficha Técnica Carros</h2>
            <p class="mb-0 text-title-gray">Lista das ficha técnicas</p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Ficha técnica</li>
              <li class="breadcrumb-item active">Todos</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Zero Configuration  Starts-->
    <div class="col-sm-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table id="responsiveTable" class="table table-bordered text-nowrap w-100">
                <thead>
                  <tr>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Ano</th>
                    <th>Ações</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($fichasCarro as $ficha)
                    @php
                        // Encontra todos os anos (4 dígitos)
                        preg_match_all('/(\d{4})/', $ficha->titulo, $anos);
                        
                        $anoDisplay = '';
                        if (!empty($anos[1])) {
                            $anoDisplay = implode(' - ', $anos[1]);
                        }
                        
                        // Pega o modelo sem os números de ano
                        $modeloSemAno = preg_replace('/\s*\d{4}\s*/', ' ', $ficha->titulo);
                        $modeloSemAno = trim(preg_replace('/\s*-\s*$/', '', $modeloSemAno));
                    @endphp

                  <tr>
                    <td>{{ ucfirst($ficha->titulo) }}</td>
                    <td>{{ $modeloSemAno }}</td>
                    <td>{{ $anoDisplay }}</td>
                    
                    <!-- Ações -->
                    <td>
                      <div class="hstack gap-2 flex-wrap"> 
                        <a href="{{ route('gerenciarCarros.editForm', $ficha->id) }}" 
                          class="text-info fs-14 lh-1" title="Editar">
                          <i class="icon-pencil-alt"></i>
                        </a>

                        <a href="javascript:void(0);"
                          class="text-danger fs-14 lh-1 delete-btn"
                          data-bs-toggle="modal"
                          data-bs-target="#exampleModalScrollable2"
                          data-id="{{ $ficha->id }}"
                          data-name="{{ $ficha->titulo }}"
                          title="Excluir">
                          <i class="icon-trash"></i>
                        </a>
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
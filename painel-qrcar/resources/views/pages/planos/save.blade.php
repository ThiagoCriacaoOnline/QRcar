@extends('layout.dashboard')

@section('content')

<div class="page-body">

    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Planos</h2>
            <p class="mb-0 text-title-gray">
                {{ $acao == 'criar' ? 'Crie' : 'Edite' }} um Plano para contratação no app!
            </p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Planos</li>
              <li class="breadcrumb-item active">{{ $acao == 'criar' ? 'Criar' : 'Editar' }}</li>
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

                <form action="{{ $acao === 'criar' ? route('planos.store') : route('planos.update', ['id' => $plano->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if ($acao === "editar")
                        <input type="hidden" name="id" value={{ $plano->id }}>
                    @endif
                    
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label for="form-title" class="form-label fs-14 text-dark">Nome</label>
                            <input type="text" class="form-control" id="form-title" placeholder="Digite o nome do plano"
                                name="nome" value="{{ $acao === 'editar' ? old('nome', $plano->nome) : old('nome') }}" required>
                        </div>

                        <div class="mb-3 col-4">
                            <label for="form-tipo" class="form-label fs-14 text-dark">Tipo</label>
                                <select 
                                    class="form-select" 
                                    id="form-tipo" 
                                    name="tipo" 
                                >
                                <option value="">Selecione o Tipo</option>
                                <option value="pf" {{ old('pf', $plano->tipo ?? '') == 'pf' ? 'selected' : '' }}>Pessoa Física</option>
                                <option value="pj" {{ old('pj', $plano->tipo ?? '') == 'pj' ? 'selected' : '' }}>Pessoa Jurídica</option>
                            </select>
                        </div>
                        
                        <div class="mb-3 col-2">
                            <label for="form-preco" class="form-label fs-14 text-dark">Preço</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="form-preco" 
                                placeholder="0,00" 
                                name="preco" 
                                value="{{ $acao === 'editar' ? old('preco', number_format($plano->preco ?? 0, 2, ',', '.')) : old('preco') }}" 
                                required
                            >
                        </div>
                        
                        <div class="mb-3 col-3">
                            <label for="form-dias" class="form-label fs-14 text-dark">Dias de duração do plano</label>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="form-dias" 
                                placeholder="Ex: 30, 90, 365" 
                                name="dias" 
                                min="1" 
                                max="3650"
                                value="{{ $acao === 'editar' ? old('dias', $plano->duracao_dias ?? '') : old('dias') }}" 
                                required
                            >
                        </div>
                        
                        <div class="mb-3 col-3">
                            <label for="form-limite-veiculos" class="form-label fs-14 text-dark">Limite de veículos</label>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="form-limite-veiculos" 
                                placeholder="Ex: 2, 5, 10" 
                                name="limite_de_veiculos" 
                                min="1" 
                                max="100"
                                value="{{ $acao === 'editar' ? old('limite_de_veiculos', $plano->limite_de_veiculos ?? '') : old('limite_de_veiculos') }}" 
                                required
                            >
                        </div>
                        
                        <div class="mb-3 col-3">
                            <label for="form-preco-extra" class="form-label fs-14 text-dark">Preço por veículo extra</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="form-preco-extra" 
                                placeholder="Ex: 0,00" 
                                name="preco_extra" 
                                value="{{ $acao === 'editar' ? old('preco_extra', $plano->preco_por_veiculo_extra ?? '') : old('preco_extra') }}" 
                                required
                            >
                        </div>

                        <div class="mb-3 col-12">
                            <label for="form-tags" class="form-label fs-14 text-dark">Benefícios do Plano</label>
                            <div class="tags-input-container">
                                <div class="tags-display" id="tagsDisplay">
                                    <!-- Tags serão inseridas aqui -->
                                </div>
                                <input 
                                    type="text" 
                                    class="form-control tags-input" 
                                    id="form-tags" 
                                    placeholder="Digite um benefício e pressione vírgula, Enter ou Tab"
                                    data-tags-input
                                >
                                <input type="hidden" name="beneficios" id="hiddenTagsInput" value="{{ $acao === 'editar' ? old('beneficios', implode(', ', json_decode($plano->recursos, true) ?? []) ?? '') : old('beneficios') }}">
                            </div>
                            <div class="form-text">Digite cada benefício e separe com vírgula, Enter ou Tab</div>
                        </div>

                        <div class="mb-3 col-12">
                            <label for="form-description" class="form-label fs-14 text-dark">Descrição</label>
                            <input type="text" class="form-control" id="form-description"
                                placeholder="Digite para que ou quem serve o plano" name="descricao" value="{{ $acao === 'editar' ? old('descricao', $plano->descricao) : old('descricao')}}">
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="icon-state switch-outline">
                            <label class="switch mb-0">
                                <input type="checkbox" name="status" value="1" 
                                    @if($acao == 'editar')
                                        {{ old('status', $plano->status) ? 'checked' : '' }}
                                    @else
                                        {{ old('status', true) ? 'checked' : '' }}
                                    @endif
                                >
                                <span class="switch-state bg-primary"></span>
                            </label>
                        </div>
                        <label class="col-form-label ms-3">Manter plano Ativo</label>
                    </div>
                    
                    <button class="btn btn-primary mt-5" type="submit">{{ $acao == 'criar' ? 'Cadastrar' : 'Editar' }}</button>
                </form>

            </div>
        </div>
    </div>

</div>

@endsection
@extends('layout.dashboard')

@section('content')

<div class="page-body">

    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Slides</h2>
            <p class="mb-0 text-title-gray">
                {{ $acao == 'criar' ? 'Crie' : 'Edite' }} um slide para exibição no app!
            </p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Marketing</li>
              <li class="breadcrumb-item">Slides</li>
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

                <form action="{{ $acao === 'criar' ? route('slides.store') : route('slides.update', ['id' => $slide->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if ($acao === "editar")
                        <input type="hidden" name="id" value={{ $slide->id }}>
                    @endif
                    
                    <div class="mb-3">
                        <label for="form-title" class="form-label fs-14 text-dark">Título</label>
                        <input type="text" class="form-control" id="form-title" placeholder="Digite o título"
                            name="title" value="{{ $acao === 'editar' ? old('title', $slide->title) : old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="form-description" class="form-label fs-14 text-dark">Descrição</label>
                        <input type="description" class="form-control" id="form-description"
                            placeholder="Digite a descrição" name="description" value="{{ $acao === 'editar' ? old('description', $slide->description) : old('description')}}">
                    </div>

                    <div class="mb-3 col-2">
                        <label class="form-label fs-14 text-dark">Ordem</label>
                        <select name="order" class="form-select" required>
                            @php
                                // Define o total de opções baseado no contexto
                                $totalOptions = $acao === 'criar' ? ($total + 1) : $total;
                                // Define o valor selecionado
                                $selectedOrder = $acao === 'editar' ? $slide->order : ($total + 1);
                            @endphp
                            
                            @for($i = 1; $i <= $totalOptions; $i++)
                                <option value="{{ $i }}" 
                                    {{ old('order', $selectedOrder) == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="form-order" class="form-label fs-14 text-dark">Arquivo</label>
                        @if($acao === 'editar')
                            <input type="hidden" name="image" id="image" value="{{ $image }}">
                           
                        @endif
                   
                        <input  type="file" 
                                class="filepond"
                                name="file" 
                                data-allow-reorder="true",
                                accept="image/png, image/jpeg, image/jpg"
                                data-max-file-size="3MB"
                                data-max-files="3" 
                                id="slide-file">
                    </div>

                    <div class="mb-3">
                        <label for="form-redirection-type" class="form-label fs-14 text-dark">Tipo de Redirecionamento</label>
                        <select class="form-select" id="form-redirection-type" name="redirection_type" >
                            <option value="">Selecione...</option>
                            <option value="external" 
                                {{ ($acao === 'editar' ? old('redirection_type', $slide->redirect_type) : old('redirection_type')) == 'external' ? 'selected' : '' }}>
                                Externo
                            </option>
                            <option value="internal" 
                                {{ ($acao === 'editar' ? old('redirection_type', $slide->redirect_type) : old('redirection_type')) == 'internal' ? 'selected' : '' }}>
                                Interno
                            </option>
                        </select>
                    </div>

                    <div class="mb-3" id="url-field" style="display: {{ ($acao === 'editar' && $slide->redirect_type === 'external') ? 'block' : 'none' }};">
                        <label for="form-url" class="form-label fs-14 text-dark">URL</label>
                        <input type="url" class="form-control" id="form-url" placeholder="Digite a URL"
                            name="url" value="{{ $acao === 'editar' ? old('url', $slide->url) : old('url') }}"
                            {{ ($acao === 'editar' && $slide->redirect_type === 'external') ? '' : '' }}>
                    </div>

                    <div class="mb-3">
                        <label for="form-internal-service" class="form-label fs-14 text-dark" style="display: {{ ($acao === 'editar' && $slide->redirect_type === 'internal') ? 'block' : 'none' }}">
                            Serviço Interno
                        </label>
                        
                        <select class="form-select" id="form-internal-service" name="internal_service" style="display: {{ ($acao === 'editar' && $slide->redirect_type === 'internal') ? 'block' : 'none' }}">
                            <option value="">Selecione o serviço</option>
                            <option value="carteirinha" {{ old('internal_service', $slide->internal_service ?? '') == 'carteirinha' ? 'selected' : '' }}>Carteira Digital</option>
                            <option value="boletos" {{ old('internal_service', $slide->internal_service ?? '') == 'boletos' ? 'selected' : '' }}>Segunda via de boletos</option>
                            <option value="agendamento" {{ old('internal_service', $slide->internal_service ?? '') == 'agendamento' ? 'selected' : '' }}>Agendamento</option>
                            <option value="coparticipacao" {{ old('internal_service', $slide->internal_service ?? '') == 'coparticipacao' ? 'selected' : '' }}>Demonstrativo de coparticipação</option>
                            <option value="irrf" {{ old('internal_service', $slide->internal_service ?? '') == 'irrf' ? 'selected' : '' }}>Demonstrativo de Imposto de Renda</option>
                            <option value="monitor" {{ old('internal_service', $slide->internal_service ?? '') == 'monitor' ? 'selected' : '' }}>Monitor de Saúde</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="form-target" class="form-label fs-14 text-dark" style="display: {{ ($acao === 'editar' && $slide->redirect_type === 'external') ? 'block' : 'none' }}">Comportamento do Redirecionamento</label>
                        <select class="form-select" id="form-target" name="target" style="display: none">
                            <option value="">Selecione...</option>
                            <option value="new_screen" {{ ($acao === 'editar' ? old('target', $slide->target) : old('target')) == 'new_screen' ? 'selected' : '' }}>Nova Tela</option>
                            <option value="current_screen" {{ ($acao === 'editar' ? old('target', $slide->target) : old('target')) == 'current_screen' ? 'selected' : '' }}>Tela Atual</option>
                        </select>
                    </div>

                    @if ($acao == 'editar')
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input 
                                class="form-check-input" 
                                type="checkbox" 
                                role="switch" 
                                name="status" 
                                id="flexSwitchCheckChecked" 
                                @checked($slide->status == true)
                            >
                                <label class="form-check-label" for="flexSwitchCheckChecked">Slide ativo ?</label>
                            </div>
                        </div>
                    @endif


                    <button class="btn btn-primary mt-5" type="submit">{{ $acao == 'criar' ? 'Cadastrar' : 'Editar' }}</button>
                </form>

            </div>
        </div>
    </div>

</div>

@endsection
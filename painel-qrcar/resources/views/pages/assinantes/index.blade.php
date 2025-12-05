@extends('layout.dashboard')

@section('content')
<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-sm-6 col-12"> 
            <h2>Assinantes</h2>
            <p class="mb-0 text-title-gray">Lista dos Assinantes</p>
          </div>
          <div class="col-sm-6 col-12">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
              <li class="breadcrumb-item">Assinantes</li>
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
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Plano</th>
                    <th>Loja</th>
                    <th>Status Assinatura</th>
                    <th>Expira em</th>
                    <th>Status</th>
                    <th>Ações</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($assinantes as $assinante)
                  <tr>
                    <td>{{ ucfirst($assinante->nome) }}</td>
                    <td>{{ $assinante->email }}</td>
                    <td>{{ $assinante->plano->nome ?? '-' }}</td>
                    
                    <!-- Store -->
                    <td>
                      @if ($assinante->store == 'google')
                        <span class="badge text-bg-primary">
                          <i class="fa-brands fa-google-play"></i> Google
                        </span>
                      @elseif($assinante->store == 'apple')
                        <span class="badge text-bg-dark">
                          <i class="fa-brands fa-apple"></i> Apple
                        </span>
                      @else
                        <span class="badge text-bg-secondary">-</span>
                      @endif
                    </td>
                    
                    <!-- Status Assinatura -->
                    <td>
                      @php
                        $status = $assinante->subscription_status;
                        $colors = [
                          'active' => 'success',
                          'expired' => 'danger',
                          'canceled' => 'secondary',
                          'refunded' => 'warning',
                        ];
                      @endphp

                      <span class="badge text-bg-{{ $colors[$status] ?? 'secondary' }}">
                        {{ ucfirst($status ?? '-') }}
                      </span>

                      @if ($assinante->is_trial)
                        <span class="badge text-bg-info">Teste</span>
                      @endif
                    </td>
                    
                    <!-- Data de Expiração -->
                    <td>
                      @if($assinante->subscription_expires_at)
                        @php
                          $expiresAt = \Carbon\Carbon::parse($assinante->subscription_expires_at);
                          $diff = now()->diffInDays($expiresAt, false);
                        @endphp

                        <span class="
                          @if($diff < 0)
                            text-danger
                          @elseif($diff <= 5)
                            text-danger
                          @elseif($diff <= 15)
                            text-warning
                          @else
                            text-success
                          @endif
                        ">
                          {{ $expiresAt->format('d/m/Y') }}
                        </span>
                        
                        @if($diff < 0)
                          <br><small class="text-danger">(Expirado)</small>
                        @elseif($diff <= 5)
                          <br><small class="text-danger">(Expira em {{ $diff }} dias)</small>
                        @endif
                      @else
                        -
                      @endif
                    </td>
                    
                    <!-- Status Geral -->
                    <td>
                      @if($assinante->status == 'ativo' || $assinante->status == 'active')
                        <span class="badge text-bg-success">Ativo</span>
                      @else
                        <span class="badge text-bg-danger">Inativo</span>
                      @endif
                    </td>
                    
                    <!-- Ações -->
                    <td>
                      <div class="hstack gap-2 flex-wrap"> 
                        <a href="{{ route('assinantes.editForm', $assinante->id) }}" 
                          class="text-info fs-14 lh-1" title="Editar">
                          <i class="icon-pencil-alt"></i>
                        </a>

                        <a href="javascript:void(0);"
                          class="text-danger fs-14 lh-1 delete-btn"
                          data-bs-toggle="modal"
                          data-bs-target="#exampleModalScrollable2"
                          data-id="{{ $assinante->id }}"
                          data-name="{{ $assinante->nome }}"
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
@extends('layout.dashboard')

@section('content')

<div class="page-body">
  <div class="container-fluid">
    <div class="page-title">
      <div class="row">
        <div class="col-sm-6 col-12"> 
          <h2>AMEP SAÚDE</h2>
          <p class="mb-0 text-title-gray">Bem vindo de volta!</p>
        </div>
        <div class="col-sm-6 col-12">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="iconly-Home icli svg-color"></i></a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid default-dashboard">
    <div class="row">

      <div class="col-xl-4 proorder-xxl-1 col-sm-6 box-col-6">
        <div class="card welcome-banner">
          <div class="card-header p-0 card-no-border">
            <div class="welcome-card"><img class="w-100 img-fluid" src="../assets/images/dashboard-1/welcome-bg.png" alt=""/><img class="position-absolute img-1 img-fluid" src="../assets/images/dashboard-1/img-1.png" alt=""/><img class="position-absolute img-2 img-fluid" src="../assets/images/dashboard-1/img-2.png" alt=""/><img class="position-absolute img-3 img-fluid" src="../assets/images/dashboard-1/img-3.png" alt=""/><img class="position-absolute img-4 img-fluid" src="../assets/images/dashboard-1/img-4.png" alt=""/><img class="position-absolute img-5 img-fluid" src="../assets/images/dashboard-1/img-5.png" alt=""/></div>
          </div>
          <div class="card-body">
            <div class="d-flex align-center">
              <h1>Olá, {{ Str::words($user->name, 2) }}  <img src="../assets/images/dashboard-1/hand.png" alt=""/></h1>
            </div>
            <p> Bem-vindo de volta! Bom dia de trabalho.</p>
            <div class="d-flex align-center justify-content-between">
              <span> 
                <svg class="stroke-icon">
                  <use href="{{ asset('/assets/svg/icon-sprite.svg#watch') }}"></use>
                </svg>{{ now()->format('H:i') }}</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

</div> 
@endsection

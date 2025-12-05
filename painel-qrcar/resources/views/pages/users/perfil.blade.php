@extends('layout.dashboard')

@section('content')


    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Configurações do perfil</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Plataforma</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Configurações</li>
                    <li class="breadcrumb-item active" aria-current="page">Perfil</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card skeleton">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="card-title">
                        Perfil
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('perfil-update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Foto de perfil -->
                            <div class="col-12 mb-5 text-center">
                                <label for="avatar-profile" class="form-label fs-14 text-dark">Foto de perfil</label>
                                <input type="hidden" name="profile_picture" id="profile_picture" value="{{ $profilePicture }}">
                                <input type="file"
                                    class="single-fileupload"
                                    id="avatar-slide"
                                    name="avatar-profile"
                                    data-allow-reorder="true"
                                    data-max-file-size="3MB"
                                    data-max-files="3"
                                    accept="image/png, image/jpeg, image/jpg">              
                            </div>
                            
                            <!-- Nome completo -->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="form-text" class="form-label fs-14 text-dark">Nome completo</label>
                                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" id="form-text" placeholder="Nome completo">
                            </div>

                            <!-- Email -->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="form-email" class="form-label fs-14 text-dark">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" id="form-email" placeholder="Email">
                            </div>
                        
                            <!-- CPF -->
                            <div class="col-12 col-md-4 mb-3">
                                <label for="form-cpf" class="form-label fs-14 text-dark">CPF</label>
                                <input type="text" name="cpf" value="{{ old('cpf', $user->cpf ?? '') }}" class="form-control delimiters" id="form-cpf" placeholder="CPF">
                            </div>
    
                            <!-- Data de nascimento -->
                            <div class="col-12 col-md-4 mb-3">
                                <label for="form-date-of-birth" class="form-label fs-14 text-dark">Data de Nascimento</label>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth ?? '') }}" class="form-control" id="form-date-of-birth">
                            </div>
    
                            <!-- Telefone -->
                            <div class="col-12 col-md-4 mb-3">
                                <label for="form-phone" class="form-label fs-14 text-dark">Telefone</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="form-control" id="form-phone" placeholder="Telefone">
                            </div>

                            <!-- CEP -->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="form-zip-code" class="form-label fs-14 text-dark">CEP</label>
                                <input type="text" name="zip_code" value="{{ old('zip_code', $user->zip_code ?? '') }}" class="form-control" id="form-zip-code" placeholder="CEP">
                            </div>

                            <!-- Estado -->
                            <div class="col-12 col-md-2 mb-3">
                                <label for="form-state" class="form-label fs-14 text-dark">Estado</label>
                                <input type="text" name="state" value="{{ old('state', $user->state ?? '') }}" class="form-control" id="form-state" placeholder="Estado">
                            </div>
                        
                            <!-- Endereço -->
                            <div class="col-12 col-md-8 mb-3">
                                <label for="form-address" class="form-label fs-14 text-dark">Endereço</label>
                                <input type="text" name="address" value="{{ old('address', $user->address ?? '') }}" class="form-control" id="form-address" placeholder="Endereço">
                            </div>
    
                            <!-- Cidade -->
                            <div class="col-12 col-md-4 mb-3">
                                <label for="form-city" class="form-label fs-14 text-dark">Cidade</label>
                                <input type="text" name="city" value="{{ old('city', $user->city ?? '') }}" class="form-control" id="form-city" placeholder="Cidade">
                            </div>
                            
                            <!-- Biografia -->
                            <div class="col-12 mb-3">
                                <label for="form-bio" class="form-label fs-14 text-dark">Biografia</label>
                                <textarea name="bio" id="form-bio" class="form-control" rows="3" placeholder="Escreva algo sobre você">{{ old('bio', $user->bio ?? '') }}</textarea>
                            </div>
                            
                            <!-- Gênero -->
                            <div class="col-12 col-md-4 mb-3">
                                <label for="form-gender" class="form-label fs-14 text-dark">Gênero</label>
                                <select name="gender" id="form-gender" class="form-control">
                                    <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Masculino</option>
                                    <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Feminino</option>
                                    <option value="other" {{ $user->gender == 'other' ? 'selected' : '' }}>Outro</option>
                                </select>
                            </div>

                            <!-- Notificações -->
                            <div class="col-12 mb-3">
                                <div class="form-check form-switch">
                                    <input 
                                    class="form-check-input" 
                                    type="checkbox" 
                                    role="switch" 
                                    name="notifications_enabled" 
                                    id="flexSwitchCheckChecked" 
                                    @checked($user->status == true)
                                    >
                                    <label class="form-check-label" for="flexSwitchCheckChecked">Ativar notificações ?</label>
                                </div>
                            </div>
                        </div>

                        <!-- Botão de submit -->
                        <div class="d-flex justify-content-end mt-5">
                            <button class="btn btn-primary" type="submit">Salvar alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('modais.exclusao')

@endsection

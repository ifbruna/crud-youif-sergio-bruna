@use('App\Models\User')
@use('App\Services\Operations')

@php
    $user = User::find(session()->get('user.id'));
@endphp

@extends('layouts.main-layout')

@section('content')
    
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card-group mx-5">

    <div class="card">

        <h4 class="card-header">Informações</h4>

        <div class="card-body">

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <img src="{{ asset(User::getProfileImage(session()->get("user.image"))) }}" alt="" class="rounded-circle img-thumbnail w-100 h-100">
                        </div>
                        <div class="col py-5">

                            <button type="button" class="btn btn-secondary w-100" data-bs-toggle="modal" data-bs-target="#imagePicker">
                                <i class="fa-regular fa-pen-to-square"></i>
                                Alterar Imagem de Perfil
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route("profile_submit") }}" method="post">
                @csrf
                <div class="input-group mb-2 mt-2">
                    <label class="input-group-text" for="text_name">Nome de Usuário</label>
                    <input type="text" id="text_name" name="text_name" class="form-control"
                    value="{{ old("text_name", $user->name ?? '') }}">
                </div>

                @error("text_name")
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <div class="input-group mb-2">
                    <label class="input-group-text" for="text_email">E-mail</label>
                    <input type="text" id="text_email" name="text_email" class="form-control"
                    value="{{ old("text_email", $user->email ?? '') }}">
                </div>

                @error("text_email")
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                {{-- <label class="form_label text-center" for="text_password">
                    Alterar Senha
                </label> --}}

                <div class="input-group mb-2">
                    <label class="input-group-text" for="text_password">Senha</label>
                    <input type="password" id="text_password" name="text_password" class="form-control">
                </div>

                @error("text_password")
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                {{-- <div class="input-group mb-2">
                    <label class="input-group-text" for="text_password_confirmation">Confirmar Senha</label>
                    <input type="password" id="text_password_confirmation" name="text_password_confirmation" class="form-control">
                </div> --}}

                @error("text_password_confirm")
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <div class="mb-3">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="fa-solid fa-floppy-disk"></i>
                        &nbsp;&nbsp;Salvar Alterações
                    </button>
                </div>
            </form>
        </div>

    </div>

    <div class="card">
        <h4 class="card-header">Gerenciar</h4>
        <div class="card-body">
            <a class="" href="{{route('history')}}">
                <label class="form-label">Visualizar histórico</label>
                <button type="button" class="btn btn-secondary w-100">
                    Histórico&nbsp;
                    <i class="fa-solid fa-clock-rotate-left ms-2"></i>
                </button>
            </a>
        </div>
        <div class="card-footer d-flex justify-content-evenly">
            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#confirmDeleteAccount">
                <i class="fa-solid fa-trash me-1"></i>
                Deletar Conta
            </button>
            <a href="{{ route("logout") }}">
                <button type="button" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-right-from-bracket ms-2"></i>
                    Fazer Logout
                </button>
            </a>
        </div>
    </div>

</div>

{{-- Modals --}}

<div class="modal fade" id="imagePicker">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        
        <div class="modal-content">
        <form action="{{ route("profile_submit_image") }}" method="post" enctype="multipart/form-data">
            <div class="modal-header">
                <h1 class="modal-title fs-4">Alterar Imagem de Perfil</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <label for="profileImage">Selecione uma Imagem</label>
                <input type="file" class="form-control" name="profile_image" id="profileImage" accept="image/*">

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
            
        </form>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmDeleteAccount">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-4">
                    Deletar Conta
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja deletar sua conta? </p>
                <p>(<strong>Essa ação não pode ser desfeita</strong>)</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancelar</button>
                <a href="{{ route("delete_account") }}">
                    <button type="button" class="btn btn-danger">Deletar</button>
                </a>
            </div>
        </div>

    </div>

</div>

@endsection
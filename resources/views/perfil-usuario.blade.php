@use('App\Models\User')

@extends('layouts.main-layout')

@section('content')

<div class="card-group mx-5">

    <div class="card">

        <h4 class="card-header">Informações</h4>

        <div class="card-body">

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <img src="{{ asset(User::getProfileImage(session()->get("user.image"))) }}" alt="" class="rounded-circle img-thumbnail" style="height: 20vh;">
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

                <div class="input-group mb-3 mt-2">
                    <label class="input-group-text" for="text_username">Nome de Usuário</label>
                    <input type="text" id="text_username" name="text_username" class="form-control">
                </div>

                <div class="input-group mb-3">
                    <label class="input-group-text" for="text_email">E-mail</label>
                    <input type="text" id="text_email" name="text_email" class="form-control">
                </div>

                <div class="input-group mb-3">
                    <label class="input-group-text" for="text_password">Senha</label>
                    <input type="password" id="text_password" name="text_password" class="form-control">
                </div>

                <div class="input-group mb-3">
                    <label class="input-group-text" for="text_password_confirm">Confirmar Senha</label>
                    <input type="password" id="text_password_confirm" name="text_password_confirm" class="form-control">
                </div>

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
        </div>
    </div>

</div>

<div class="modal fade" id="imagePicker">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        
        <div class="modal-content">
        <form action="{{ route("profile_submit") }}" method="post" enctype="multipart/form-data">
            <div class="modal-header">
                <h1 class="modal-title fs-4">Alterar Imagem de Perfil</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <label for="fileImage">Selecione uma Imagem</label>
                <input type="file" class="form-control" id="fileImage" accept="image/*">

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
            
        </form>
        </div>
    </div>
</div>

@endsection
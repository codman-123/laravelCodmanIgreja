@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }
@endphp

@extends($extends)

@section('title', 'Dashboard - Avaliações')

@section('content')
<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">
<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Sede</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Sede</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{$sede->nome}}</li>
            </ol>
        </nav>
    </div>
</div>
@if (session('sede.update'))
    
<div class="row">
    <div class="card-header col-md-12">
        <i class="fa fas-success"></i> 
        <span class="text-success fw-bold"> Sede Actualizada com Sucesso !</span>
    </div>
</div>
@endif

<div class="card">
    <div class="card-body">
        

      <form id="formSede" method="post" action="{{ route('admin.menu.sede.update',[auth()->user()->id])}}">
          @csrf
          @method('PUT')
        <div class="modal-body">
          <!-- Conteúdo do formulário -->
          <div class="row">
            <div class="mb-3 col-md-6">
              @error('nome')
                  <p class="erro">{{ $message}}</p>
              @enderror
            <label for="nomeCurso" class="form-label">Nome</label>
            <input type="text" id="nome" class="form-control" id="nomeCurso" name="nome" value="{{ $sede->nome}}" required>
          </div>
          <div class="mb-3 col-md-6">
              @error('telefone')
              <p class="erro">{{ $message}}</p>
          @enderror
            <label for="descricaoCurso" class="form-label">Telefone</label>
            <input type="tel" value="{{ $sede->telefone}}" id="telefone" maxlength="9" class="form-control" id="descricaoCurso" name="telefone"/>
          </div>
          </div>
          <div class="row">
            <div class="mb-3 col-md-6">
              @error('email')
              <p class="erro">{{ $message}}</p>
             @enderror
            <label for="fotoCurso" class="form-label">email</label>
            <input type="email" id="email" value="{{ $sede->email}}" class="form-control" id="fotoCurso" name="email" accept="image/*">
          </div>
            <div class="mb-3 col-md-6">
              @error('data_fundacao')
              <p class="erro">{{ $message}}</p>
          @enderror
            <label for="fotoCurso" class="form-label">Data_Fundação</label>
            <input type="date" id="data" value="{{ $sede->data_fundacao}}" max="{{ date("Y-m-d")}}"  class="form-control" id="fotoCurso" name="data_fundacao" accept="image/*">
        
          
          
          </div>
          
          <div class="row">
            
          <div class="mb-3 col-md-6">
              @error('capacidade_de_alunos')
              <p class="erro">{{ $message}}</p>
          @enderror
            <label for="fotoCurso" class="form-label">Capacidade_Alunos</label>
            <input type="number" value="{{ $sede->capacidade_de_alunos}}" id="capacidade" class="form-control" id="fotoCurso" name="capacidade_de_alunos" accept="image/*">
          </div>
            <div class="mb-3 col-md-6">
              @error('provincia_id')
              <p class="erro">{{ $message}}</p>
              @enderror
              <label for="statusCurso" class="form-label">Provincia</label>
              <select class="form-select"  id="statusCurso" name="provincia_id" required>

                  <option disabled >Província</option>
                @foreach ($provincias as $provincia )
                   <option class="provinciaOptions" {{ $sede->provincia_id == $provincia->id ? "selected" : ""}} value="{{ $provincia->id}}" >{{ $provincia->nome}}</option>
                @endforeach
              </select>
            </div>
          
          </div>

          <div class="row">

            <div class="col-md-6 mb-3">
              @error('tipo_de_sede')
              <p class="erro">{{ $message}}</p>
              @enderror
              <label for="horarioCurso" class="form-label">Tipo</label>
              <input type="text" value="{{ $sede->tipo_de_sede}}" class="form-control" id="tipo" name="tipo_de_sede" required>
            </div>

            <div class="col-md-6 mb-3">
              @error('status')
                  <p class="erro">{{ $message}}</p>
               @enderror
              <label for="statusCurso" class="form-label">Status</label>
              <select class="form-select" id="statusCurso" name="status" required>
                <option value="" id=""  disabled>Status</option>
                  <option value="{{ "ativo" }}" {{ $sede->status == "ativo" ? "selected" : ""}} class="statusOptions">Activa</option>
                  <option value="{{ "inativo" }}"  {{ $sede->status == "inativo" ? "selected" : ""}} class="statusOptions">Inactiva</option>
               
              </select>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Salvar</button>
        </div>
      </form>

    </div>
</div>

@endsection

<script src="{{ asset("js/cruds_sac.js")}}"></script>
<script src="{{ asset('js/sweetalert2.js')}}"></script>
<script src="{{ asset('js/dataTables/datatables.js')}}"></script>
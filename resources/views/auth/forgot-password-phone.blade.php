@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Recuperar senha por telefone</h2>
    <form method="POST" action="{{ route('password.email.phone') }}">
        @csrf
        <div class="form-group">
            <label for="telefone">Telefone cadastrado:</label>
            <input type="text" name="telefone" id="telefone" class="form-control" required autofocus value="{{ old('telefone') }}">
            @error('telefone')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary mt-2">Enviar código</button>
    </form>
</div>
@endsection 
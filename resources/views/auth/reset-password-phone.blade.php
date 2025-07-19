@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Redefinir senha por telefone</h2>
    <form method="POST" action="{{ route('password.update.phone') }}">
        @csrf
        <input type="hidden" name="telefone" value="{{ $telefone }}">
        <div class="form-group">
            <label for="code">Código recebido por SMS:</label>
            <input type="text" name="code" id="code" class="form-control" required autofocus>
            @error('code')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group mt-2">
            <label for="password">Nova senha:</label>
            <input type="password" name="password" id="password" class="form-control" required>
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group mt-2">
            <label for="password_confirmation">Confirme a nova senha:</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success mt-3">Redefinir senha</button>
    </form>
</div>
@endsection 
<div class="d-flex align-items-center">
    <form action="{{ route('admin.solicitacao.index') }}" method="GET" class="d-flex me-3">
        <div class="input-group me-3">
            <select name="status" class="form-control">
                <option value="">Todos os Status</option>
                <option value="aceite" {{ request('status') == 'aceite' ? 'selected' : '' }}>Aprovadas</option>
                <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendentes</option>
                <option value="rejeitada" {{ request('status') == 'rejeitada' ? 'selected' : '' }}>Rejeitadas</option>
            </select>
            <button type="submit" class="btn btn-outline-secondary">Filtrar</button>
        </div>
        <div class="input-group me-3">
            <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}" placeholder="Data Início">
            <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}" placeholder="Data Fim">
            <button type="submit" class="btn btn-outline-secondary">Filtrar por Data</button>
        </div>
    </form>
</div>

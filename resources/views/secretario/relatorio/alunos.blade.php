<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Relatório de Usuários</title>
    <style>
        /* Mesmo estilo do relatório anterior */
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        .header h1 {
            color: #000;
            margin: 5px 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 11px;
        }
        .logo {
            text-align: center;
            margin-bottom: 10px;
        }
        .logo img {
            max-height: 80px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table th {
            background-color: #f2f2f2;
            color: #000;
            text-align: left;
            padding: 6px;
            border: 1px solid #ddd;
            font-weight: bold;
        }
        .table td {
            padding: 6px;
            border: 1px solid #ddd;
        }
        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 10px;
            color: #666;
            padding-top: 5px;
            border-top: 1px solid #ddd;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="logo">
        <img src="{{ public_path('img/igreja.jpg') }}" alt="Logo Instituição" width="100">
    </div>

    <div class="header">
<<<<<<< HEAD
        <h1>RELATÓRIO DE ALUNOS</h1>
        @if($nivelAcesso)
=======
        <h1>RELATÓRIO DE USUÁRIOS</h1>
        @if(request()->has('nivel_acesso_id'))
>>>>>>> morgado_prod_v1
            <h2>{{ strtoupper($nivelAcesso->nome) }}S</h2>
        @endif
    </div>

    <div class="header-info">
        <div><strong>Emitido em:</strong> {{ now()->format('d/m/Y H:i') }}</div>
<<<<<<< HEAD
        <div><strong>Total:</strong> {{ $alunos->count() }}</div>
=======
        <div><strong>Total:</strong> {{ $users->count() }}</div>
>>>>>>> morgado_prod_v1
        @if(request()->has('status'))
            <div><strong>Filtro:</strong> {{ ucfirst(request('status')) }}</div>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="20%">NOME COMPLETO</th>
                <th width="10%">BI</th>
                <th width="10%">TELEFONE</th>
                <th width="15%">E-MAIL</th>
                <th width="10%">TIPO</th>
                <th width="10%">SEDE</th>
                <th width="10%">STATUS</th>
                <th width="15%">DATA CADASTRO</th>
            </tr>
        </thead>
        <tbody>
<<<<<<< HEAD
            @foreach($alunos as $index => $aluno)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $aluno->name }} {{ $aluno->sobrenome }}</td>
                <td>{{ $aluno->bi }}</td>
                <td>{{ $aluno->telefone }}</td>
                <td>{{ $aluno->email }}</td>
                <td>{{ $aluno->nivelAcesso->nome ?? 'N/A' }}</td>
                <td>{{ $aluno->sede->nome ?? 'N/A' }}</td>
                <td class="text-center">{{ ucfirst($aluno->status) }}</td>
                <td class="text-center">{{ $aluno->created_at->format('d/m/Y') }}</td>
=======
            @foreach($users as $index => $user)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $user->name }} {{ $user->sobrenome }}</td>
                <td>{{ $user->bi }}</td>
                <td>{{ $user->telefone }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->nivel_acesso->nome }}</td>
                <td>{{ $user->sede->nome ?? 'N/A' }}</td>
                <td class="text-center">{{ ucfirst($user->status) }}</td>
                <td class="text-center">{{ $user->created_at->format('d/m/Y') }}</td>
>>>>>>> morgado_prod_v1
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        {{ config('app.name') }} - Página {PAGENO} de {nbpg}
    </div>
</body>
</html>
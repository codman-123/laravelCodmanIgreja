<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Relatório de Cursos</title>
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
        <h1>RELATÓRIO DE CURSOS</h1>
    </div>

    <div class="header-info">
        <div><strong>Emitido em:</strong> {{ now()->format('d/m/Y H:i') }}</div>
        <div><strong>Total:</strong> {{ $cursos->count() }}</div>
        @if(request()->has('sede_id'))
            <div><strong>Sede:</strong> {{ $sede->nome ?? 'N/A' }}</div>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="25%">NOME</th>
                <th width="15%">HORÁRIO</th>
                <th width="10%">DURAÇÃO</th>
                <th width="15%">SEDE</th>
                <th width="15%">MÓDULOS</th>
                <th width="10%">STATUS</th>
                <th width="15%">DATA CADASTRO</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cursos as $index => $curso)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $curso->nome }}</td>
                <td class="text-center">{{ $curso->horario_inicio }} - {{ $curso->horario_fim }}</td>
                <td class="text-center">{{ $curso->duracao }}</td>
                <td>{{ $curso->sede->nome ?? 'N/A' }}</td>
                <td class="text-center">{{ $curso->modulos->count() }}</td>
                <td class="text-center">{{ ucfirst($curso->status) }}</td>
                <td class="text-center">{{ $curso->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        {{ config('app.name') }} - Página {PAGENO} de {nbpg}
    </div>
</body>
</html>
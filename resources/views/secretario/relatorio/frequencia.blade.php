<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Relatório de Frequência</title>
    <style>
        /* Mesmo estilo do relatório de alunos */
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
        <h1>LISTA DE PRESENÇA</h1>
    </div>

    <div class="header-info">
        <div>
            <strong>Professor(a):</strong> {{ $turma->user->name ?? 'N/A' }}<br>
            <strong>Telefone:</strong> {{ $turma->user->telefone ?? 'N/A' }}
        </div>
        <div>
            <strong>Turma:</strong> {{ $turma->nome ?? 'N/A' }}<br>
            <strong>Data:</strong> {{ request('data_inicio') ? \Carbon\Carbon::parse(request('data_inicio'))->format('d/m/Y') : now()->format('d/m/Y') }}
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="35%">ALUNO</th>
                <th width="15%">STATUS</th>
                <th width="15%">DATA</th>
                <th width="15%">ENTRADA</th>
                <th width="15%">SAÍDA</th>
            </tr>
        </thead>
        <tbody>
            @foreach($frequencias as $index => $frequencia)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $frequencia->user->name ?? 'N/A' }}</td>
                <td class="text-center">{{ $frequencia->status ?? 'N/A' }}</td>
                <td class="text-center">{{ $frequencia->data ? \Carbon\Carbon::parse($frequencia->data)->format('d/m/Y') : 'N/A' }}</td>
                <td class="text-center">{{ $frequencia->hora_entrada ?? '-' }}</td>
                <td class="text-center">{{ $frequencia->hora_saida ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Relatório gerado em {{ now()->format('d/m/Y H:i:s') }} - Página {PAGENO} de {nbpg}
    </div>
</body>
</html>

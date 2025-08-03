<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Presença - {{ $atividade->nome }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .container {
            max-width: 100%;
            background: white;
            padding: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #000;
        }
        .header-title {
            font-size: 24px;
            font-weight: bold;
            color: #000;
            margin: 0 0 20px 0;
            text-transform: uppercase;
        }
        .header-info {
            text-align: left;
            margin-top: 20px;
            line-height: 1.8;
        }
        .header-info p {
            margin: 8px 0;
            font-size: 14px;
            color: #000;
        }
        .header-info strong {
            font-weight: bold;
            margin-right: 5px;
        }
        .info-line {
            display: flex;
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            min-width: 120px;
            margin-right: 10px;
        }
        .info-value {
            flex: 1;
        }
        .section {
            margin-bottom: 35px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #198754;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .table-wrapper {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin: 20px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .table th {
            background: #198754;
            color: white;
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }
        .table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
            font-size: 14px;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .table tbody tr:hover {
            background-color: #e8f5e8;
            transition: background-color 0.2s ease;
        }
        .student-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 15px;
            line-height: 1.4;
        }
        .student-email {
            color: #6c757d;
            font-size: 13px;
        }
        .status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            text-align: center;
            min-width: 80px;
            display: inline-block;
        }
        .status.presente {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status.ausente {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status.atrasado {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .time {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #495057;
            background: #f8f9fa;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .date {
            font-weight: 600;
            color: #198754;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #000;
            text-align: center;
        }
        .footer-info {
            font-size: 12px;
            color: #000;
        }
        @media (max-width: 768px) {
            .table { font-size: 12px; }
            .table th, .table td { padding: 10px 8px; }
            .student-name { font-size: 14px; }
        }
        @media print {
            body { background: white; }
            .container { box-shadow: none; }
            .table tbody tr:hover { background-color: transparent; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="header-title">Relatório de Presença em Atividade</h1>
            <div class="header-info">
                <div class="info-line">
                    <span class="info-label">Atividade:</span>
                    <span class="info-value">{{ $atividade->nome }}</span>
                </div>
                <div class="info-line">
                    <span class="info-label">Descrição:</span>
                    <span class="info-value">{{ $atividade->descricao }}</span>
                </div>
                <div class="info-line">
                    <span class="info-label">Data:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($atividade->data_inicio)->format('d/m/Y') }} {{ $atividade->horario_inicio }} - {{ \Carbon\Carbon::parse($atividade->data_fim)->format('d/m/Y') }} {{ $atividade->horario_fim }}</span>
                </div>
                <div class="info-line">
                    <span class="info-label">Sede:</span>
                    <span class="info-value">{{ $atividade->sede->nome ?? 'N/A' }}</span>
                </div>
                <div class="info-line">
                    <span class="info-label">Gerado em:</span>
                    <span class="info-value">{{ $dataRelatorio }}</span>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Alunos</h2>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 250px;">Nome</th>
                            <th style="width: 200px;">Sobrenome</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 120px;">Data</th>
                            <th style="width: 100px;">Entrada</th>
                            <th style="width: 100px;">Saída</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alunos as $presenca)
                            <tr>
                                <td><div class="student-name">{{ $presenca->user->name ?? '-' }}</div></td>
                                <td><div class="student-email">{{ $presenca->user->sobrenome ?? '' }}</div></td>
                                <td><span class="status {{ strtolower($presenca->status) }}">{{ $presenca->status }}</span></td>
                                <td><span class="date">{{ \Carbon\Carbon::parse($presenca->data_inicio)->format('d/m/Y') }}</span></td>
                                <td><span class="time">{{ $presenca->hora_inicio ?? '-' }}</span></td>
                                <td><span class="time">{{ $presenca->hora_fim ?? '-' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Nenhum aluno presente.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Formadores</h2>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 250px;">Nome</th>
                            <th style="width: 200px;">Sobrenome</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 120px;">Data</th>
                            <th style="width: 100px;">Entrada</th>
                            <th style="width: 100px;">Saída</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($professores as $presenca)
                            <tr>
                                <td><div class="student-name">{{ $presenca->user->name ?? '-' }}</div></td>
                                <td><div class="student-email">{{ $presenca->user->sobrenome ?? '' }}</div></td>
                                <td><span class="status {{ strtolower($presenca->status) }}">{{ $presenca->status }}</span></td>
                                <td><span class="date">{{ \Carbon\Carbon::parse($presenca->data_inicio)->format('d/m/Y') }}</span></td>
                                <td><span class="time">{{ $presenca->hora_inicio ?? '-' }}</span></td>
                                <td><span class="time">{{ $presenca->hora_fim ?? '-' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Nenhum formador presente.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Membros</h2>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 250px;">Nome</th>
                            <th style="width: 200px;">Sobrenome</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 120px;">Data</th>
                            <th style="width: 100px;">Entrada</th>
                            <th style="width: 100px;">Saída</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($membros as $presenca)
                            <tr>
                                <td><div class="student-name">{{ $presenca->user->name ?? '-' }}</div></td>
                                <td><div class="student-email">{{ $presenca->user->sobrenome ?? '' }}</div></td>
                                <td><span class="status {{ strtolower($presenca->status) }}">{{ $presenca->status }}</span></td>
                                <td><span class="date">{{ \Carbon\Carbon::parse($presenca->data_inicio)->format('d/m/Y') }}</span></td>
                                <td><span class="time">{{ $presenca->hora_inicio ?? '-' }}</span></td>
                                <td><span class="time">{{ $presenca->hora_fim ?? '-' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Nenhum membro presente.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="footer">
            <div class="footer-info">
                Relatório gerado em {{ date('d/m/Y H:i:s') }}
            </div>
        </div>
    </div>
</body>
</html>
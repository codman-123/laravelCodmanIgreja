<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Presença - {{ $atividade->nome }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { color: #2d8659; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Relatório de Presença em Atividade</h2>
    <p><strong>Atividade:</strong> {{ $atividade->nome }}</p>
    <p><strong>Descrição:</strong> {{ $atividade->descricao }}</p>
    <p><strong>Data:</strong> {{ $atividade->data_inicio }} {{ $atividade->horario_inicio }} - {{ $atividade->data_fim }} {{ $atividade->horario_fim }}</p>
    <p><strong>Gerado em:</strong> {{ $dataRelatorio }}</p>

    <h3>Alunos Presentes</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Sobrenome</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alunos as $i => $presenca)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $presenca->user->name }}</td>
                    <td>{{ $presenca->user->sobrenome }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Nenhum aluno presente.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Professores Presentes</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Sobrenome</th>
            </tr>
        </thead>
        <tbody>
            @forelse($professores as $i => $presenca)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $presenca->user->name }}</td>
                    <td>{{ $presenca->user->sobrenome }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Nenhum professor presente.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html> 
@extends('users.layout')
@section('title', 'Actividades')
@section('conteudo')
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Junte-se à Nossa Juventude em Cristo</h1>
                <p class="lead mb-3">
                    Descubra as atividades que fortalecem a fé, criam laços e transformam vidas. Seja participando da missa, de um grupo de jovens ou de ações sociais, há sempre algo especial para você viver em comunidade e crescer espiritualmente.
                </p>
                <p class="lead mb-5">"Mas os que esperam no Senhor renovarão as suas forças; subirão com asas como águias; correrão e não se cansarão; caminharão e não se fatigarão." (Isaías 40:31)</p>
            </div>
        </div>
    </div>
</section>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="row">
                @foreach ([
                    ['title' => 'Missa Dominical', 'local' => 'Paróquia Nossa Senhora Aparecida', 'horario' => 'Todo domingo às 09:00', 'descricao' => 'Participação na missa dominical com a comunidade paroquial.', 'icone' => 'church', 'tag' => 'Comunidade', 'duracao' => '1h'],
                    ['title' => 'Grupo de Jovens', 'local' => 'Sala de Encontros', 'horario' => 'Toda quinta às 19:30', 'descricao' => 'Encontro semanal do grupo de jovens para formação e partilha.', 'icone' => 'hands-praying', 'tag' => 'Jovens', 'duracao' => '2h'],
                    ['title' => 'Retiro Espiritual', 'local' => 'Casa de Retiros', 'horario' => '15-17/11/2024', 'descricao' => 'Retiro anual de aprofundamento espiritual com tema "Cristo em nossa vida".', 'icone' => 'mountain', 'tag' => 'Prioridade', 'duracao' => '48h'],
                    ['title' => 'Visita Pastoral', 'local' => 'Família Silva', 'horario' => '20/10/2024 às 15:00', 'descricao' => 'Visita pastoral à família Silva para oração e aconselhamento.', 'icone' => 'home-heart', 'tag' => 'Pastoral', 'duracao' => '1h30'],
                    ['title' => 'Distribuição de Alimentos', 'local' => 'Centro Comunitário', 'horario' => '05/11/2024 às 08:00', 'descricao' => 'Participação na ação social de distribuição de cestas básicas.', 'icone' => 'hands-helping', 'tag' => 'Caridade', 'duracao' => '4h'],
                    ['title' => 'Curso de Liturgia', 'local' => 'Sala de Formação', 'horario' => 'Concluído em 15/09/2024', 'descricao' => 'Curso de formação litúrgica para ministros extraordinários.', 'icone' => 'book-bible', 'tag' => 'Certificado', 'duracao' => '20h'],
                ] as $atividade)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $atividade['title'] }}</h5>
                            <span class="badge bg-light text-success">Atividade</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-{{ $atividade['icone'] }} fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="mb-0">{{ $atividade['local'] }}</h6>
                                    <small class="text-muted">{{ $atividade['horario'] }}</small>
                                </div>
                            </div>
                            <p class="card-text">{{ $atividade['descricao'] }}</p>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-tag me-1"></i> {{ $atividade['tag'] }}
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-clock me-1"></i> {{ $atividade['duracao'] }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-eye me-1"></i> Ver Detalhes
                                </button>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i> Participar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Anterior</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Próxima</a>
                    </li>
                </ul>
            </nav>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>

@endsection

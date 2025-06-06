@extends('users.layout')
@section('title', 'Detalhes da Atividade')

@section('conteudo')
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Retiro Espiritual - "Cristo em Nossa Vida"</h1>
                <p class="lead mb-3">
                    Um final de semana de silêncio, oração, reflexão e renovação espiritual. Venha se desconectar da rotina e se conectar mais profundamente com Deus em um ambiente acolhedor e de fé.
                </p>
                <p class="lead mb-5">
                    <strong>Local:</strong> Casa de Retiros Monte Sião<br>
                    <strong>Data e Horário:</strong> 15 a 17 de Novembro de 2024, início às 19h de sexta-feira<br>
                    <strong>Duração:</strong> 48 horas
                </p>
            </div>
        </div>
    </div>
</section>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card h-100 border-success">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detalhes da Atividade</h5>
                </div>
                <div class="card-body">
                    <h6>Descrição Completa</h6>
                    <p>
                        O retiro espiritual é uma oportunidade única para jovens e adultos se afastarem das distrações do dia a dia e aprofundarem seu relacionamento com Cristo.
                        Durante o retiro, teremos momentos de meditação, palestras com líderes espirituais, dinâmicas em grupo, adoração ao Santíssimo e celebração da Santa Missa.
                        Recomendamos que leve sua Bíblia, caderno de anotações e o coração aberto para o que Deus deseja falar com você.
                    </p>
                    <div class="activity-meta">
                        <span class="badge bg-success bg-opacity-10 text-success me-2">
                            <i class="fas fa-tag me-1"></i> Prioridade
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success">
                            <i class="fas fa-clock me-1"></i> 48h
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="" class="btn btn-outline-success">
                            <i class="fas fa-arrow-left me-1"></i> Voltar para a Lista
                        </a>
                        <button class="btn btn-success">
                            <i class="fas fa-check me-1"></i> Confirmar Participação
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@extends('users.layout')
@section('title', 'Cursos Disponíveis')

@section('conteudo')
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Conheça Nossos Cursos</h1>
                <p class="lead mb-3">
                    Amplie seu conhecimento com nossos cursos voltados para a formação cristã e desenvolvimento pessoal. Participe, cresça e compartilhe.
                </p>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        @foreach([
            [
                'titulo' => 'Curso de Teologia Pastoral',
                'descricao' => 'Explore os fundamentos da ação pastoral cristã à luz das Sagradas Escrituras e do Magistério da Igreja.',
                'duracao' => '10 horas',
                'tag' => 'Teologia'
            ],
            [
                'titulo' => 'Formação Litúrgica para Ministros',
                'descricao' => 'Aprenda sobre a simbologia e estrutura da liturgia católica, com foco na atuação dos ministros leigos.',
                'duracao' => '15 horas',
                'tag' => 'Liturgia'
            ],
            [
                'titulo' => 'Liderança Cristã na Comunidade',
                'descricao' => 'Desenvolva habilidades de liderança baseadas em valores evangélicos, para atuar em grupos e pastorais.',
                'duracao' => '8 horas',
                'tag' => 'Liderança'
            ],
            [
                'titulo' => 'Catequese para Adolescentes',
                'descricao' => 'Metodologias, dinâmicas e espiritualidade voltadas para catequistas que atuam com jovens.',
                'duracao' => '12 horas',
                'tag' => 'Catequese'
            ],
            [
                'titulo' => 'Introdução à Sagrada Escritura',
                'descricao' => 'Entenda a estrutura, contextos e mensagens principais da Bíblia, desde Gênesis ao Apocalipse.',
                'duracao' => '6 horas',
                'tag' => 'Bíblia'
            ],
            [
                'titulo' => 'Evangelização Digital',
                'descricao' => 'Descubra como evangelizar utilizando as redes sociais e ferramentas online com criatividade e fé.',
                'duracao' => '5 horas',
                'tag' => 'Mídia'
            ],
        ] as $curso)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-success bg-white">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $curso['titulo'] }}</h5>
                    <span class="badge bg-light text-success">Curso</span>
                </div>
                <div class="card-body">
                    <p class="card-text">{{ $curso['descricao'] }}</p>
                    <div class="activity-meta mt-3">
                        <span class="badge bg-success bg-opacity-10 text-success me-2">
                            <i class="fas fa-tag me-1"></i> {{ $curso['tag'] }}
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success">
                            <i class="fas fa-clock me-1"></i> {{ $curso['duracao'] }}
                        </span>
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-between">
                    <a href="#" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-eye me-1"></i> Ver
                    </a>
                    <a href="#" class="btn btn-success btn-sm">
                        <i class="fas fa-edit me-1"></i> Inscrição
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

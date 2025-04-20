@extends('users.perfil')
@section('title', 'ActividadesDetalhes')
@section('perfil')

<div class="container-fluid">
    <div class="row">
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Activity Header -->
            <div class="card border-success mb-4">
                <div class="card-header bg-success text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-1">Retiro Espiritual "Cristo em Nossa Vida"</h2>
                            <p class="mb-0">Encontro de aprofundamento espiritual para jovens</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="badge bg-warning text-dark fs-6">Próximo</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-day text-success fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-0">Data e Hora</h6>
                                    <p class="mb-0">15 a 17 de Novembro 2024<br>08:00 - 18:00</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-success fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-0">Local</h6>
                                    <p class="mb-0">Casa de Retiros Sagrado Coração<br>Rodovia BR-101, Km 125</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-tie text-success fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-0">Responsável</h6>
                                    <p class="mb-0">Pe. João Carlos<br>(31) 98765-4321</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Content -->
            <div class="row">
                <div class="col-lg-8">
                    <!-- About the Activity -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-info-circle me-2"></i>Sobre o Retiro</h5>
                        </div>
                        <div class="card-body">
                            <p>Este retiro espiritual tem como objetivo proporcionar um encontro mais íntimo com Cristo através de momentos de oração, reflexão e partilha. O tema "Cristo em Nossa Vida" será desenvolvido em quatro eixos principais:</p>
                            
                            <ul class="mb-4">
                                <li><strong>Cristo na Palavra:</strong> Estudo e meditação dos Evangelhos</li>
                                <li><strong>Cristo na Eucaristia:</strong> Adoração e celebrações</li>
                                <li><strong>Cristo no Próximo:</strong> Vivência comunitária</li>
                                <li><strong>Cristo na Vida Cotidiana:</strong> Aplicação prática</li>
                            </ul>
                            
                            <h6 class="text-success">O que trazer:</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul>
                                        <li>Bíblia</li>
                                        <li>Caderno de anotações</li>
                                        <li>Roupas confortáveis</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul>
                                        <li>Artigos pessoais de higiene</li>
                                        <li>Agasalho (faz frio à noite)</li>
                                        <li>Garrafa de água</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Schedule -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-clock me-2"></i>Programação</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                <!-- Day 1 -->
                                <div class="list-group-item">
                                    <h6 class="text-success">Dia 1 - Sexta-feira (15/11)</h6>
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-nowrap">08:00 - 09:00</td>
                                                <td><strong>Chegada e Acolhida</strong></td>
                                            </tr>
                                            <tr>
                                                <td>09:30</td>
                                                <td><strong>Missa de Abertura</strong> (Capela)</td>
                                            </tr>
                                            <tr>
                                                <td>10:30</td>
                                                <td><strong>Palestra:</strong> "Encontrando Cristo"</td>
                                            </tr>
                                            <tr>
                                                <td>12:00</td>
                                                <td><strong>Almoço</strong></td>
                                            </tr>
                                            <tr>
                                                <td>14:00</td>
                                                <td><strong>Oração e Partilha em Grupos</strong></td>
                                            </tr>
                                            <tr>
                                                <td>16:00</td>
                                                <td><strong>Tempo Livre</strong></td>
                                            </tr>
                                            <tr>
                                                <td>18:00</td>
                                                <td><strong>Jantar</strong></td>
                                            </tr>
                                            <tr>
                                                <td>19:30</td>
                                                <td><strong>Adoração ao Santíssimo</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Day 2 -->
                                <div class="list-group-item">
                                    <h6 class="text-success">Dia 2 - Sábado (16/11)</h6>
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-nowrap">07:00</td>
                                                <td><strong>Oração da Manhã</strong></td>
                                            </tr>
                                            <tr>
                                                <td>08:00</td>
                                                <td><strong>Café da Manhã</strong></td>
                                            </tr>
                                            <tr>
                                                <td>09:00</td>
                                                <td><strong>Palestra:</strong> "Cristo na Vida Cotidiana"</td>
                                            </tr>
                                            <tr>
                                                <td>10:30</td>
                                                <td><strong>Atividades Práticas</strong></td>
                                            </tr>
                                            <tr>
                                                <td>12:00</td>
                                                <td><strong>Almoço</strong></td>
                                            </tr>
                                            <tr>
                                                <td>14:00</td>
                                                <td><strong>Caminhada Meditativa</strong></td>
                                            </tr>
                                            <tr>
                                                <td>16:00</td>
                                                <td><strong>Tempo para Confissões</strong></td>
                                            </tr>
                                            <tr>
                                                <td>18:00</td>
                                                <td><strong>Jantar</strong></td>
                                            </tr>
                                            <tr>
                                                <td>19:30</td>
                                                <td><strong>Noite de Integração</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Day 3 -->
                                <div class="list-group-item border-bottom-0">
                                    <h6 class="text-success">Dia 3 - Domingo (17/11)</h6>
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-nowrap">07:30</td>
                                                <td><strong>Oração Final</strong></td>
                                            </tr>
                                            <tr>
                                                <td>08:30</td>
                                                <td><strong>Café da Manhã</strong></td>
                                            </tr>
                                            <tr>
                                                <td>09:30</td>
                                                <td><strong>Missa de Encerramento</strong></td>
                                            </tr>
                                            <tr>
                                                <td>11:00</td>
                                                <td><strong>Partilha Final e Avaliação</strong></td>
                                            </tr>
                                            <tr>
                                                <td>12:00</td>
                                                <td><strong>Retorno</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar with Additional Info -->
                <div class="col-lg-4">
                    <!-- Registration -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-clipboard-check me-2"></i>Minha Inscrição</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6>Status:</h6>
                                <span class="badge bg-success">Confirmada</span>
                            </div>
                            <div class="mb-3">
                                <h6>Data de Inscrição:</h6>
                                <p>10/10/2024</p>
                            </div>
                            <div class="mb-3">
                                <h6>Pagamento:</h6>
                                <span class="badge bg-success">Realizado</span>
                                <p class="small mt-1">Valor: R$ 150,00</p>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-success">
                                    <i class="fas fa-file-invoice me-1"></i> Recibo
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Participants -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-users me-2"></i>Participantes</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <span class="avatar bg-success text-white rounded-circle">42</span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0">Total de Inscritos</h6>
                                    <small class="text-muted">Vagas limitadas (50)</small>
                                </div>
                            </div>
                            <div class="list-group">
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <img src="https://i.pravatar.cc/40?img=1" class="rounded-circle me-3" alt="Participante">
                                        <div>
                                            <h6 class="mb-0">Maria Silva</h6>
                                            <small class="text-muted">Paróquia São José</small>
                                        </div>
                                    </div>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <img src="https://i.pravatar.cc/40?img=2" class="rounded-circle me-3" alt="Participante">
                                        <div>
                                            <h6 class="mb-0">João Oliveira</h6>
                                            <small class="text-muted">Comunidade Nossa Senhora</small>
                                        </div>
                                    </div>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <img src="https://i.pravatar.cc/40?img=3" class="rounded-circle me-3" alt="Participante">
                                        <div>
                                            <h6 class="mb-0">Ana Costa</h6>
                                            <small class="text-muted">Grupo de Jovens</small>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <a href="#" class="btn btn-outline-success w-100 mt-3">
                                <i class="fas fa-list me-1"></i> Ver Todos
                            </a>
                        </div>
                    </div>

                    <!-- Location Map -->
                    <div class="card border-success">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-map-marked-alt me-2"></i>Localização</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="ratio ratio-16x9">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12345.6789!2d-43.987654!3d-19.987654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTnCsDU5JzE1LjYiUyA0M8KwNTknMTUuNiJX!5e0!3m2!1spt-BR!2sbr!4v1234567890123!5m2!1spt-BR!2sbr" 
                                        style="border:0;" 
                                        allowfullscreen="" 
                                        loading="lazy" 
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <div class="p-3">
                                <h6>Casa de Retiros Sagrado Coração</h6>
                                <p class="mb-1">Rodovia BR-101, Km 125</p>
                                <p class="mb-1">Belo Horizonte - MG</p>
                                <a href="#" class="btn btn-sm btn-outline-success mt-2">
                                    <i class="fas fa-directions me-1"></i> Como Chegar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
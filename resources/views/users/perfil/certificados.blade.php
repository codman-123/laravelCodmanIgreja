@extends('users.perfil')
@section('title', 'Datalhes')
@section('perfil')
<div class="container-fluid">
    <div class="row">
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Header -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 text-success">Meus Certificados</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar certificado..." aria-label="Buscar">
                        <button class="btn btn-outline-success" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Certificates Grid -->
            <div class="row">
                <!-- Certificate 1 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Formação Bíblica</h5>
                            <span class="badge bg-light text-success">Concluído</span>
                        </div>
                        <div class="card-body text-center">
                            <div class="certificate-preview mb-3 p-3 bg-light rounded">
                                <i class="fas fa-certificate fa-5x text-success mb-3"></i>
                                <h5>Certificado de Conclusão</h5>
                                <p class="mb-1">Formação Bíblica</p>
                                <p class="text-muted small">Concluído em: 15/09/2024</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-success flex-grow-1 me-2">
                                    <i class="fas fa-eye me-1"></i> Visualizar
                                </button>
                                <button class="btn btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i> Baixar
                                </button>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent small">
                            <div class="d-flex justify-content-between">
                                <span>Código: CB123456</span>
                                <span>Carga: 40h</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certificate 2 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Liturgia e Sacramentos</h5>
                            <span class="badge bg-light text-success">Concluído</span>
                        </div>
                        <div class="card-body text-center">
                            <div class="certificate-preview mb-3 p-3 bg-light rounded">
                                <i class="fas fa-certificate fa-5x text-success mb-3"></i>
                                <h5>Certificado de Conclusão</h5>
                                <p class="mb-1">Liturgia e Sacramentos</p>
                                <p class="text-muted small">Concluído em: 10/08/2024</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-success flex-grow-1 me-2">
                                    <i class="fas fa-eye me-1"></i> Visualizar
                                </button>
                                <button class="btn btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i> Baixar
                                </button>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent small">
                            <div class="d-flex justify-content-between">
                                <span>Código: LS789012</span>
                                <span>Carga: 30h</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certificate 3 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Doutrina Social da Igreja</h5>
                            <span class="badge bg-light text-success">Concluído</span>
                        </div>
                        <div class="card-body text-center">
                            <div class="certificate-preview mb-3 p-3 bg-light rounded">
                                <i class="fas fa-certificate fa-5x text-success mb-3"></i>
                                <h5>Certificado de Conclusão</h5>
                                <p class="mb-1">Doutrina Social da Igreja</p>
                                <p class="text-muted small">Concluído em: 05/07/2024</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-success flex-grow-1 me-2">
                                    <i class="fas fa-eye me-1"></i> Visualizar
                                </button>
                                <button class="btn btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i> Baixar
                                </button>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent small">
                            <div class="d-flex justify-content-between">
                                <span>Código: DS345678</span>
                                <span>Carga: 35h</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certificate 4 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Introdução à Teologia</h5>
                            <span class="badge bg-light text-success">Concluído</span>
                        </div>
                        <div class="card-body text-center">
                            <div class="certificate-preview mb-3 p-3 bg-light rounded">
                                <i class="fas fa-certificate fa-5x text-success mb-3"></i>
                                <h5>Certificado de Conclusão</h5>
                                <p class="mb-1">Introdução à Teologia</p>
                                <p class="text-muted small">Concluído em: 20/02/2024</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-success flex-grow-1 me-2">
                                    <i class="fas fa-eye me-1"></i> Visualizar
                                </button>
                                <button class="btn btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i> Baixar
                                </button>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent small">
                            <div class="d-flex justify-content-between">
                                <span>Código: IT901234</span>
                                <span>Carga: 25h</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certificate 5 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">História da Igreja</h5>
                            <span class="badge bg-light text-success">Concluído</span>
                        </div>
                        <div class="card-body text-center">
                            <div class="certificate-preview mb-3 p-3 bg-light rounded">
                                <i class="fas fa-certificate fa-5x text-success mb-3"></i>
                                <h5>Certificado de Conclusão</h5>
                                <p class="mb-1">História da Igreja</p>
                                <p class="text-muted small">Concluído em: 15/12/2023</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-success flex-grow-1 me-2">
                                    <i class="fas fa-eye me-1"></i> Visualizar
                                </button>
                                <button class="btn btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i> Baixar
                                </button>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent small">
                            <div class="d-flex justify-content-between">
                                <span>Código: HI567890</span>
                                <span>Carga: 30h</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Certificate 6 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Moral Cristã</h5>
                            <span class="badge bg-light text-success">Concluído</span>
                        </div>
                        <div class="card-body text-center">
                            <div class="certificate-preview mb-3 p-3 bg-light rounded">
                                <i class="fas fa-certificate fa-5x text-success mb-3"></i>
                                <h5>Certificado de Conclusão</h5>
                                <p class="mb-1">Moral Cristã</p>
                                <p class="text-muted small">Concluído em: 10/10/2023</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-success flex-grow-1 me-2">
                                    <i class="fas fa-eye me-1"></i> Visualizar
                                </button>
                                <button class="btn btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i> Baixar
                                </button>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent small">
                            <div class="d-flex justify-content-between">
                                <span>Código: MC123789</span>
                                <span>Carga: 28h</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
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
@endsection
@extends('users.perfil')
@section('title', 'Perfil')
@section('perfil')
    <div class="container-fluid">
        <div class="row">
        <!-- Main content -->

            <!-- Page content -->
            <div class="container-fluid py-4">
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-success">Bem-vindo ao Sistema de Juventude Religiosa</h5>
                                <p class="card-text">Aqui você pode acessar cursos religiosos, acompanhar seu progresso e obter certificados.</p>
                                
                                <div class="row mt-4">
                                    <div class="col-md-4 mb-4">
                                        <div class="card border-success">
                                            <div class="card-body text-center">
                                                <i class="fas fa-book fa-3x text-success mb-3"></i>
                                                <h5>Cursos Disponíveis</h5>
                                                <a href="cursos.html" class="btn btn-outline-success mt-2">Ver Cursos</a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-4">
                                        <div class="card border-success">
                                            <div class="card-body text-center">
                                                <i class="fas fa-certificate fa-3x text-success mb-3"></i>
                                                <h5>Meus Certificados</h5>
                                                <a href="certificado.html" class="btn btn-outline-success mt-2">Ver Certificados</a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-4">
                                        <div class="card border-success">
                                            <div class="card-body text-center">
                                                <i class="fas fa-user-cog fa-3x text-success mb-3"></i>
                                                <h5>Configurações</h5>
                                                <a href="confPerfil.html" class="btn btn-outline-success mt-2">Configurar Perfil</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        
@endsection
// JavaScript simplificado e funcional para o sidebar
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarCollapse = document.getElementById('sidebarCollapse');

    // Criar overlay se não existir
    let overlay = document.querySelector('.sidebar-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        document.body.appendChild(overlay);
    }

    // Verificar se é mobile
    function isMobile() {
        return window.innerWidth <= 816;
    }

    // Função principal para toggle do sidebar
    function toggleSidebar() {
        console.log('Toggle sidebar chamado, isMobile:', isMobile()); // Debug

        if (isMobile()) {
            // Lógica para mobile
            const isOpen = sidebar.classList.contains('mobile-open');

            if (isOpen) {
                // Fechar sidebar
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                console.log('Sidebar fechada em mobile'); // Debug
            } else {
                // Abrir sidebar
                sidebar.classList.add('mobile-open');
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
                console.log('Sidebar aberta em mobile'); // Debug
            }
        } else {
            // Lógica para desktop (comportamento original)
            sidebar.classList.toggle('active');
            console.log('Sidebar toggled em desktop, active:', sidebar.classList.contains('active')); // Debug
        }
    }

    // Event listener para o botão
    if (sidebarCollapse) {
        sidebarCollapse.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Botão clicado!'); // Debug
            toggleSidebar();
        });
        console.log('Event listener adicionado ao botão'); // Debug
    } else {
        console.error('Botão sidebarCollapse não encontrado!'); // Debug
    }

    // Fechar sidebar ao clicar no overlay
    overlay.addEventListener('click', function() {
        if (isMobile()) {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
            console.log('Sidebar fechada via overlay'); // Debug
        }
    });

    // Fechar sidebar ao clicar em links (apenas mobile)
    const sidebarLinks = sidebar.querySelectorAll('a:not(.dropdown-toggle)');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (isMobile()) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                console.log('Sidebar fechada via link'); // Debug
            }
        });
    });

    // Ajustar ao redimensionar
    window.addEventListener('resize', function() {
        if (!isMobile()) {
            // Desktop: limpar classes mobile e restaurar comportamento original
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('show');
            document.body.style.overflow = '';

            // Garantir que sidebar está visível em desktop se tinha classe active
            if (!sidebar.classList.contains('active')) {
                sidebar.classList.add('active');
            }
            console.log('Redimensionado para desktop'); // Debug
        } else {
            // Mobile: esconder sidebar por padrão
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
            console.log('Redimensionado para mobile'); // Debug
        }
    });

    // Configuração inicial
    function initSidebar() {
        console.log('Inicializando sidebar, isMobile:', isMobile()); // Debug

        if (isMobile()) {
            // Mobile: sidebar escondida
            sidebar.classList.remove('mobile-open');
            sidebar.classList.remove('active'); // Remove active para evitar conflitos
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        } else {
            // Desktop: sidebar visível por padrão
            sidebar.classList.remove('mobile-open');
            if (!sidebar.classList.contains('active')) {
                sidebar.classList.add('active');
            }
        }
    }

    // Executar inicialização
    initSidebar();

    // Executar novamente após delay para garantir
    setTimeout(initSidebar, 100);

    console.log('Script de sidebar carregado completamente'); // Debug
});

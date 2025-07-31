// ===== IMPORTS =====
import "../sass/app.scss"

import bootstrap from "bootstrap/dist/js/bootstrap.bundle.min" // Bootstrap (inclui Popper.js)
import $ from "jquery"
window.jQuery = window.$ = $

// Bibliotecas de UI
import "select2"
import "select2/dist/css/select2.min.css"
import "datatables.net-bs5"
import "@fortawesome/fontawesome-free/css/all.min.css"

// Charts
import Chart from "chart.js/auto"

// Fontes
import "@fontsource/poppins/300.css"
import "@fontsource/poppins/400.css"
import "@fontsource/poppins/500.css"
import "@fontsource/poppins/600.css"
import "@fontsource/poppins/700.css"

// SweetAlert
import Swal from "sweetalert2"
window.Swal = Swal

// Swiper
import Swiper from "swiper"
import { Navigation, Pagination, Autoplay } from "swiper/modules"
import "swiper/swiper-bundle.css"
import 'bootstrap/dist/js/bootstrap.bundle.min'; // Bootstrap (inclui Popper.js)
import $ from 'jquery';
window.jQuery = window.$ = $;

// resources/js/app.js
import $ from 'jquery';
window.$ = window.jQuery = $;
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;
import 'select2';
import 'select2/dist/css/select2.min.css';
import 'datatables.net-bs5';
import '@fortawesome/fontawesome-free/css/all.min.css';
import Chart from 'chart.js/auto';
import "@fontsource/poppins/300.css";
import "@fontsource/poppins/400.css";
import "@fontsource/poppins/500.css";
import "@fontsource/poppins/600.css";
import "@fontsource/poppins/700.css";

import Swal from 'sweetalert2';
window.Swal = Swal;

import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import 'swiper/swiper-bundle.css';

// Configuração do Swiper para usar módulos
Swiper.use([Navigation, Pagination, Autoplay])

// ===== INICIALIZAÇÃO PRINCIPAL =====
document.addEventListener("DOMContentLoaded", () => {
  console.log("Inicializando aplicação...")

  // Inicializar componentes básicos
  initBootstrapComponents()

  // Inicializar sidebar
  initSidebar()

  // Inicializar Swipers
  initSwipers()

  // Inicializar gráficos se existirem
  if (document.getElementById("churchGrowthChart")) {
    initCharts()
  }

  // Verificar largura da tela
  handleResponsiveLayout()
})

// ===== COMPONENTES BOOTSTRAP =====
function initBootstrapComponents() {
  console.log("Inicializando componentes Bootstrap...")

  // Inicializar tooltips
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  const tooltipList = tooltipTriggerList.map((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl))

  // Inicializar dropdowns
  const dropdownElementList = [].slice.call(document.querySelectorAll(".dropdown-toggle"))
  dropdownElementList.map((dropdownToggleEl) => new bootstrap.Dropdown(dropdownToggleEl))

  console.log(`Inicializados ${tooltipList.length} tooltips e ${dropdownElementList.length} dropdowns`)
}

// ===== SIDEBAR =====
function initSidebar() {
  console.log("Inicializando sidebar...")

  // Toggle principal do sidebar
  const btnSidebar = document.getElementById("sidebarCollapse")
  if (btnSidebar) {
    btnSidebar.addEventListener("click", () => {
      document.getElementById("sidebar").classList.toggle("active")
    })
  }

  // Dropdowns do sidebar
  const sidebarDropdowns = document.querySelectorAll("#sidebar .dropdown-toggle")
  sidebarDropdowns.forEach((dropdown) => {
    dropdown.addEventListener("click", function (e) {
      e.preventDefault()

      const target = this.getAttribute("href")
      const submenu = document.querySelector(target)
      const isOpen = submenu.classList.contains("show")
      const bsCollapse =
        bootstrap.Collapse.getInstance(submenu) ||
        new bootstrap.Collapse(submenu, {
          toggle: false,
        })

      if (isOpen) {
        bsCollapse.hide()
      } else {
        // Fechar outros submenus abertos
        document.querySelectorAll("#sidebar .collapse.show").forEach((openSubmenu) => {
          if (openSubmenu !== submenu) {
            const bsInstance = bootstrap.Collapse.getInstance(openSubmenu)
            if (bsInstance) {
              bsInstance.hide()
            }
          }
        })
        bsCollapse.show()
      }
    })
  })

  console.log(`Inicializados ${sidebarDropdowns.length} dropdowns do sidebar`)
}

// ===== SWIPERS =====
function initSwipers() {
  console.log("Inicializando Swipers...")

  // Swiper para equipe/liderança espiritual
  initTeamSwipers()

  // Swiper para atividades
  initActivitiesSwipers()
}

function initTeamSwipers() {
  const teamSliders = document.querySelectorAll(".myTeamSwiper")
  console.log("Sliders de equipe encontrados:", teamSliders.length)

  if (teamSliders.length > 0) {
    teamSliders.forEach((slider) => {
      try {
        new Swiper(slider, {
          modules: [Navigation, Pagination, Autoplay],
          loop: true,
          spaceBetween: 20,
          autoplay: {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: false,
          },
          pagination: {
            el: ".swiper-pagination",
            clickable: true,
          },
          breakpoints: {
            0: { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            992: { slidesPerView: 3 },
          },
          effect: "slide",
          speed: 600,
        })
        console.log("Swiper de equipe inicializado com sucesso")
      } catch (error) {
        console.error("Erro ao inicializar Swiper de equipe:", error)
      }
    })
  }
}

function initActivitiesSwipers() {
  const activitiesSliders = document.querySelectorAll(".myActivitiesSwiper")
  console.log("Sliders de atividades encontrados:", activitiesSliders.length)

  if (activitiesSliders.length > 0) {
    activitiesSliders.forEach((slider) => {
      try {
        new Swiper(slider, {
          modules: [Navigation, Pagination, Autoplay],
          loop: true,
          spaceBetween: 20,
          slidesPerView: 1,
          autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
          },
          navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
          },
          pagination: {
            el: ".swiper-pagination",
            clickable: true,
          },
          breakpoints: {
            640: { slidesPerView: 2 },
            992: { slidesPerView: 3 },
          },
          effect: "slide",
          speed: 600,
        })
        console.log("Swiper de atividades inicializado com sucesso")
      } catch (error) {
        console.error("Erro ao inicializar Swiper de atividades:", error)
      }
    })
  }
}

// ===== GRÁFICOS =====
    if (activitiesSliders.length > 0) {
        activitiesSliders.forEach(slider => {
            try {
                new Swiper(slider, {
                    modules: [Navigation, Pagination, Autoplay],
                    loop: true,
                    spaceBetween: 20,
                    slidesPerView: 1,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    breakpoints: {
                        640: { slidesPerView: 2 },
                        992: { slidesPerView: 3 }
                    },
                    effect: 'slide',
                    speed: 600,
                });
            } catch (error) {
                console.error('Erro ao inicializar Swiper de atividades:', error);
            }
        });
    }

    // Restante do seu código original (tooltips, sidebar, dropdowns, charts...)
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    const sidebarCollapse = document.getElementById('sidebarCollapse');
    if (sidebarCollapse) {
        sidebarCollapse.addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('active');
        });
    }
    // Toggle Sidebar
    // Proteção para addEventListener
    const btnSidebar = document.getElementById('sidebarCollapse');
    if (btnSidebar) {
        btnSidebar.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    }

    const dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    dropdownElementList.map(function (dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });

    const sidebarDropdowns = document.querySelectorAll('#sidebar .dropdown-toggle');
    sidebarDropdowns.forEach(function (dropdown) {
        dropdown.addEventListener('click', function (e) {
            e.preventDefault();
            const target = this.getAttribute('href');
            const submenu = document.querySelector(target);

            const isOpen = submenu.classList.contains('show');
            const bsCollapse = bootstrap.Collapse.getInstance(submenu) || new bootstrap.Collapse(submenu, {
                toggle: false
            });

            if (isOpen) {
                bsCollapse.hide();
            } else {
                document.querySelectorAll('#sidebar .collapse.show').forEach(function (openSubmenu) {
                    if (openSubmenu !== submenu) {
                        const bsInstance = bootstrap.Collapse.getInstance(openSubmenu);
                        if (bsInstance) {
                            bsInstance.hide();
                        }
                    }
                });
                bsCollapse.show();
            }
        });
    });

    function checkWidth() {
        if (window.innerWidth < 768) {
            document.getElementById('sidebar').classList.add('active');
        } else {
            document.getElementById('sidebar').classList.remove('active');
        }
    }

    checkWidth();
    window.addEventListener('resize', checkWidth);

    if (document.getElementById('churchGrowthChart')) {
        initCharts();
    }


function initCharts() {
  console.log("Inicializando gráficos...")

  // Gráfico de crescimento da igreja
  initGrowthChart()

  // Gráfico de distribuição de ministérios
  initMinistryChart()
}

function initGrowthChart() {
  const growthCtx = document.getElementById("churchGrowthChart")
  if (!growthCtx) return

  new Chart(growthCtx.getContext("2d"), {
    type: "line",
    data: {
      labels: ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Set", "Out", "Nov", "Dez"],
      datasets: [
        {
          label: "Membros",
          data: [1050, 1080, 1100, 1120, 1140, 1160, 1180, 1200, 1220, 1230, 1240, 1248],
          backgroundColor: "rgba(25, 135, 84, 0.1)",
          borderColor: "#198754",
          borderWidth: 2,
          tension: 0.3,
          pointBackgroundColor: "#198754",
        },
        {
          label: "Visitantes",
          data: [250, 280, 300, 320, 340, 360, 380, 400, 420, 430, 440, 450],
          backgroundColor: "rgba(13, 110, 253, 0.1)",
          borderColor: "#0d6efd",
          borderWidth: 2,
          tension: 0.3,
          pointBackgroundColor: "#0d6efd",
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: "top" },
        tooltip: { mode: "index", intersect: false },
      },
      scales: {
        y: { beginAtZero: false, grid: { drawBorder: false } },
        x: { grid: { display: false } },
      },
    },
  })

  console.log("Gráfico de crescimento inicializado")
}

function initMinistryChart() {
  const ministryCtx = document.getElementById("ministryDistributionChart")
  if (!ministryCtx) return

  new Chart(ministryCtx.getContext("2d"), {
    type: "doughnut",
    data: {
      labels: ["Louvor", "Infantil", "Jovens", "Casais", "Missões", "Outros"],
      datasets: [
        {
          data: [25, 20, 18, 15, 12, 10],
          backgroundColor: ["#198754", "#0d6efd", "#ffc107", "#6f42c1", "#fd7e14", "#20c997"],
          borderWidth: 0,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: "bottom" } },
      cutout: "70%",
    },
  })

  console.log("Gráfico de ministérios inicializado")
}

// ===== LAYOUT RESPONSIVO =====
function handleResponsiveLayout() {
  function checkWidth() {
    const sidebar = document.getElementById("sidebar")
    if (!sidebar) return

    if (window.innerWidth < 768) {
      sidebar.classList.add("active")
    } else {
      sidebar.classList.remove("active")
    }
  }

  // Verificar na inicialização
  checkWidth()

  // Verificar no redimensionamento
  window.addEventListener("resize", checkWidth)

  console.log("Layout responsivo configurado")
}

// ===== UTILITÁRIOS GLOBAIS =====
// Função para reinicializar componentes após carregamento dinâmico
window.reinitializeComponents = () => {
  console.log("Reinicializando componentes...")
  initBootstrapComponents()
  initSwipers()
}

// Função para mostrar loading
window.showLoading = (message = "Carregando...") => {
  if (window.Swal) {
    Swal.fire({
      title: message,
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading()
      },
    })
  }
}

// Função para esconder loading
window.hideLoading = () => {
  if (window.Swal) {
    Swal.close()
  }
}

console.log("App.js carregado com sucesso!")

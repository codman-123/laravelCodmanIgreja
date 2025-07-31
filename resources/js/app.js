// ===== IMPORTS =====

// Estilos principais
import "../sass/app.scss";

// Bootstrap (inclui Popper.js)
import bootstrap from "bootstrap/dist/js/bootstrap.bundle.min";

// jQuery (usado por algumas libs)
import $ from "jquery";
window.jQuery = window.$ = $;

// UI Libs
import "select2";
import "select2/dist/css/select2.min.css";
import "datatables.net-bs5";
import "@fortawesome/fontawesome-free/css/all.min.css";

// Gráficos
import Chart from "chart.js/auto";

// Fontes
import "@fontsource/poppins/300.css";
import "@fontsource/poppins/400.css";
import "@fontsource/poppins/500.css";
import "@fontsource/poppins/600.css";
import "@fontsource/poppins/700.css";

// SweetAlert
import Swal from "sweetalert2";
window.Swal = Swal;

// Swiper
import Swiper from "swiper";
import { Navigation, Pagination, Autoplay } from "swiper/modules";
import "swiper/swiper-bundle.css";
Swiper.use([Navigation, Pagination, Autoplay]);

// ===== INICIALIZAÇÃO PRINCIPAL =====
document.addEventListener("DOMContentLoaded", () => {
  console.log("Inicializando aplicação...");

  initBootstrapComponents();
  initSidebar();
  initSwipers();

  if (document.getElementById("churchGrowthChart")) {
    initCharts();
  }

  handleResponsiveLayout();
});

// ===== COMPONENTES BOOTSTRAP =====
function initBootstrapComponents() {
  console.log("Inicializando componentes Bootstrap...");

  const tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  const tooltipList = tooltipTriggerList.map(
    (el) => new bootstrap.Tooltip(el)
  );

  const dropdownElementList = [].slice.call(
    document.querySelectorAll(".dropdown-toggle")
  );
  dropdownElementList.map((el) => new bootstrap.Dropdown(el));

  console.log(
    `Inicializados ${tooltipList.length} tooltips e ${dropdownElementList.length} dropdowns`
  );
}


// ===== SWIPERS =====
function initSwipers() {
  console.log("Inicializando Swipers...");
  initTeamSwipers();
  initActivitiesSwipers();
}

function initTeamSwipers() {
  const teamSliders = document.querySelectorAll(".myTeamSwiper");
  console.log("Sliders de equipe encontrados:", teamSliders.length);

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
      });
    } catch (error) {
      console.error("Erro ao inicializar Swiper de equipe:", error);
    }
  });
}

function initActivitiesSwipers() {
  const activitiesSliders = document.querySelectorAll(".myActivitiesSwiper");
  console.log("Sliders de atividades encontrados:", activitiesSliders.length);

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
      });
    } catch (error) {
      console.error("Erro ao inicializar Swiper de atividades:", error);
    }
  });
}

// ===== GRÁFICOS =====
function initCharts() {
  console.log("Inicializando gráficos...");
  initGrowthChart();
  initMinistryChart();
}

function initGrowthChart() {
  const growthCtx = document.getElementById("churchGrowthChart");
  if (!growthCtx) return;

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
  });
}

function initMinistryChart() {
  const ministryCtx = document.getElementById("ministryDistributionChart");
  if (!ministryCtx) return;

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
  });
}


// ===== SIDEBAR =====
function initSidebar() {
  console.log("Inicializando sidebar...");

  const btnSidebar = document.getElementById("sidebarCollapse");
  if (btnSidebar) {
    btnSidebar.addEventListener("click", () => {
      document.getElementById("sidebar").classList.toggle("active");
    });
  }

  const sidebarDropdowns = document.querySelectorAll(
    "#sidebar .dropdown-toggle"
  );
  sidebarDropdowns.forEach((dropdown) => {
    dropdown.addEventListener("click", function (e) {
      e.preventDefault();
      const target = this.getAttribute("href");
      const submenu = document.querySelector(target);
      const isOpen = submenu.classList.contains("show");
      const bsCollapse =
        bootstrap.Collapse.getInstance(submenu) ||
        new bootstrap.Collapse(submenu, { toggle: false });

      if (isOpen) {
        bsCollapse.hide();
      } else {
        document
          .querySelectorAll("#sidebar .collapse.show")
          .forEach((openSubmenu) => {
            if (openSubmenu !== submenu) {
              const bsInstance = bootstrap.Collapse.getInstance(openSubmenu);
              if (bsInstance) bsInstance.hide();
            }
          });
        bsCollapse.show();
      }
    });
  });

  console.log(
    `Inicializados ${sidebarDropdowns.length} dropdowns do sidebar`
  );
}

// ===== LAYOUT RESPONSIVO =====
function handleResponsiveLayout() {
  function checkWidth() {
    const sidebar = document.getElementById("sidebar");
    if (!sidebar) return;

    if (window.innerWidth < 768) {
      sidebar.classList.add("active");
    } else {
      sidebar.classList.remove("active");
    }
  }

  checkWidth();
  window.addEventListener("resize", checkWidth);

  console.log("Layout responsivo configurado");
}

// ===== UTILITÁRIOS GLOBAIS =====
window.reinitializeComponents = () => {
  console.log("Reinicializando componentes...");
  initBootstrapComponents();
  initSwipers();
};

window.showLoading = (message = "Carregando...") => {
  if (window.Swal) {
    Swal.fire({
      title: message,
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      },
    });
  }
};

window.hideLoading = () => {
  if (window.Swal) {
    Swal.close();
  }
};

console.log("App.js carregado com sucesso!");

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

// Importando fontes
import "@fontsource/poppins/300.css";
import "@fontsource/poppins/400.css";
import "@fontsource/poppins/500.css";
import "@fontsource/poppins/600.css";
import "@fontsource/poppins/700.css";

import Swal from 'sweetalert2';
window.Swal = Swal;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Toggle Sidebar
    // Proteção para addEventListener
    const btnSidebar = document.getElementById('sidebarCollapse');
    if (btnSidebar) {
        btnSidebar.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    }

    // Initialize dropdowns
    var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });

    // Sidebar dropdown menus - FIXED VERSION
    var sidebarDropdowns = document.querySelectorAll('#sidebar .dropdown-toggle');
    sidebarDropdowns.forEach(function(dropdown) {
        dropdown.addEventListener('click', function(e) {
            e.preventDefault();
            var target = this.getAttribute('href');
            var submenu = document.querySelector(target);
            
            // Check if the current submenu is already open
            var isOpen = submenu.classList.contains('show');
            
            // Toggle current submenu
            var bsCollapse = bootstrap.Collapse.getInstance(submenu) || new bootstrap.Collapse(submenu, {
                toggle: false
            });
            
            if (isOpen) {
                bsCollapse.hide();
            } else {
                // Close all other open submenus
                document.querySelectorAll('#sidebar .collapse.show').forEach(function(openSubmenu) {
                    if (openSubmenu !== submenu) {
                        var bsInstance = bootstrap.Collapse.getInstance(openSubmenu);
                        if (bsInstance) {
                            bsInstance.hide();
                        }
                    }
                });
                
                bsCollapse.show();
            }
        });
    });

    // Responsive sidebar behavior for mobile
    function checkWidth() {
        if (window.innerWidth < 768) {
            document.getElementById('sidebar').classList.add('active');
        } else {
            document.getElementById('sidebar').classList.remove('active');
        }
    }

    // Check width on page load
    checkWidth();

    // Check width on window resize
    window.addEventListener('resize', checkWidth);

    // Initialize charts if they exist on the page
    if (document.getElementById('churchGrowthChart')) {
        initCharts();
    }
});

function initCharts() {
    // Church Growth Chart
    var growthCtx = document.getElementById('churchGrowthChart').getContext('2d');
    var growthChart = new Chart(growthCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
            datasets: [{
                label: 'Alunos',
                data: [1050, 1080, 1100, 1120, 1140, 1160, 1180, 1200, 1220, 1230, 1240, 1248],
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                borderColor: '#198754',
                borderWidth: 2,
                tension: 0.3,
                pointBackgroundColor: '#198754'
            }, {
                label: 'Formadores',
                data: [250, 280, 300, 320, 340, 360, 380, 400, 420, 430, 440, 450],
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderColor: '#0d6efd',
                borderWidth: 2,
                tension: 0.3,
                pointBackgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    grid: {
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Ministry Distribution Chart
    var ministryCtx = document.getElementById('ministryDistributionChart').getContext('2d');
    var ministryChart = new Chart(ministryCtx, {
        type: 'doughnut',
        data: {
            labels: ['Louvor', 'Infantil', 'Jovens', 'Casais', 'Missões', 'Outros'],
            datasets: [{
                data: [25, 20, 18, 15, 12, 10],
                backgroundColor: [
                    '#198754',
                    '#0d6efd',
                    '#ffc107',
                    '#6f42c1',
                    '#fd7e14',
                    '#20c997'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            },
            cutout: '70%'
        }
    });
}
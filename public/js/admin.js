document.addEventListener('DOMContentLoaded', function() {
  // Toggle Sidebar
  document.getElementById('sidebarCollapse').addEventListener('click', function() {
      document.getElementById('sidebar').classList.toggle('active');
  });

  // Initialize tooltips
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Church Growth Chart
  var growthCtx = document.getElementById('churchGrowthChart').getContext('2d');
  var growthChart = new Chart(growthCtx, {
      type: 'line',
      data: {
          labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
          datasets: [{
              label: 'Membros',
              data: [1050, 1080, 1100, 1120, 1140, 1160, 1180, 1200, 1220, 1230, 1240, 1248],
              backgroundColor: 'rgba(25, 135, 84, 0.1)',
              borderColor: '#198754',
              borderWidth: 2,
              tension: 0.3,
              pointBackgroundColor: '#198754'
          }, {
              label: 'Visitantes',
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

  // Dropdown menus in sidebar
  var dropdownToggles = document.querySelectorAll('.dropdown-toggle');
  dropdownToggles.forEach(function(toggle) {
      toggle.addEventListener('click', function(e) {
          e.preventDefault();
          var submenu = this.nextElementSibling;
          var isExpanded = this.getAttribute('aria-expanded') === 'true';
          
          // Close all other open submenus
          document.querySelectorAll('.dropdown-toggle[aria-expanded="true"]').forEach(function(openToggle) {
              if (openToggle !== toggle) {
                  openToggle.setAttribute('aria-expanded', 'false');
                  openToggle.nextElementSibling.classList.remove('show');
              }
          });
          
          // Toggle current submenu
          this.setAttribute('aria-expanded', !isExpanded);
          submenu.classList.toggle('show');
      });
  });
});

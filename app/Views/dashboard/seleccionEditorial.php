<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Selección Editorial - SuperHero</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  
  <style>
    .selection-panel {
      background: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      border: 1px solid #e9ecef;
    }
    
    .publisher-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
      max-height: 400px;
      overflow-y: auto;
      padding: 15px;
      background: #f8f9fa;
      border-radius: 8px;
      border: 1px solid #dee2e6;
    }
    
    .publisher-item {
      background: white;
      border: 2px solid #e9ecef;
      border-radius: 8px;
      padding: 15px;
      transition: all 0.3s ease;
      cursor: pointer;
      position: relative;
    }
    
    .publisher-item:hover {
      border-color: #0d6efd;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(13, 110, 253, 0.15);
    }
    
    .publisher-item.selected {
      border-color: #0d6efd;
      background: linear-gradient(135deg, #e7f3ff 0%, #f0f8ff 100%);
    }
    
    .publisher-checkbox {
      position: absolute;
      top: 10px;
      right: 10px;
    }
    
    .publisher-name {
      font-weight: 600;
      color: #495057;
      margin-bottom: 5px;
    }
    
    .publisher-count {
      font-size: 0.85em;
      color: #6c757d;
    }
    
    .btn-generate {
      background: linear-gradient(45deg, #28a745, #20c997);
      border: none;
      color: white;
      font-weight: bold;
      padding: 12px 40px;
      border-radius: 8px;
      transition: all 0.3s ease;
      box-shadow: 0 2px 4px rgba(40, 167, 69, 0.2);
    }
    
    .btn-generate:hover {
      background: linear-gradient(45deg, #218838, #1ea085);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
      color: white;
    }
    
    .btn-generate:disabled {
      background: #6c757d;
      transform: none;
      box-shadow: none;
    }
    
    .loading-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(255, 255, 255, 0.8);
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      z-index: 10;
    }
    
    .selection-summary {
      background: #e3f2fd;
      border: 1px solid #bbdefb;
      border-radius: 6px;
      padding: 12px;
      margin-top: 15px;
    }
    
    .chart-preview {
      background: #f8f9fa;
      border: 2px dashed #dee2e6;
      border-radius: 8px;
      padding: 40px;
      text-align: center;
      min-height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
    }
  </style>
</head>
<body>
  <div class="container-fluid py-4">
    <div class="row">
      <!-- Panel Central de Selección -->
      <div class="col-lg-5 col-md-6">
        <div class="selection-panel">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-primary mb-0">
              <i class="bi bi-building"></i> Seleccionar Publishers
            </h3>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" id="btnSelectAll">
                Seleccionar Todos
              </button>
              <button type="button" class="btn btn-outline-secondary btn-sm" id="btnClearAll">
                Limpiar Selección
              </button>
            </div>
          </div>
          
          <!-- Loading Spinner para carga inicial -->
          <div id="loadingPublishers" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Cargando publishers...</span>
            </div>
            <p class="mt-2 text-muted">Cargando publishers disponibles...</p>
          </div>
          
          <!-- Grid de Publishers -->
          <div id="publishersGrid" class="publisher-grid" style="display: none;">
            <!-- Los publishers se cargarán dinámicamente aquí -->
          </div>
          
          <!-- Resumen de Selección -->
          <div id="selectionSummary" class="selection-summary" style="display: none;">
            <strong>Seleccionados:</strong> <span id="selectedCount">0</span> publishers
            <div id="selectedNames" class="mt-1 small text-muted"></div>
          </div>
          
          <!-- Botón Generar -->
          <div class="text-center mt-4">
            <button type="button" class="btn btn-generate" id="btnGenerar" disabled>
              <span id="generateText">
                <i class="bi bi-bar-chart-fill me-2"></i>Generar Gráfico
              </span>
              <span id="generateSpinner" style="display: none;">
                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                Generando...
              </span>
            </button>
          </div>
        </div>
      </div>
      
      <!-- Panel Derecho - Gráfico Ampliado -->
      <div class="col-lg-7 col-md-6">
        <div class="selection-panel">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-secondary mb-0">
              <i class="bi bi-bar-chart-fill"></i> Gráfico de Publishers
            </h4>
            <div class="d-flex gap-2">
              <span class="badge bg-info">Tiempo Real</span>
              <span class="badge bg-secondary" id="chartType">Barras</span>
            </div>
          </div>
          
          <div id="chartPreview" class="chart-preview" style="min-height: 450px;">
            <i class="bi bi-bar-chart display-1 text-muted mb-3"></i>
            <p class="text-muted mb-2">Selecciona publishers y presiona "Generar"</p>
            <p class="text-muted small">El gráfico se mostrará aquí con mayor tamaño</p>
          </div>
          
          <!-- Estadísticas del gráfico -->
          <div class="row mt-3">
            <div class="col-md-4">
              <div class="p-2 bg-light rounded text-center">
                <small class="text-muted d-block">Publishers</small>
                <strong id="publisherCount">0</strong>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-2 bg-light rounded text-center">
                <small class="text-muted d-block">Total SH</small>
                <strong id="totalHeroes">0</strong>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-2 bg-light rounded text-center">
                <small class="text-muted d-block">Promedio</small>
                <strong id="avgHeroes">0</strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
  <script>
    let publishers = [];
    let selectedPublishers = [];
    let chart = null;
    
    // Elementos del DOM
    const loadingPublishers = document.getElementById('loadingPublishers');
    const publishersGrid = document.getElementById('publishersGrid');
    const selectionSummary = document.getElementById('selectionSummary');
    const selectedCount = document.getElementById('selectedCount');
    const selectedNames = document.getElementById('selectedNames');
    const btnGenerar = document.getElementById('btnGenerar');
    const btnSelectAll = document.getElementById('btnSelectAll');
    const btnClearAll = document.getElementById('btnClearAll');
    const generateText = document.getElementById('generateText');
    const generateSpinner = document.getElementById('generateSpinner');
    const chartPreview = document.getElementById('chartPreview');
    
    // Cargar publishers al iniciar
    document.addEventListener('DOMContentLoaded', loadPublishers);
    
    async function loadPublishers() {
      try {
        const response = await fetch('/api/publishers/list');
        if (!response.ok) throw new Error('Error al cargar publishers');
        
        const data = await response.json();
        
        if (data.success) {
          publishers = data.publishers;
          renderPublishers();
          
          // Marcar ABC Studios por defecto si existe
          const abcStudios = publishers.find(p => p.publisher_name === 'ABC Studios');
          if (abcStudios) {
            selectPublisher(abcStudios.id, true);
          }
        } else {
          throw new Error(data.message || 'Error al cargar publishers');
        }
      } catch (error) {
        console.error('Error:', error);
        publishersGrid.innerHTML = `
          <div class="text-center text-danger p-4">
            <i class="bi bi-exclamation-triangle display-4 mb-3"></i>
            <p>Error al cargar los publishers</p>
            <button class="btn btn-outline-primary btn-sm" onclick="loadPublishers()">
              Reintentar
            </button>
          </div>
        `;
      } finally {
        loadingPublishers.style.display = 'none';
        publishersGrid.style.display = 'grid';
      }
    }
    
    function renderPublishers() {
      publishersGrid.innerHTML = publishers.map(publisher => `
        <div class="publisher-item" data-id="${publisher.id}" onclick="togglePublisher(${publisher.id})">
          <input 
            type="checkbox" 
            class="form-check-input publisher-checkbox" 
            id="pub_${publisher.id}"
            onchange="togglePublisher(${publisher.id})"
          >
          <div class="publisher-name">${publisher.publisher_name}</div>
          <div class="publisher-count">${publisher.total || 0} superhéroes</div>
        </div>
      `).join('');
    }
    
    function togglePublisher(publisherId) {
      const checkbox = document.getElementById(`pub_${publisherId}`);
      const item = document.querySelector(`[data-id="${publisherId}"]`);
      
      if (selectedPublishers.includes(publisherId)) {
        selectedPublishers = selectedPublishers.filter(id => id !== publisherId);
        checkbox.checked = false;
        item.classList.remove('selected');
      } else {
        selectedPublishers.push(publisherId);
        checkbox.checked = true;
        item.classList.add('selected');
      }
      
      updateSelectionSummary();
      updateGenerateButton();
    }
    
    function selectPublisher(publisherId, select = true) {
      const checkbox = document.getElementById(`pub_${publisherId}`);
      const item = document.querySelector(`[data-id="${publisherId}"]`);
      
      if (select && !selectedPublishers.includes(publisherId)) {
        selectedPublishers.push(publisherId);
        checkbox.checked = true;
        item.classList.add('selected');
      } else if (!select && selectedPublishers.includes(publisherId)) {
        selectedPublishers = selectedPublishers.filter(id => id !== publisherId);
        checkbox.checked = false;
        item.classList.remove('selected');
      }
      
      updateSelectionSummary();
      updateGenerateButton();
    }
    
    function updateSelectionSummary() {
      selectedCount.textContent = selectedPublishers.length;
      
      if (selectedPublishers.length > 0) {
        const names = selectedPublishers.map(id => {
          const publisher = publishers.find(p => p.id === id);
          return publisher ? publisher.publisher_name : '';
        }).filter(name => name).join(', ');
        
        selectedNames.textContent = names;
        selectionSummary.style.display = 'block';
      } else {
        selectionSummary.style.display = 'none';
      }
    }
    
    function updateGenerateButton() {
      btnGenerar.disabled = selectedPublishers.length === 0;
    }
    
    // Event Listeners
    btnSelectAll.addEventListener('click', () => {
      publishers.forEach(publisher => selectPublisher(publisher.id, true));
    });
    
    btnClearAll.addEventListener('click', () => {
      publishers.forEach(publisher => selectPublisher(publisher.id, false));
    });
    
    btnGenerar.addEventListener('click', generateChart);
    
    async function generateChart() {
      generateText.style.display = 'none';
      generateSpinner.style.display = 'inline';
      btnGenerar.disabled = true;
      
      try {
        const response = await fetch('/api/publishers/chart-data', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            publisher_ids: selectedPublishers
          })
        });
        
        if (!response.ok) throw new Error('Error al obtener datos del gráfico');
        
        const data = await response.json();
        
        if (data.success) {
          renderChart(data.chartData);
        } else {
          throw new Error(data.message || 'Error al generar gráfico');
        }
      } catch (error) {
        console.error('Error:', error);
        alert('Error al generar el gráfico. Inténtelo nuevamente.');
      } finally {
        generateText.style.display = 'inline';
        generateSpinner.style.display = 'none';
        btnGenerar.disabled = selectedPublishers.length === 0;
      }
    }
    
    function renderChart(chartData) {
      // Limpiar vista previa
      chartPreview.innerHTML = '<canvas id="publisherChart"></canvas>';
      
      const ctx = document.getElementById('publisherChart').getContext('2d');
      
      if (chart) {
        chart.destroy();
      }
      
      chart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: chartData.labels,
          datasets: [{
            label: 'Superhéroes por Publisher',
            data: chartData.data,
            backgroundColor: [
              'rgba(54, 162, 235, 0.8)',
              'rgba(255, 99, 132, 0.8)',
              'rgba(255, 206, 86, 0.8)',
              'rgba(75, 192, 192, 0.8)',
              'rgba(153, 102, 255, 0.8)',
              'rgba(255, 159, 64, 0.8)',
              'rgba(199, 199, 199, 0.8)',
              'rgba(83, 102, 255, 0.8)'
            ],
            borderColor: [
              'rgba(54, 162, 235, 1)',
              'rgba(255, 99, 132, 1)',
              'rgba(255, 206, 86, 1)',
              'rgba(75, 192, 192, 1)',
              'rgba(153, 102, 255, 1)',
              'rgba(255, 159, 64, 1)',
              'rgba(199, 199, 199, 1)',
              'rgba(83, 102, 255, 1)'
            ],
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true,
              precision: 0,
              grid: {
                color: 'rgba(0,0,0,0.1)'
              },
              title: {
                display: true,
                text: 'Cantidad de Superhéroes',
                font: {
                  weight: 'bold'
                }
              }
            },
            x: {
              grid: {
                display: false
              },
              title: {
                display: true,
                text: 'Publishers',
                font: {
                  weight: 'bold'
                }
              }
            }
          },
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: 'rgba(0,0,0,0.8)',
              titleColor: 'white',
              bodyColor: 'white',
              borderColor: 'rgba(255,255,255,0.2)',
              borderWidth: 1
            }
          }
        }
      });
      
      // Actualizar estadísticas
      updateChartStats(chartData);
    }
    
    function updateChartStats(chartData) {
      const totalHeroes = chartData.data.reduce((sum, val) => sum + val, 0);
      const avgHeroes = chartData.data.length > 0 ? Math.round(totalHeroes / chartData.data.length) : 0;
      
      document.getElementById('publisherCount').textContent = chartData.labels.length;
      document.getElementById('totalHeroes').textContent = totalHeroes;
      document.getElementById('avgHeroes').textContent = avgHeroes;
    }
  </script>
</body>
</html>

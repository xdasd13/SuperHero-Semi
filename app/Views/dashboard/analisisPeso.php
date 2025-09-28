<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Análisis de Peso - SuperHero</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  
  <style>
    .analysis-panel {
      background: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      border: 1px solid #e9ecef;
      min-height: 600px;
    }
    
    .header-section {
      text-align: center;
      margin-bottom: 30px;
      padding-bottom: 20px;
      border-bottom: 2px solid #e9ecef;
    }
    
    .main-title {
      font-size: 1.8rem;
      font-weight: bold;
      color: #2c3e50;
      margin-bottom: 8px;
    }
    
    .subtitle {
      font-size: 1rem;
      color: #6c757d;
      font-weight: 500;
    }
    
    .chart-container {
      position: relative;
      height: 400px;
      background: #f8f9fa;
      border-radius: 8px;
      padding: 20px;
      border: 1px solid #dee2e6;
    }
    
    .loading-chart {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
      flex-direction: column;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }
    
    .stat-card {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .stat-value {
      font-size: 1.5rem;
      font-weight: bold;
      margin-bottom: 5px;
    }
    
    .stat-label {
      font-size: 0.9rem;
      opacity: 0.9;
    }
    
    .refresh-btn {
      background: linear-gradient(45deg, #17a2b8, #20c997);
      border: none;
      color: white;
      padding: 8px 20px;
      border-radius: 6px;
      font-size: 0.9rem;
      transition: all 0.3s ease;
    }
    
    .refresh-btn:hover {
      background: linear-gradient(45deg, #138496, #1ea085);
      transform: translateY(-1px);
      color: white;
    }
    
    .chart-controls {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }
    
    .trend-indicator {
      display: inline-flex;
      align-items: center;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .trend-up {
      background: #d4edda;
      color: #155724;
    }
    
    .trend-down {
      background: #f8d7da;
      color: #721c24;
    }
    
    .error-message {
      background: #f8d7da;
      color: #721c24;
      padding: 15px;
      border-radius: 6px;
      border: 1px solid #f5c6cb;
      text-align: center;
    }
    
    .no-data {
      text-align: center;
      color: #6c757d;
      padding: 40px;
    }
  </style>
</head>
<body>
  <div class="container-fluid py-4">
    <div class="row justify-content-center">
      <!-- Panel Derecho - Análisis de Peso -->
      <div class="col-lg-8 col-xl-6">
        <div class="analysis-panel">
          <!-- Header Section -->
          <div class="header-section">
            <h2 class="main-title">
              <i class="bi bi-speedometer2 me-2"></i>
              Análisis de Peso Promedio por Publisher
            </h2>
            <p class="subtitle">
              <i class="bi bi-graph-up me-1"></i>
              Todos los publishers con datos válidos de peso
            </p>
          </div>
          
          <!-- Chart Controls -->
          <div class="chart-controls">
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-success">Gráfico Lineal</span>
              <span id="trendIndicator" class="trend-indicator" style="display: none;">
                <i class="bi bi-trending-up me-1"></i>
                Tendencia ascendente
              </span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <label class="form-label mb-0 me-2">Ordenar:</label>
              <select class="form-select form-select-sm" id="sortOrder" style="width: auto;">
                <option value="asc">Menor a Mayor</option>
                <option value="desc">Mayor a Menor</option>
              </select>
              <button type="button" class="btn refresh-btn" id="btnRefresh">
                <i class="bi bi-arrow-clockwise me-1"></i>
                Actualizar
              </button>
            </div>
          </div>
          
          <!-- Chart Container -->
          <div class="chart-container">
            <div id="loadingChart" class="loading-chart">
              <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Cargando datos...</span>
              </div>
              <p class="text-muted">Obteniendo datos de peso promedio...</p>
            </div>
            
            <div id="errorChart" class="error-message" style="display: none;">
              <i class="bi bi-exclamation-triangle me-2"></i>
              Error al cargar los datos. 
              <button class="btn btn-sm btn-outline-danger ms-2" onclick="loadWeightData()">
                Reintentar
              </button>
            </div>
            
            <div id="noDataChart" class="no-data" style="display: none;">
              <i class="bi bi-inbox display-1 text-muted mb-3"></i>
              <p>No hay datos de peso disponibles</p>
            </div>
            
            <canvas id="weightChart" style="display: none;"></canvas>
          </div>
          
          <!-- Statistics Grid -->
          <div id="statsGrid" class="stats-grid" style="display: none;">
            <div class="stat-card">
              <div class="stat-value" id="avgWeight">--</div>
              <div class="stat-label">Peso Promedio General</div>
            </div>
            <div class="stat-card">
              <div class="stat-value" id="maxWeight">--</div>
              <div class="stat-label">Peso Máximo</div>
            </div>
            <div class="stat-card">
              <div class="stat-value" id="minWeight">--</div>
              <div class="stat-label">Peso Mínimo</div>
            </div>
            <div class="stat-card">
              <div class="stat-value" id="publisherCount">--</div>
              <div class="stat-label">Publishers Analizados</div>
            </div>
            <div class="stat-card">
              <div class="stat-value" id="totalPublishers">--</div>
              <div class="stat-label">Total Publishers en BD</div>
            </div>
          </div>
          
          <!-- Additional Info -->
          <div class="mt-4 p-3 bg-light rounded">
            <h6 class="text-muted mb-2">
              <i class="bi bi-info-circle me-1"></i>
              Información del Análisis
            </h6>
            <small class="text-muted">
              • <strong>Eje X:</strong> Publishers (nombres abreviados)<br>
              • <strong>Eje Y:</strong> Peso promedio en kg<br>
              • <strong>Ordenamiento:</strong> De menor a mayor peso promedio<br>
              • <strong>Filtros:</strong> Solo publishers con datos válidos de peso<br>
              • <strong>Actualización:</strong> <span id="lastUpdate">--</span>
            </small>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
  <script>
    let weightChart = null;
    let chartData = null;
    
    // Elementos del DOM
    const loadingChart = document.getElementById('loadingChart');
    const errorChart = document.getElementById('errorChart');
    const noDataChart = document.getElementById('noDataChart');
    const weightChartCanvas = document.getElementById('weightChart');
    const statsGrid = document.getElementById('statsGrid');
    const trendIndicator = document.getElementById('trendIndicator');
    const btnRefresh = document.getElementById('btnRefresh');
    const lastUpdate = document.getElementById('lastUpdate');
    const sortOrder = document.getElementById('sortOrder');
    
    // Elementos de estadísticas
    const avgWeight = document.getElementById('avgWeight');
    const maxWeight = document.getElementById('maxWeight');
    const minWeight = document.getElementById('minWeight');
    const publisherCount = document.getElementById('publisherCount');
    const totalPublishers = document.getElementById('totalPublishers');
    
    // Cargar datos al iniciar
    document.addEventListener('DOMContentLoaded', loadWeightData);
    
    // Event listeners
    btnRefresh.addEventListener('click', loadWeightData);
    sortOrder.addEventListener('change', () => {
      if (chartData && chartData.length > 0) {
        renderWeightChart();
      }
    });
    
    async function loadWeightData() {
      showLoading();
      
      try {
        const response = await fetch('/api/publishers/weights');
        if (!response.ok) throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        
        const data = await response.json();
        
        if (data.success && data.weights && data.weights.length > 0) {
          chartData = data.weights;
          renderWeightChart();
          updateStatistics(data);
          updateLastUpdate();
          showChart();
          
          // Mostrar información en consola para debug
          console.log(`Analizando ${data.total_publishers_analyzed} de ${data.total_publishers_in_db} publishers totales`);
        } else {
          showNoData();
        }
      } catch (error) {
        console.error('Error al cargar datos de peso:', error);
        showError();
      }
    }
    
    function showLoading() {
      hideAllViews();
      loadingChart.style.display = 'flex';
      btnRefresh.disabled = true;
    }
    
    function showChart() {
      hideAllViews();
      weightChartCanvas.style.display = 'block';
      statsGrid.style.display = 'grid';
      btnRefresh.disabled = false;
    }
    
    function showError() {
      hideAllViews();
      errorChart.style.display = 'block';
      btnRefresh.disabled = false;
    }
    
    function showNoData() {
      hideAllViews();
      noDataChart.style.display = 'block';
      btnRefresh.disabled = false;
    }
    
    function hideAllViews() {
      loadingChart.style.display = 'none';
      errorChart.style.display = 'none';
      noDataChart.style.display = 'none';
      weightChartCanvas.style.display = 'none';
      statsGrid.style.display = 'none';
    }
    
    function renderWeightChart() {
      const ctx = weightChartCanvas.getContext('2d');
      
      if (weightChart) {
        weightChart.destroy();
      }
      
      // Ordenar datos según la selección del usuario
      const isAscending = sortOrder.value === 'asc';
      const sortedData = [...chartData].sort((a, b) => {
        return isAscending ? a.avg_weight - b.avg_weight : b.avg_weight - a.avg_weight;
      });
      
      // Preparar datos para el gráfico
      const labels = sortedData.map(item => abbreviatePublisher(item.publisher_name));
      const weights = sortedData.map(item => parseFloat(item.avg_weight));
      
      weightChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Peso Promedio (kg)',
            data: weights,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(75, 192, 192, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 6,
            pointHoverRadius: 8,
            pointHoverBackgroundColor: 'rgba(255, 99, 132, 1)',
            pointHoverBorderColor: 'rgba(255, 99, 132, 1)'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            x: {
              title: {
                display: true,
                text: 'Publishers (abreviados)',
                font: {
                  weight: 'bold'
                }
              },
              grid: {
                display: false
              },
              ticks: {
                maxRotation: 45,
                minRotation: 0
              }
            },
            y: {
              title: {
                display: true,
                text: 'Peso Promedio (kg)',
                font: {
                  weight: 'bold'
                }
              },
              beginAtZero: true,
              grid: {
                color: 'rgba(0,0,0,0.1)'
              }
            }
          },
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              callbacks: {
                title: function(context) {
                  const index = context[0].dataIndex;
                  return sortedData[index].publisher_name;
                },
                label: function(context) {
                  return `Peso promedio: ${context.parsed.y.toFixed(1)} kg`;
                }
              }
            }
          },
          elements: {
            point: {
              hoverBackgroundColor: 'rgba(255, 99, 132, 1)'
            }
          }
        }
      });
      
      // Mostrar indicador de tendencia
      showTrendIndicator();
    }
    
    function abbreviatePublisher(name) {
      // Función para abreviar nombres de publishers
      const abbreviations = {
        'Marvel Comics': 'Marvel',
        'DC Comics': 'DC',
        'Dark Horse Comics': 'Dark Horse',
        'ABC Studios': 'ABC',
        'Wildstorm': 'WS',
        'Image Comics': 'Image',
        'IDW Publishing': 'IDW'
      };
      
      return abbreviations[name] || name.substring(0, 8);
    }
    
    function updateStatistics(data) {
      if (!chartData || chartData.length === 0) return;
      
      const weights = chartData.map(item => parseFloat(item.avg_weight));
      const avg = weights.reduce((sum, weight) => sum + weight, 0) / weights.length;
      const max = Math.max(...weights);
      const min = Math.min(...weights);
      
      avgWeight.textContent = `${avg.toFixed(1)} kg`;
      maxWeight.textContent = `${max.toFixed(1)} kg`;
      minWeight.textContent = `${min.toFixed(1)} kg`;
      publisherCount.textContent = chartData.length;
      
      // Mostrar total de publishers en BD si está disponible
      if (data && data.total_publishers_in_db) {
        totalPublishers.textContent = data.total_publishers_in_db;
      }
    }
    
    function showTrendIndicator() {
      const isAscending = sortOrder.value === 'asc';
      trendIndicator.style.display = 'inline-flex';
      
      if (isAscending) {
        trendIndicator.className = 'trend-indicator trend-up';
        trendIndicator.innerHTML = '<i class="bi bi-trending-up me-1"></i>Tendencia ascendente';
      } else {
        trendIndicator.className = 'trend-indicator trend-down';
        trendIndicator.innerHTML = '<i class="bi bi-trending-down me-1"></i>Tendencia descendente';
      }
    }
    
    function updateLastUpdate() {
      const now = new Date();
      const timeString = now.toLocaleTimeString('es-ES', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      });
      lastUpdate.textContent = timeString;
    }
    
    // Actualización automática cada 5 minutos
    setInterval(loadWeightData, 300000);
  </script>
</body>
</html>

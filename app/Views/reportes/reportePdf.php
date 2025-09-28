<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reporte PDF - SuperHero</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  
  <style>
    .sidebar {
      background-color: #f8f9fa;
      min-height: 100vh;
      padding: 20px;
      border-right: 1px solid #dee2e6;
    }
    
    .form-section {
      background: white;
      border-radius: 8px;
      padding: 25px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .btn-pdf {
      background: linear-gradient(45deg, #dc3545, #e74c3c);
      border: none;
      color: white;
      font-weight: bold;
      padding: 12px 30px;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    
    .btn-pdf:hover {
      background: linear-gradient(45deg, #c82333, #dc3545);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
      color: white;
    }
    
    .checkbox-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    
    .form-check {
      padding: 8px 12px;
      background: #f8f9fa;
      border-radius: 4px;
      border: 1px solid #e9ecef;
      transition: all 0.2s ease;
    }
    
    .form-check:hover {
      background: #e9ecef;
    }
    
    .form-check-input:checked + .form-check-label {
      color: #0d6efd;
      font-weight: 500;
    }
    
    .spinner-hidden {
      display: none;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Panel Lateral Izquierdo -->
      <div class="col-md-4 sidebar">
        <div class="form-section">
          <h4 class="mb-4 text-primary">
            <i class="bi bi-file-earmark-pdf"></i> Configurar Reporte PDF
          </h4>
          
          <form id="pdfForm">
            <!-- Título del Reporte -->
            <div class="mb-4">
              <label for="tituloReporte" class="form-label fw-bold">Título del Reporte</label>
              <input 
                type="text" 
                class="form-control" 
                id="tituloReporte" 
                name="titulo" 
                placeholder="Reporte SH 2025"
                value="Reporte SH 2025"
                required
              >
            </div>
            
            <!-- Géneros -->
            <div class="mb-4">
              <label class="form-label fw-bold">Géneros a Incluir</label>
              <div class="checkbox-group">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" id="generoMasculino" name="generos[]" checked>
                  <label class="form-check-label" for="generoMasculino">
                    Masculino
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="2" id="generoFemenino" name="generos[]" checked>
                  <label class="form-check-label" for="generoFemenino">
                    Femenino
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="3" id="generoNA" name="generos[]">
                  <label class="form-check-label" for="generoNA">
                    N/A
                  </label>
                </div>
              </div>
            </div>
            
            <!-- Límite -->
            <div class="mb-4">
              <label for="limite" class="form-label fw-bold">Límite de Registros</label>
              <input 
                type="number" 
                class="form-control" 
                id="limite" 
                name="limite" 
                min="10" 
                max="200" 
                value="50"
                required
              >
              <div class="form-text">Mínimo: 10, Máximo: 200</div>
            </div>
            
            <!-- Botón Generar PDF -->
            <div class="d-grid">
              <button type="submit" class="btn btn-pdf" id="btnGenerarPdf">
                <span id="btnText">
                  <i class="bi bi-file-earmark-pdf-fill me-2"></i>Generar PDF
                </span>
                <span id="btnSpinner" class="spinner-hidden">
                  <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                  Generando...
                </span>
              </button>
            </div>
          </form>
        </div>
        
        <!-- Información adicional -->
        <div class="mt-4 p-3 bg-light rounded">
          <h6 class="text-muted">Información</h6>
          <small class="text-muted">
            El reporte incluirá superhéroes filtrados por los géneros seleccionados.
            El documento se generará en formato PDF usando HTML2PDF.
          </small>
        </div>
      </div>
      
      <!-- Área Principal -->
      <div class="col-md-8 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="text-muted mb-0">Vista Previa del Reporte</h2>
          <button type="button" class="btn btn-outline-info btn-sm" id="btnPreview">
            <i class="bi bi-eye me-1"></i>Actualizar Vista Previa
          </button>
        </div>
        
        <div id="previewArea" class="border rounded bg-light" style="min-height: 500px;">
          <!-- Estado inicial -->
          <div id="previewEmpty" class="text-center p-5">
            <i class="bi bi-file-earmark-text display-1 text-muted mb-3"></i>
            <p class="text-muted">Configure los parámetros y presione "Actualizar Vista Previa"</p>
          </div>
          
          <!-- Loading -->
          <div id="previewLoading" class="text-center p-5" style="display: none;">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <p class="text-muted">Cargando vista previa...</p>
          </div>
          
          <!-- Tabla de vista previa -->
          <div id="previewTable" style="display: none; max-height: 500px; overflow-y: auto;">
            <div class="p-3 bg-primary text-white">
              <h5 class="mb-1" id="previewTitle">Reporte SH 2025</h5>
              <small id="previewSummary">Total: 0 superhéroes</small>
            </div>
            <div class="table-responsive">
              <table class="table table-sm table-striped mb-0">
                <thead class="table-dark">
                  <tr>
                    <th>Nombre</th>
                    <th>Género</th>
                    <th>Publisher</th>
                    <th>Alineación</th>
                    <th>Altura</th>
                    <th>Peso</th>
                  </tr>
                </thead>
                <tbody id="previewTableBody">
                </tbody>
              </table>
            </div>
          </div>
          
          <!-- Error -->
          <div id="previewError" class="text-center p-5" style="display: none;">
            <i class="bi bi-exclamation-triangle display-1 text-danger mb-3"></i>
            <p class="text-danger">Error al cargar la vista previa</p>
          </div>
        </div>
        
        <!-- Área de mensajes -->
        <div id="messageArea" class="mt-4"></div>
      </div>
    </div>
  </div>

  <script>
    // Elementos del DOM
    const pdfForm = document.getElementById('pdfForm');
    const btnPreview = document.getElementById('btnPreview');
    const btnText = document.getElementById('btnText');
    const btnSpinner = document.getElementById('btnSpinner');
    const messageArea = document.getElementById('messageArea');
    
    // Elementos de vista previa
    const previewEmpty = document.getElementById('previewEmpty');
    const previewLoading = document.getElementById('previewLoading');
    const previewTable = document.getElementById('previewTable');
    const previewError = document.getElementById('previewError');
    const previewTitle = document.getElementById('previewTitle');
    const previewSummary = document.getElementById('previewSummary');
    const previewTableBody = document.getElementById('previewTableBody');
    
    // Generar PDF
    pdfForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      
      btnText.classList.add('spinner-hidden');
      btnSpinner.classList.remove('spinner-hidden');
      
      try {
        const formData = new FormData(this);
        
        const response = await fetch('/reportes/generatePdf', {
          method: 'POST',
          body: formData
        });
        
        if (response.ok) {
          const blob = await response.blob();
          const url = window.URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.style.display = 'none';
          a.href = url;
          a.download = 'reporte_superheroes.pdf';
          document.body.appendChild(a);
          a.click();
          window.URL.revokeObjectURL(url);
          
          showMessage('success', 'PDF generado y descargado exitosamente');
        } else {
          throw new Error('Error al generar el PDF');
        }
      } catch (error) {
        console.error('Error:', error);
        showMessage('danger', 'Error al generar el PDF. Inténtelo nuevamente.');
      } finally {
        btnText.classList.remove('spinner-hidden');
        btnSpinner.classList.add('spinner-hidden');
      }
    });
    
    // Vista previa
    btnPreview.addEventListener('click', loadPreview);
    
    async function loadPreview() {
      showPreviewState('loading');
      
      try {
        const formData = new FormData(pdfForm);
        
        const response = await fetch('/reportes/getPreviewData', {
          method: 'POST',
          body: formData
        });
        
        const data = await response.json();
        
        if (data.success && data.data.length > 0) {
          renderPreview(data.data, data.total);
        } else {
          showPreviewState('error');
        }
      } catch (error) {
        console.error('Error:', error);
        showPreviewState('error');
      }
    }
    
    function showPreviewState(state) {
      previewEmpty.style.display = 'none';
      previewLoading.style.display = 'none';
      previewTable.style.display = 'none';
      previewError.style.display = 'none';
      
      switch(state) {
        case 'loading':
          previewLoading.style.display = 'block';
          break;
        case 'table':
          previewTable.style.display = 'block';
          break;
        case 'error':
          previewError.style.display = 'block';
          break;
        default:
          previewEmpty.style.display = 'block';
      }
    }
    
    function renderPreview(data, total) {
      const titulo = document.getElementById('tituloReporte').value || 'Reporte SH 2025';
      
      previewTitle.textContent = titulo;
      previewSummary.textContent = `Total: ${total} superhéroes`;
      
      previewTableBody.innerHTML = data.map(hero => `
        <tr>
          <td>${hero.superhero_name || 'N/A'}</td>
          <td>${hero.gender || 'N/A'}</td>
          <td>${hero.publisher_name || 'N/A'}</td>
          <td>${hero.alignment || 'N/A'}</td>
          <td>${hero.height_cm ? hero.height_cm + ' cm' : 'N/A'}</td>
          <td>${hero.weight_kg ? hero.weight_kg + ' kg' : 'N/A'}</td>
        </tr>
      `).join('');
      
      showPreviewState('table');
    }
    
    function showMessage(type, message) {
      messageArea.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
          <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-2"></i>
          ${message}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      `;
    }
    
    // Validación en tiempo real del límite
    document.getElementById('limite').addEventListener('input', function() {
      const value = parseInt(this.value);
      if (value < 10) this.value = 10;
      if (value > 200) this.value = 200;
    });
    
    // Auto-actualizar vista previa cuando cambian los parámetros
    document.getElementById('tituloReporte').addEventListener('input', () => {
      if (previewTable.style.display === 'block') {
        previewTitle.textContent = document.getElementById('tituloReporte').value || 'Reporte SH 2025';
      }
    });
  </script>
</body>
</html>

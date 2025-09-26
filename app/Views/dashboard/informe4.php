<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Informe 4</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    #lienzo {
      max-width: 700px;
      max-height: 400px;
    }
  </style>
</head>
<body>
  <div class="container mt-2">
    <button class="btn btn-outline-primary" id="btnPublisher" type="button">Obtener Publisher</button>
    <button class="btn btn-outline-primary" id="btnGender" type="button">Obtener Gender</button>
    <canvas id="lienzo"></canvas>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
  <script>
    const lienzo = document.getElementById("lienzo");
    const btnPublisher = document.getElementById("btnPublisher");
    const btnGender = document.getElementById("btnGender");
    let grafico = null;

    function renderGraphic(typeChart, labels = [], dataPoints = [], labelDataset = '') {
      if (grafico) {
        grafico.destroy();
      }

      grafico = new Chart(lienzo, {
        type: typeChart, // 'bar', 'pie', etc.
        data: {
          labels: labels,
          datasets: [{
            label: labelDataset,
            data: dataPoints,
            backgroundColor: typeChart === 'pie'
              ? [
                  'rgba(255, 99, 132, 0.7)',
                  'rgba(54, 162, 235, 0.7)',
                  'rgba(255, 206, 86, 0.7)',
                  'rgba(75, 192, 192, 0.7)',
                  'rgba(153, 102, 255, 0.7)',
                  'rgba(255, 159, 64, 0.7)'
                ]
              : 'rgba(54, 162, 235, 0.7)',
            borderColor: typeChart === 'pie'
              ? [
                  'rgba(255, 99, 132, 1)',
                  'rgba(54, 162, 235, 1)',
                  'rgba(255, 206, 86, 1)',
                  'rgba(75, 192, 192, 1)',
                  'rgba(153, 102, 255, 1)',
                  'rgba(255, 159, 64, 1)'
                ]
              : 'rgba(54, 162, 235, 1)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          scales: typeChart === 'pie' ? {} : { // Las gráficas pie no usan escalas
            y: {
              beginAtZero: true,
              precision: 0
            }
          }
        }
      });
    }

    async function fetchDataAndRender(type) {
      btnPublisher.disabled = true;
      btnGender.disabled = true;

      try {
        const response = await fetch('/public/api/getdatainforme4cache', { method: 'GET' });
        if (!response.ok) throw new Error('No se pudo conectar al servidor');

        const data = await response.json();
        console.log('Respuesta del servidor:', data);

        if (data.success) {
          if (type === 'publisher') {
            renderGraphic(
              'bar',
              data.resumen.publishers.map(row => row.publisher_name),
              data.resumen.publishers.map(row => row.total),
              'Publishers'
            );
          } else if (type === 'gender') {
            renderGraphic(
              'pie',
              data.resumen.genders.map(row => row.gender),
              data.resumen.genders.map(row => row.total),
              'Genders'
            );
          }
        } else {
          alert('No se encontraron datos');
        }
      } catch (error) {
        console.error(error);
        alert('Error al obtener datos');
      } finally {
        btnPublisher.disabled = false;
        btnGender.disabled = false;
      }
    }

    btnPublisher.addEventListener("click", () => fetchDataAndRender('publisher'));
    btnGender.addEventListener("click", () => fetchDataAndRender('gender'));
  </script>
</body>
</html>

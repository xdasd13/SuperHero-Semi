<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informe</title>

    <!--Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  </head>
  <body>
    <div class="container mt-2">
      <button class="btn btn-outline-primary" id="obtener-datos" type="button">Obtener datos</button>
      <span id="aviso" class="d-none">Por favor espere...</span>
      <canvas id="lienzo"></canvas>
    </div>

      <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
      <script>
        document.addEventListener("DOMContentLoaded", () => {
          const lienzo = document.getElementById("lienzo")
          const btnDatos = document.getElementById("obtener-datos")
          const aviso = document.getElementById("aviso")
          let grafico = null

          function renderGraphic(){

            //Constante: red, yellow, HEX, RGBA
            const backgroudColor = [
              'rgba(46, 204, 113,0.5)',
              'rgba(52, 152, 219,0.5)',
              'rgba(241, 196, 15,0.5)',
              'rgba(231, 76, 60,0.5)',
              'rgba(52, 73, 94,0.5)'
            ];

            //Constante: red, yellow, HEX, RGBA
            const borderColor = [
              'rgba(46, 204, 113,1.0)',
              'rgba(52, 152, 219,1.0)',
              'rgba(241, 196, 15,1.0)',
              'rgba(231, 76, 60,1.0)',
              'rgba(52, 73, 94,1.0)'
            ];

            const borderWidth = 2;

            const options = {
              responsive: true,
              scales: {
                y: {beginAtZero: true}
              }
            }

            grafico = new Chart(lienzo, {
              type: 'bar',
              data: {
                labels: [],
                datasets: [
                  { 
                    label: '', 
                    data: [],
                    backgroudColor: backgroudColor,
                    borderColor: borderColor,
                    borderWidth: borderWidth
                  } 
                ]
              },//data
              options
            })//Chart
          }//RenderGraphic

          btnDatos.addEventListener("click", async () => {

            try {
              aviso.classList.remove("d-none")
              const response = await fetch('http://superhero.test/public/api/getdatainforme2', { method: 'GET'})

              if (!response.ok) {
                throw new Error('No se pudo lograr comunicación')
              }
              const data = await response.json()
              aviso.classList.add("d-none")

              //console.log(data)
             
              //Existan datos para renderizar
              if(data.success){
                console.log(data.resumen.map(row => row.superhero))
                console.log(data.resumen.map(row => row.popularidad))

                //Actualizar los datos del grafico
                grafico.data.labels = data.resumen.map(row => row.superhero)
                grafico.data.datasets[0].data = data.resumen.map(row => row.popularidad)

                grafico.update()
              }
            } catch (error) {
              console.error(error)
            }
          })
        
          renderGraphic() //Renderiza el grafico

          //Practicando MAP
          const amigos = [
            {nombre: 'luis', edad: 25, ciudad: 'Lima'},
            {nombre: 'Pedro', edad: 30, ciudad: 'Ica'},
            {nombre: 'Teresa', edad: 40, ciudad: 'Trujillo'},
            {nombre: 'Hugo', edad: 18, ciudad: 'Arequipa'},
            {nombre: 'Sofia', edad: 31, ciudad: 'Tacna'}
          ]
          
          //Crear un arreglo con los nombres
          let nombres = []
          amigos.forEach(element => {
             nombres.push(element.nombre) 
          });


          //Crear un arreglo con las edades
          const edades = amigos.map(row => row.edad)
          const ciudades = amigos.map(row => row.ciudad)

          console.log(nombres)
          console.log(nombres)
          console.log(edades)
          console.log(ciudades)

        })
      </script>
  </body>
</html>
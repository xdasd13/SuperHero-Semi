#  SuperHero

Sistema de gestión y análisis de superhéroes desarrollado con **CodeIgniter 4**, que incluye dashboards interactivos, generación de reportes PDF y análisis estadísticos.

##  Descripción

SuperHero-Semi es una aplicación web que permite gestionar y analizar información de superhéroes mediante:
- **Dashboards interactivos** con gráficos dinámicos
- **Generación de reportes PDF** personalizables
- **Análisis estadísticos** por publisher, género y alineación
- **APIs REST** para consumo de datos en JSON

##  Características Principales

###  **Dashboards**
- **Informe 1-4**: Dashboards con diferentes métricas
- **Selección Editorial**: Gráficos interactivos de publishers
- **Análisis de Peso**: Visualización de promedios con ordenamiento dinámico

###  **Reportes PDF**
- **Vista previa** en tiempo real antes de generar
- **Filtros personalizables** por género y límite de registros
- **Diseño profesional** con tablas ordenadas y estadísticas

###  **APIs REST**
- Endpoints para datos de dashboards
- APIs para publishers y análisis de peso
- Respuestas en formato JSON optimizadas

##  Tecnologías Utilizadas

- **Backend**: CodeIgniter 4 (PHP 8.1+)
- **Frontend**: Bootstrap 5, Chart.js
- **Base de Datos**: MySQL
- **PDF**: HTML2PDF
- **Arquitectura**: MVC (Model-View-Controller)

##  Estructura del Proyecto

```
SuperHero-Semi/
├── app/
│   ├── Controllers/
│   │   ├── DashboardController.php    # Dashboards y vistas
│   │   ├── PublisherController.php    # APIs de publishers
│   │   └── ReporteController.php      # Generación de PDFs
│   ├── Models/
│   │   ├── ReporteAlignment.php       # Modelo de alineaciones
│   │   ├── ReporteGender.php          # Modelo de géneros
│   │   ├── ReportePublisher.php       # Modelo de publishers
│   │   └── SuperheroWeight.php        # Modelo de análisis de peso
│   ├── Views/
│   │   ├── dashboard/
│   │   │   ├── informe1-4.php         # Dashboards existentes
│   │   │   ├── seleccionEditorial.php # Selección de publishers
│   │   │   └── analisisPeso.php       # Análisis de peso
│   │   └── reportes/
│   │       ├── reportePdf.php         # Formulario de PDF
│   │       └── pdfTemplate.php        # Template del PDF
│   └── Database/
│       ├── vistas.sql                 # Vistas de la BD
│       ├── 01_reference_data.sql      # Datos de referencia
│       └── 02_hero_attribute.sql      # Atributos de héroes
├── public/                            # Archivos públicos
└── vendor/                            # Dependencias
```

##  Rutas Principales

### **Vistas**
```php
GET  /dashboard/informe1              # Dashboard 1
GET  /dashboard/informe2              # Dashboard 2  
GET  /dashboard/informe3              # Dashboard 3
GET  /dashboard/informe4              # Dashboard 4
GET  /dashboard/seleccion-editorial   # Selección de Publishers
GET  /dashboard/analisis-peso         # Análisis de Peso
GET  /reportes/pdf                    # Formulario PDF
```

### **APIs**
```php
GET  /api/publishers/list             # Lista de publishers
POST /api/publishers/chart-data       # Datos para gráficos
GET  /api/publishers/weights          # Análisis de peso
POST /reportes/generatePdf            # Generar PDF
POST /reportes/getPreviewData         # Vista previa PDF
```

##  Instalación

### **Requisitos**
- PHP 8.1+
- MySQL 5.7+
- Composer
- XAMPP/WAMP (recomendado)

### **Pasos**

1. **Clonar el repositorio**
   ```bash
   git clone [url del repositorio]
   cd SuperHero-Semi
   ```

2. **Instalar dependencias**
   ```bash
   composer install

   composer require spipu/html2pdf
   ```

3. **Configurar base de datos**
   ```bash
   cp env .env
   # Editar .env con tus credenciales de BD
   ```

4. **Importar base de datos**
   ```sql
   -- Ejecutar en orden:
   app/Database/01_reference_data.sql
   app/Database/02_hero_attribute.sql
   app/Database/03_hero_power.sql
   app/Database/vistas.sql
   ```

5. **Configurar servidor web**
- En XAMPP ve a `C:\xampp\apache\conf\extra` y modifica el archivo `httpd-vhosts.conf` para que apunte a la carpeta public de la aplicación
 ```bash
<VirtualHost *:80>
    ServerName superhero.test
    DocumentRoot "C:/xampp/htdocs/SuperHero-Semi/public"
    <Directory "C:/xampp/htdocs/SuperHero-Semi/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
 ```
- En el archivo `C:\Windows\System32\drivers\etc\hosts` agrega la siguiente linea
 ```bash
127.0.0.1 superhero.test
 ```
- Reinicia el servidor de XAMPP
##  Uso

### **Dashboards**
1. Acceder a `superhero.test/dashboard/seleccion-editorial`
2. Seleccionar publishers deseados
3. Generar gráfico interactivo

### **Análisis de Peso**
1. Ir a `superhero.test/dashboard/analisis-peso`
2. Seleccionar ordenamiento (menor a mayor / mayor a menor)
3. Ver gráfico de línea con promedios

### **Reportes PDF**
1. Visitar `superhero.test/reportes/pdf`
2. Configurar título, géneros y límite
3. Ver vista previa
4. Generar y descargar PDF

##  Configuración

### **Base de Datos (.env)**
```env
database.default.hostname = localhost
database.default.database = superhero
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### **URLs Base**
```env
app.baseURL = 'http://superhero.test/'
```

##  Características Técnicas

### **Buenas Prácticas Implementadas**
- ✅ Arquitectura MVC estricta
- ✅ Separación de HTML del controlador
- ✅ APIs REST con respuestas JSON
- ✅ Validación de datos
- ✅ Manejo de errores
- ✅ Caché para optimización
- ✅ Responsive design

### **Seguridad**
- ✅ Sanitización de inputs
- ✅ Validación de parámetros
- ✅ Headers de seguridad
- ✅ Escape de datos en vistas

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Ver `LICENSE` para más detalles.

## 👥 Autor

Desarrollado con ❤️ usando CodeIgniter 4

---

**¿Necesitas ayuda?** Revisa la documentación de [CodeIgniter 4](https://codeigniter.com/user_guide/) o crea un issue en el repositorio.

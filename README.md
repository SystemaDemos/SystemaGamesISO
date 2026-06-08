# SystemaGamesISO — Plataforma Web Full-Stack & CMS Automatizado de Videojuegos 🎮

Plataforma web Full-Stack y Sistema de Gestión de Contenidos (CMS) personalizado de nivel de producción, diseñado para la catalogación, automatización de inventario y distribución organizada de software (videojuegos reposteados). Este ecosistema resuelve la problemática de las plataformas de descargas convencionales mediante una interfaz de usuario (UX) limpia, fluida, reactiva y completamente libre de publicidad invasiva o redirecciones engañosas.

El proyecto destaca por su robusta arquitectura de dos capas: un portal público altamente optimizado para consultas rápidas y un panel de administración avanzado enfocado en la automatización de procesos backend y el monitoreo del sistema en tiempo real.

## 🚀 Características Clave del Sistema

### 🔐 Panel Administrativo Avanzado (CMS & Operaciones de Servidor)
* **Módulo de Automatización Inteligente (`+ Auto`):** Integración de un motor de extracción automatizada de metadatos. Al ingresar el título de un juego, el backend procesa e inyecta dinámicamente:
  * Descripciones comerciales y etiquetas de categorización.
  * Portadas oficiales y carruseles de capturas de pantalla de alta resolución.
  * Tablas relacionales detalladas con los requisitos de hardware mínimos y recomendados (CPU, GPU, RAM, Almacenamiento).
* **Dashboard Analítico Centralizado:** Panel de control que expone métricas operativas críticas en tiempo real, incluyendo visualizaciones totales del sitio, clics globales en enlaces de descarga, estado de salud del ecosistema y gráficos dinámicos de distribución del catálogo por géneros.
* **Herramientas de Servidor Ejecutables desde UI:** Abstracción de comandos de consola mediante botones interactivos para operaciones críticas de mantenimiento:
  * Generación y descarga de respaldos de la base de datos (Database Backups).
  * Purga automática de la caché de la aplicación y optimización de rutas de Laravel.
  * Visor e intérprete interactivo de registros de errores (*logs* del sistema).
* **Control de Inventario y Almacenamiento Estricto:** Tabla administrativa con filtrado reactivo para auditar el catálogo, que calcula automáticamente el peso total en gigabytes (GB) consumido de forma física en el almacenamiento del servidor.
* **Gestor Multienlace de Servidores de Descarga:** Módulo reactivo para asociar y serializar múltiples espejos de almacenamiento (Mediafire, Mega, etc.) por partes independientes, controlando dinámicamente los estados globales de disponibilidad (*Online / Sin links*) reflejados de inmediato en la UI pública.

### 🖥️ Portal Público (Frontend Dinámico y Reactivo)
* **Buscador Predictivo Integrado:** Barra de búsqueda optimizada que indexa y filtra títulos al instante sin recargas forzadas.
* **Clasificación Dual Inteligente:** Sistema de segmentación que organiza el catálogo por géneros clásicos y por perfiles de rendimiento de hardware (*Bajos, Medios y Altos Recursos*).
* **Fichas Técnicas Dinámicas:** Renderizado modular de la metadata de cada juego, exponiendo de manera limpia las características del software, capturas dinámicas, componentes mínimos exigidos y los contenedores interactivos de descarga en servidores autorizados.

## 🛠️ Stack Técnico y Arquitectura

* **Backend / Lógica de Negocio:** PHP 8.x utilizando el framework **Laravel** (Controladores estructurados, Eloquent ORM para la gestión de modelos relacionales complejas y Middlewares personalizados para la protección estricta de rutas administrativas).
* **Base de Datos:** MySQL (Diseño relacional optimizado para indexación rápida de registros de juegos, especificaciones técnicas de hardware y enlaces de descarga).
* **Frontend:** Vistas dinámicas basadas en plantillas **Blade (Laravel)**, combinadas con HTML5 estructural y CSS3 nativo organizado estrictamente bajo la metodología **BEM** (Block, Element, Modifier) para garantizar la modularidad estética y escalabilidad del código visual.
* **Control de Versiones:** Git / GitHub.

---

## 💻 Instalación y Configuración Local

Si deseas clonar este proyecto y ejecutarlo en tu entorno local, sigue estos pasos:

1. **Clonar el repositorio:**
   ```bash
   git clone [https://github.com/SystemaDemos/SystemaGamesISO.git](https://github.com/SystemaDemos/SystemaGamesISO.git)

   2. **Acceder al directorio del proyecto:**
   ```bash
   cd SystemaGamesISO

   3. **Instalar dependencias de PHP mediante Composer:**
   ```bash
   composer install

   4. **Configurar las variables de entorno:**
   ```bash
   cp .env.example .env

   5. **Generar la clave de encriptación de la aplicación:**
   ```bash
   php artisan key:generate

   6. **Ejecutar las migraciones de la base de datos:**
   ```bash
   php artisan migrate

   7. **Iniciar el servidor de desarrollo local:**
   ```bash
   php artisan serve
   

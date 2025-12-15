# Alas Chiquitanas - Plataforma de Conexión Solidaria

## 📋 Descripción General
**Alas Chiquitanas** es una plataforma web integral desarrollada en **Laravel** diseñada para conectar fundaciones, proveedores de productos y compradores solidarios. El objetivo principal es facilitar el apoyo a causas benéficas mediante la compra de productos, donaciones y la organización de eventos, creando un ecosistema transparente y eficiente para la ayuda social.

## 🚀 Características Principales

### 👥 Roles y Usuarios
*   **Compradores:** Pueden explorar productos, apoyar fundaciones mediante compras, votar por sus favoritas y registrarse en eventos.
*   **Fundaciones:** Perfiles verificados que pueden recibir apoyo, gestionar eventos y mostrar su misión e impacto.
*   **Proveedores:** Empresas o individuos que ofrecen productos solidarios en la plataforma.
*   **Administrador:** Panel de control total para gestionar usuarios, verificaciones y métricas del sitio.

### 🛒 E-commerce Solidario
*   **Catálogo de Productos:** Listado completo con filtros por categorías y proveedores.
*   **Carrito de Compras y Checkout:** Flujo de compra completo con gestión de órdenes.
*   **Moneda Local:** Sistema adaptado para operar en Bolivianos (Bs).

### ❤️ Funcionalidades Sociales
*   **Sistema de Votación:** Los usuarios pueden votar por las fundaciones que desean apoyar, influyendo en metas de donación.
*   **Eventos:** Gestión completa de eventos (creación, listado y registro de asistencia).
*   **Transparencia:** Perfiles detallados de fundaciones con estados de verificación y actividad.
*   **Metas Globales:** Visualización del impacto colectivo mediante metas de donación mensuales.

## 🛠️ Stack Tecnológico
*   **Backend:** PHP 8.2 / Laravel 10.
*   **Frontend:** Blade Templates, Tailwind CSS, Alpine.js.
*   **Base de Datos:** MySQL.
*   **Infraestructura:** Docker & Docker Compose.

---

## 🐳 Despliegue con Docker (Recomendado)

### Requisitos previos
- Docker Desktop instalado y corriendo.
- Git.

### Pasos de instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/elingeyesdev/marketplace-productos-proveedores.git
   cd marketplace-productos-proveedores
   ```

2. **Copiar variables de entorno**
   ```bash
   cp .env.example .env
   ```
   *Nota: Asegúrate de que las credenciales de base de datos en `.env` coincidan con `docker-compose.yml` (DB_HOST=db, DB_USERNAME=root, etc).*

3. **Levantar los contenedores**
   ```bash
   docker-compose up -d --build
   ```

4. **Instalar dependencias y configurar clave (dentro del contenedor)**
   El `entrypoint.sh` debería manejar esto automáticamente, pero si es la primera vez, puedes ejecutar manualmente:
   ```bash
   docker-compose exec app composer install
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate --seed
   docker-compose exec app npm install
   docker-compose exec app npm run build
   ```

5. **Acceder a la aplicación**
   - Abre tu navegador en [http://localhost:8000](http://localhost:8000).

---

## 💻 Despliegue Local (Sin Docker)

### Requisitos previos
- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM

### Pasos de instalación

1. **Instalar dependencias de PHP**
   ```bash
   composer install
   ```

2. **Configurar entorno**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Edita el archivo `.env` con tus credenciales de base de datos local (DB_HOST=127.0.0.1).*

3. **Base de Datos**
   ```bash
   # Asegúrate de haber creado la base de datos (ej: 'marketplace_db') en tu MySQL
   php artisan migrate --seed
   ```

4. **Assets del Frontend**
   ```bash
   npm install
   npm run build
   ```

5. **Ejecutar servidor**
   ```bash
   php artisan serve
   ```
   - La aplicación estará disponible en [http://127.0.0.1:8000](http://127.0.0.1:8000).

## 📄 Licencia
[MIT license](https://opensource.org/licenses/MIT).

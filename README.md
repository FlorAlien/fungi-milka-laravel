# 🍄 Fungi Milka - E-commerce & Panel de Administración

Aplicación web desarrollada en **Laravel** para la comercialización de suplementos naturales a base de hongos adaptógenos y accesorios funcionales (*Mente y Enfoque*, *Salud Digestiva*, *Cuidado de la Piel*, *Packs Mixtos* y *Botellas y Accesorios*).

Proyecto desarrollado para la materia **Portales y Comercio Electrónicos** (Escuela Da Vinci) por **Rosario Florencia Urcullo**.

---

## 🚀 Funcionalidades principales

### 🛍️ Tienda (Área de Clientes)
* **Catálogo dinámico:** Listado de productos con filtros combinados por categoría, edición (*Normal* / *Limitada*) y rango de precios.
* **Detalle de producto:** Galería de imágenes con lupa interactiva, stock disponible y especificaciones técnicas.
* **Carrito de compras y Checkout:** Gestión de cantidades, cálculo de totales y generación de pedidos asociados al usuario autenticado.
* **Gestión de cuenta:** Registro e inicio de sesión de clientes, visualización de historial de pedidos, edición de datos personales y baja/desactivación de cuenta con confirmación mediante **SweetAlert2**.

### 🛠️ Panel de Administración (Backoffice)
* **Acceso diferenciado:** Inicio de sesión exclusivo para administradores y personal.
* **Dashboard:** Resumen general de actividad, métricas de pedidos y estado de la tienda.
* **CRUD de Productos y Categorías:** Creación, edición, listado, activación/pausa, marcado de productos destacados y eliminación con confirmaciones visuales.
* **Gestión de Usuarios y Pedidos:** Listado de clientes, visualización de compras por usuario, suspensión/reactivación de cuentas y seguimiento del estado de cada pedido.

---

## 🧰 Tecnologías utilizadas
* **Backend:** PHP 8+ / Laravel
* **Base de datos:** MySQL / MariaDB
* **Frontend:** Blade, HTML5, CSS3, Bootstrap 5, JavaScript
* **Librerías adicionales:** SweetAlert2, Font Awesome

---

## ⚙️ Requisitos previos e instalación

Para levantar este proyecto de forma local (usando XAMPP, Laragon o Herd), seguí estos pasos en orden:

### 1. Clonar el repositorio
```bash
git clone https://github.com/TU_USUARIO/TU_REPOSITORIO.git
cd TU_REPOSITORIO
```

### 2. Instalar dependencias de PHP
```bash
composer install
```

### 3. Configurar el entorno (`.env`)
El archivo `.env` no se incluye en el repositorio por seguridad. Creá una copia a partir del archivo de ejemplo y generá la clave de la aplicación:
```bash
cp .env.example .env
php artisan key:generate
```
Abrí el archivo `.env` y configurá los datos de tu base de datos local:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fungi_milka
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Ejecutar migraciones y seeders
Creá la base de datos vacía (`fungi_milka`) en phpMyAdmin y luego ejecutá:
```bash
php artisan migrate --seed
```

### 5. ⚠️ Consideración importante: Carpeta `storage` e imágenes
Laravel guarda las imágenes subidas en `storage/app/public`, pero para que sean accesibles desde el navegador mediante `asset('storage/...')` es **obligatorio** crear el enlace simbólico hacia `public/storage` (esta carpeta es ignorada por Git):
```bash
php artisan storage:link
```
> **Nota:** Si clonás el proyecto en una computadora nueva, recordá copiar también los archivos de respaldo de imágenes dentro de `storage/app/public/imagenes/` (como los avatares por defecto, fondos y fotos de productos precargados), ya que Git no versiona los archivos binarios subidos al storage.

### 6. Levantar el servidor local
```bash
php artisan serve
```
Ingresá desde tu navegador a `http://127.0.0.1:8000`.

---

## 🔑 Roles del sistema
* **Cliente:** Acceso a tienda, carrito, compras y edición/desactivación de perfil propio.
* **Administrador:** Acceso completo al panel `/admin` para gestionar productos, categorías, pedidos y estados de usuarios.
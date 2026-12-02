# City Farmac · Parcial 02

Catálogo persistente de City Farmac en Laravel 13. Las migraciones crean las tablas de categorías, marcas, productos y comentarios. El panel permite cargar, editar, activar o inactivar registros y moderar comentarios. El catálogo público lee los datos con Eloquent.

[Repositorio de City Farmac](https://github.com/shannon-echegaray-dv/Parcial02_Produccion_Web) · [Diagrama entidad-relación](docs/der-city-farmac.png)

## Requisitos

- PHP 8.3 o superior con `pdo_mysql`, `fileinfo` y las extensiones de Laravel.
- MySQL de Laragon.
- Composer 2, Node.js 22.12 o superior y npm.

## Instalación con Laragon

1. Seleccioná PHP 8.3 o superior en Laragon, abrí una terminal y verificá la versión con `php -v`.
2. Iniciá MySQL en Laragon y creá una base de datos vacía. Podés ejecutar este SQL en HeidiSQL u otro cliente.

   ```sql
   CREATE DATABASE IF NOT EXISTS city_farmac CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Desde la carpeta del proyecto, instalá las dependencias y prepará el entorno.

   ```powershell
   composer install
   php artisan key:generate
   ```

4. Ajustá `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env` para tu instalación.
5. Creá las tablas, cargá los datos de ejemplo y levantá la aplicación.

   ```powershell
   php artisan migrate --seed
   npm ci
   npm run build
   php artisan serve
   ```

El seeder crea tres perfiles de ejemplo (**Administrador**, **Catálogo** y **Moderador**) y una cuenta para cada uno. Todas usan la contraseña **`admin12345`** (definida en `database/seeders/AdministradorSeeder.php`).

| Cuenta | Perfil | Secciones del panel |
| --- | --- | --- |
| `admin@cityfarmac.com` | Administrador | todas |
| `catalogo@cityfarmac.com` | Catálogo | Productos, Categorías y Marcas |
| `moderador@cityfarmac.com` | Moderador | Comentarios |

Abrí [el sitio público](http://127.0.0.1:8000) o [el panel](http://127.0.0.1:8000/admin). Si la aplicación ocupa otro puerto, usá la dirección que muestra Artisan.

## Datos de ejemplo

`DatabaseSeeder` ejecuta `CatalogoSeeder`. Carga **20 productos**, **13 marcas**, **6 categorías principales**, **9 subcategorías** y **30 comentarios**. Conserva las imágenes, los nombres y los siete comentarios del template anterior. Incluye seis productos destacados, dos inactivos y comentarios aprobados y pendientes. Los comentarios de ejemplo se reparten entre seis correos ficticios con formato `nombre.apellido@gmail.com`. Si el catálogo ya tiene datos, el seeder no los sobrescribe.

## Sitio público

| Vista | URL | Nombre de ruta |
| --- | --- | --- |
| Inicio | `/` | `home` |
| Catálogo | `/productos` | `productos.index` |
| Detalle de producto | `/productos/{id}` | `productos.show` |
| Contacto | `/contacto` | `contacto` |
| Inicio de sesión | `/login` | `login` |
| Registro | `/registro` | `registro` |
| Cerrar sesión | `POST /salir` | `logout` |
| Página 404 | `/productos/999` u otra URL inexistente | `errors/404.blade.php` |

En el catálogo, `categoria`, `subcategoria`, `marca` y `orden` viajan como parámetros de consulta. Los valores de `orden` son `destacados`, `ranking`, `nombre-asc` y `nombre-desc`.

## Panel de administración

| Vista | URL | Nombre de ruta |
| --- | --- | --- |
| Inicio | `/admin` | `admin.dashboard` |
| Productos | `/admin/productos` | `admin.productos.index` |
| Nuevo producto | `/admin/productos/create` | `admin.productos.create` |
| Modificar producto | `/admin/productos/{id}/edit` | `admin.productos.edit` |
| Categorías y subcategorías | `/admin/categorias` | `admin.categorias.index` |
| Nueva categoría | `/admin/categorias/create` | `admin.categorias.create` |
| Modificar categoría | `/admin/categorias/{id}/edit` | `admin.categorias.edit` |
| Marcas | `/admin/marcas` | `admin.marcas.index` |
| Nueva marca | `/admin/marcas/create` | `admin.marcas.create` |
| Modificar marca | `/admin/marcas/{id}/edit` | `admin.marcas.edit` |
| Comentarios | `/admin/comentarios` | `admin.comentarios.index` |
| Usuarios | `/admin/usuarios` | `admin.usuarios.index` |
| Nuevo usuario | `/admin/usuarios/create` | `admin.usuarios.create` |
| Modificar usuario | `/admin/usuarios/{id}/edit` | `admin.usuarios.edit` |
| Perfiles | `/admin/perfiles` | `admin.perfiles.index` |
| Nuevo perfil | `/admin/perfiles/create` | `admin.perfiles.create` |
| Modificar perfil | `/admin/perfiles/{id}/edit` | `admin.perfiles.edit` |
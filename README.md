# City Farmac · Parcial 02

Migración del catálogo y el panel del Parcial 01 a Laravel 13. Las vistas están hechas con Blade y los datos de ejemplo se concentran en `config/catalogo.php`. Los formularios muestran avisos de simulación. La persistencia y la autenticación quedan para las próximas entregas.

[Repositorio de City Farmac](https://github.com/shannon-echegaray-dv/Parcial01_Produccion_Web)

## Requisitos

- PHP 8.3 o superior con las extensiones requeridas por Laravel.
- Composer 2.
- Node.js 22.12 o superior y npm.

## Instalación en Windows

Abrí una terminal en la carpeta del proyecto. Si usás Laragon, seleccioná PHP 8.3 o superior y comprobalo con `php -v`.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm ci
npm run build
php artisan serve
```

Abrí [el sitio público](http://localhost:8000) o [el panel de administración](http://localhost:8000/admin). La aplicación usa sesiones en archivos para los mensajes de los formularios.

Para editar Blade, CSS o JavaScript durante el desarrollo, podés ejecutar `composer run dev` después de instalar las dependencias. Si configurás un servidor web propio, apuntá la raíz del sitio a `public/` y ajustá `APP_URL` en `.env`.

## Sitio público

| Vista | URL | Nombre de ruta |
| --- | --- | --- |
| Inicio | `/` | `home` |
| Catálogo | `/productos` | `productos.index` |
| Detalle de producto | `/productos/{id}` | `productos.show` |
| Contacto | `/contacto` | `contacto` |
| Inicio de sesión | `/login` | `login` |
| Registro | `/registro` | `registro` |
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

En categorías, el parámetro `padre` permite ver sus subcategorías. En comentarios, `producto` filtra por ID y `estado` permite elegir `activos` o `inactivos`. Para consultar las rutas de envío y de cambio de estado, ejecutá `php artisan route:list`.

## Estructura

- `app/Http/Controllers/` prepara los datos y recibe los formularios.
- `config/catalogo.php` contiene los datos de ejemplo. `app/Support/Catalogo.php` los consulta como colecciones.
- `resources/views/` contiene las vistas, layouts y componentes Blade.
- `resources/css/` y `resources/js/` contienen los archivos fuente que compila Vite.
- `public/img/` contiene las imágenes del catálogo.

## Pruebas

Ejecutá `php artisan test` después de compilar los recursos para comprobar las rutas, los filtros, los formularios y la página 404.

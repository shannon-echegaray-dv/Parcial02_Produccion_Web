# City Farmac · Parcial 02

Migración del catálogo del Parcial 01 a Laravel 13. Las vistas están hechas con Blade y los datos de ejemplo se concentran en `config/catalogo.php`. Los formularios muestran avisos de simulación. La persistencia y la autenticación quedan para las próximas entregas.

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

Abrí [el sitio público](http://localhost:8000). La aplicación usa sesiones en archivos para los mensajes de los formularios.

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

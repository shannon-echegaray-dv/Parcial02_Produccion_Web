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
   Copy-Item .env.example .env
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

El seeder crea tres perfiles de ejemplo (**Administrador**, **Catálogo** y **Moderador**) y una cuenta para cada uno. Todas usan la contraseña **`admin12345`** (definida en `database/seeders/AdministradorSeeder.php`); cambiala antes de publicar el sitio.

| Cuenta | Perfil | Secciones del panel |
| --- | --- | --- |
| `admin@cityfarmac.com` | Administrador | todas |
| `catalogo@cityfarmac.com` | Catálogo | Productos, Categorías y Marcas |
| `moderador@cityfarmac.com` | Moderador | Comentarios |

Para crear otro administrador con una contraseña propia, usá `php artisan usuarios:crear-admin correo@ejemplo.com`.

Abrí [el sitio público](http://127.0.0.1:8000) o [el panel](http://127.0.0.1:8000/admin). Si la aplicación ocupa otro puerto, usá la dirección que muestra Artisan.

Para editar Blade, CSS o JavaScript durante el desarrollo, ejecutá `composer run dev` después de instalar las dependencias. Si configurás Apache, apuntá la raíz del sitio a `public/`.

## Datos de ejemplo

`DatabaseSeeder` ejecuta `CatalogoSeeder`. Carga **20 productos**, **13 marcas**, **6 categorías principales**, **9 subcategorías** y **30 comentarios**. Conserva las imágenes, los nombres y los siete comentarios del template anterior. Incluye seis productos destacados, dos inactivos y comentarios aprobados y pendientes. Los comentarios de ejemplo se reparten entre seis correos ficticios con formato `nombre.apellido@gmail.com`. Si el catálogo ya tiene datos, el seeder no los sobrescribe.

## Reglas del catálogo

- Los productos, marcas y categorías se activan o inactivan mediante una baja lógica.
- El sitio público muestra los productos activos con marca y categoría activas. Si la categoría tiene padre, el padre también debe estar activo.
- El inicio elige hasta seis productos al azar entre los destacados y los diez mejor ranqueados que estén visibles.
- El detalle calcula el promedio usando los comentarios aprobados. Al cambiar su aprobación desde el panel, se actualizan el listado público y el promedio.
- El panel acepta imágenes JPG, PNG o WebP de hasta 2 MB. Las imágenes nuevas se guardan en `storage/app/public/productos` y se sirven mediante una ruta de Laravel.
- El envío público del formulario de contacto funciona en modo demostración.

## Usuarios, perfiles y comentarios

El registro público crea cuentas sin perfil: pueden comentar, pero no entran al panel. Quien tiene un perfil activo con al menos una sección inicia sesión desde `/login` y accede a `/admin`. El comando `usuarios:crear-admin` pide la contraseña en la terminal, guarda su hash y asigna el perfil Administrador. Desde Usuarios, un administrador gestiona cuentas y les asigna un perfil.

Los comentarios son públicos: el formulario del detalle pide email, comentario y valoración de 1 a 5, y guarda el email (en minúsculas), la IP y `aprobado = false`. Quedan en la cola de moderación y se publican al ser aprobados; en el sitio se muestra el email parcialmente oculto. El envío está limitado a 5 por minuto por IP. Si venís de una versión anterior con `usuario_id`, ejecutá `php artisan migrate:fresh --seed`.

Los perfiles son persistentes (tabla `perfiles`; las secciones del panel están en la tabla `secciones` y se relacionan con muchos a muchos mediante `perfil_seccion`). Las secciones se cargan con la migración desde `config/panel.php`; si agregás una sección nueva al panel, creá una migración que la inserte y se administran desde el panel: alta, modificación y activar/inactivar. Cada usuario tiene un `perfil_id` opcional. El menú, el inicio y las rutas del panel muestran y permiten solo las secciones del perfil; una sección no permitida redirige al inicio del panel con un aviso, y un perfil inactivo quita el acceso a sus usuarios. Para no quedarse sin acceso, nadie puede cambiar su propio perfil, inactivar su cuenta o su perfil, ni quitarle a su perfil la sección Perfiles.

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

En categorías, el parámetro `padre` permite ver sus subcategorías. En comentarios, `producto` filtra por ID y `estado` permite elegir `activos` o `inactivos`. Para consultar las rutas de envío y de cambio de estado, ejecutá `php artisan route:list`.

## Pruebas

Con las dependencias instaladas, ejecutá `php artisan test`. Las pruebas usan SQLite en memoria y comprueban el seeder, la persistencia del ABM, el manejo de imágenes, la moderación, los filtros, las reglas de visibilidad y los permisos por perfil.

Las pruebas necesitan `pdo_sqlite` y `gd` en PHP.

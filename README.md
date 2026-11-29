# GyM mSL

Sitio web público de **GyM mSL**, un gimnasio de barrio en Huancayo (Perú), construido con **Laravel 13** y **Blade**.

El sitio existe para que una persona decida en pocas pantallas si el gimnasio encaja con su presupuesto y su semana, y dé el paso de reservar una clase de prueba gratis. En segundo lugar, resuelve consultas de socios actuales: horarios, tarifas y contacto. El canal de reserva y contacto es **WhatsApp**; no hay carrito, pagos ni cuentas de usuario.

![Página de inicio de GyM mSL: propuesta de valor, tarifario y enlace de WhatsApp](public/images/screenshot-home.png)

## Stack

- **PHP 8.4** y **Laravel 13**
- **Blade** para las vistas, con **Tailwind CSS 4** y **Vite 8**
- **spatie/laravel-sitemap** para generar `sitemap.xml`
- **PHPUnit 12** para las pruebas
- Entorno portable de PHP y Composer en `.runtime/` (ver más abajo)

## Páginas

| Ruta | Contenido |
| --- | --- |
| `/` | Inicio |
| `/clases` | Clases grupales y musculación |
| `/horario` | Horarios de atención y clases |
| `/tarifas` | Precios y planes |
| `/instalaciones` | Instalaciones del gimnasio |
| `/equipo` | Entrenadores |
| `/nosotros` | Historia y propuesta del gimnasio |
| `/prueba-gratis` | Reserva de clase de prueba |
| `/contacto` | Datos de contacto y WhatsApp |
| `/faq` | Preguntas frecuentes |

Además expone `/sitemap.xml` y `/robots.txt` para SEO.

## Requisitos

- PHP 8.4 con las extensiones habituales de Laravel
- Composer 2
- Node.js 20+ y npm

Si no quieres instalar PHP ni Composer en el sistema, usa el entorno portable incluido en `.runtime/`.

## Puesta en marcha

```sh
# 1. Dependencias de PHP y JavaScript
composer install
npm install

# 2. Configuración local
cp .env.example .env
php artisan key:generate

# 3. Base de datos SQLite (vacía; el contenido vive en config/ y las vistas)
touch database/database.sqlite
php artisan migrate

# 4. Desarrollo: servidor, Vite y logs en paralelo
composer run dev
```

También puedes levantar las piezas por separado:

```sh
php artisan serve
npm run dev
```

Si usas el entorno portable:

```sh
.runtime/bin/composer install
.runtime/bin/php artisan serve
# o export PATH="$PWD/.runtime/bin:$PATH" para usar php/composer/artisan directamente
```

Para producción, compila los assets con `npm run build`.

## Pruebas

```sh
composer test        # limpia la config y ejecuta la suite
php artisan test --compact
```

Cubren páginas, layout, SEO, sitemap, cabeceras de seguridad y ausencia de datos de negocio inventados.

## Datos del negocio

El sitio no guarda contenido en base de datos. Los datos editables están en:

- `config/gym.php`: nombre, dirección, WhatsApp, horarios, tarifas y textos de contacto.
- `config/seo.php`: títulos, descripciones, Open Graph y datos estructurados.
- `.env` → `APP_NAME`, `APP_URL`.

Los datos actuales son **marcadores de posición**: no se deben presentar como información real del negocio hasta reemplazarlos.

## Documentación interna

- `PRODUCT.md`: usuarios, propósito, alcance y principios del producto.
- `DESIGN.md`: sistema de diseño, tipografía, color y componentes.
- `AGENTS.md`: convenciones de trabajo para agentes de código.

## Licencia

Código bajo licencia [MIT](https://opensource.org/licenses/MIT).

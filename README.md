# Mi Hotel · Demo

Sistema de gestión hotelera en Laravel: reservas, check-in / check-out, habitaciones por piso, huéspedes, caja, pagos y reportes en PDF/Excel. Multiusuario con roles de administrador y recepción.

Demo público: `http://TU-VPS:8080` (reemplazar con la URL real del VPS).

## Cuentas de prueba

Clave para todas: `hotel123`

| Usuario      | Nombre  | Rol           |
|--------------|---------|---------------|
| `admin`      | Sofía   | administradora |
| `supervisor` | Diego   | administrador |
| `recepcion`  | Luis    | recepción     |
| `maria`      | María   | recepción     |
| `noche`      | Carlos  | recepción (turno noche) |

Modo demo: ningún usuario puede eliminar registros. Crear, editar, reservar, cobrar y reportar sí funcionan.

## Características

- Tablero con ocupación, llegadas/salidas del día y estado del hotel.
- Reservas: crear (una o varias habitaciones), editar, check-in, check-out, cancelar.
- Check-in rápido con o sin cliente registrado, cobro de anticipo y QR.
- Habitaciones por piso con mapa de estado (libre, reservada, ocupada, limpieza, mantención).
- Huéspedes con búsqueda por documento o nombre.
- Caja: apertura, cierre, ingresos/egresos y reporte mensual en PDF/Excel.
- Pagos con comprobante y PDF, enlazados a la caja.
- Reportes general, de ocupación y de ingresos (PDF/Excel).
- Copias de seguridad: crear, descargar y restaurar `.sql`.
- Usuarios y roles (solo administradores).

## Tecnologías

Laravel 13 · PHP 8.3 · SQLite / MySQL · Tailwind CSS · DomPDF · Docker.

## Inicio rápido con Docker (recomendado)

```bash
cp .env.example .env
docker compose up --build
```

Abrir `http://localhost:8080`. La base SQLite y los datos demo se crean solos al primer arranque.

## Instalación local sin Docker

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Para MySQL, editar `.env` con los datos de conexión y correr `php artisan migrate --seed`.

## Variables del demo (`.env`)

```
DEMO_WHATSAPP=59163668487
DEMO_MARCA="Mi Hotel · Demo"
DEMO_BLOQUEAR_ELIMINAR=true
DEMO_SEED=true
```

Con `DEMO_BLOQUEAR_ELIMINAR=false` se habilita el flujo normal (las rutas de borrado deben existir). Para reiniciar los datos del demo público:

```bash
php artisan demo:reset --force
```

## Estructura

```
app/Http/Controllers  → Auth, Dashboard, Reserva, Habitacion, Huesped, Caja, Pago, Reporte, Respaldo, Usuario
app/Models            → Usuario, Reserva, Habitacion, Huesped, Caja, Pago, Piso...
resources/views       → tablero, reservas, habitaciones, cajas, pagos, reportes, respaldos
routes/web.php        → rutas (sin DELETE en modo demo)
database/seeders      → 5 usuarios + habitaciones, huéspedes y reservas de ejemplo
```

## Licencia

MIT (ver `LICENSE`). Uso libre, incluso comercial. Sin garantía.

## ¿Quieres uno para tu negocio?

Hacemos sistemas a medida: hoteles, restaurantes, tiendas, clínicas, colegios, gimnasios y más. Te lo entregamos con tu marca, tus datos y capacitación.

**WhatsApp +591 63668487** — https://wa.me/59163668487?text=Hola%2C%20vi%20el%20demo%20de%20Mi%20Hotel%20y%20me%20gust%C3%B3.

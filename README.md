# Renta Cars · Sistema web de arriendo de vehículos

[![Pruebas](https://github.com/Paul-Arteaga/proyecto_grado/actions/workflows/tests.yml/badge.svg)](https://github.com/Paul-Arteaga/proyecto_grado/actions/workflows/tests.yml)
![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind-CSS-06B6D4?logo=tailwindcss&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-compose-2496ED?logo=docker&logoColor=white)

**ES** · Sistema web para una empresa de arriendo de autos: flota y disponibilidad, reservas con aprobación, pagos por QR, contratos, devoluciones, mantenimiento, accesorios, clientes, roles y permisos. Es mi **proyecto de grado de Ingeniería de Sistemas**.

**EN** · Web system for a car rental company: fleet and availability, reservations with approval, QR payments, contracts, returns, maintenance, add-ons, customers, roles and permissions. It is my **Systems Engineering degree project**.

<p align="center"><img src="docs/capturas/03-disponibilidad-flota.png" width="85%" alt="Disponibilidad de la flota"></p>

---

## Español

### El problema
La empresa llevaba reservas, contratos, pagos y disponibilidad a mano. Eso causaba información perdida, demoras para responder a clientes y poco control de la flota. Este sistema junta todo en un solo lugar.

### Qué hace
| Módulo | Qué permite |
|---|---|
| **Disponibilidad** | Buscar autos por fechas, categoría y transmisión; bloquear un auto o mandarlo a mantenimiento |
| **Reservas** | El cliente solicita, el personal aprueba o rechaza; bloqueo temporal mientras se completa la reserva para que nadie tome el mismo auto |
| **Pagos** | Pago por QR configurable (vehículo y accesorios) y carga del comprobante |
| **Documentos** | Carnet y licencia (anverso y reverso) con fecha de vencimiento |
| **Contratos** | Contrato PDF/Word que el cliente acepta antes de reservar |
| **Devoluciones** | Registro de kilometraje de retorno, estado del vehículo y de los accesorios |
| **Mantenimiento** | Control por kilometraje, checklist y cierre del mantenimiento |
| **Accesorios** | GPS, silla de bebé, conductor adicional, con stock |
| **Notificaciones** | Avisos de cambios de estado de cada reserva |
| **Usuarios y roles** | Administrador, recepcionista, área de mantenimiento y cliente, con permisos por módulo |

### Reglas de negocio
- Un auto no se puede reservar dos veces en fechas que se cruzan.
- Un auto en mantenimiento o bloqueado no aparece disponible.
- Mientras un cliente completa su reserva, el auto queda bloqueado por unos minutos.
- Solo el administrador configura pagos, contratos y roles.

### Tecnología
Laravel 12 (PHP 8.2+), Eloquent, Blade, Tailwind CSS, MySQL 8 (SQLite para desarrollo y pruebas), Docker Compose con Nginx y PHP-FPM, PHPUnit. Diseño con metodología ICONIX (UML) y arquitectura MVC.

### Probarlo en tu computador
Necesitas PHP 8.2+ y Composer.
```bash
git clone https://github.com/Paul-Arteaga/proyecto_grado.git
cd proyecto_grado
composer install
cp .env.example .env          # usa SQLite por defecto
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan db:seed --class=DemoSeeder   # flota, reservas y devoluciones de ejemplo
php artisan storage:link
php artisan serve
```
Abre http://127.0.0.1:8000 y entra con:

| Usuario | Contraseña | Rol |
|---|---|---|
| `admin` | `admin123` | Administrador |
| `recepcionista` | `123456` | Recepcionista |
| `mantenimiento` | `123456` | Área de mantenimiento |
| `usuario1` | `123456` | Cliente |

**Con Docker (MySQL):** `docker compose up -d --build` y abre http://localhost:8081 (cambia `DB_CONNECTION=mysql` y los datos de MySQL en `.env`).

### Pruebas
```bash
php artisan test
```
Revisan el login, que las rutas privadas pidan sesión y que cada módulo cargue con datos. Corren solas en GitHub Actions en cada cambio.

### Capturas
| | |
|---|---|
| ![Login](docs/capturas/01-inicio-login.png) Inicio y login | ![Panel](docs/capturas/02-panel.png) Panel y ofertas |
| ![Reservas](docs/capturas/04-reservas.png) Reservas | ![Devoluciones](docs/capturas/05-devoluciones.png) Devoluciones |
| ![Mantenimiento](docs/capturas/06-mantenimiento.png) Mantenimiento | ![Accesorios](docs/capturas/09-accesorios.png) Accesorios |
| ![Roles](docs/capturas/11-roles.png) Roles y permisos | ![Pagos](docs/capturas/13-pagos.png) Configuración de pagos |

Las imágenes de autos y los datos son de ejemplo.

---

## English

### What it does
- **Availability:** search cars by dates, category and transmission; block a car or send it to maintenance.
- **Reservations:** the customer requests, staff approve or reject; a temporary hold keeps two people from booking the same car.
- **Payments:** configurable QR payment and upload of the receipt. **Documents:** ID and driver's license with expiry date.
- **Contracts, returns and maintenance:** contract the customer accepts, return check-in with mileage and condition, mileage-based maintenance with a checklist.
- **Add-ons, notifications, users and roles:** admin, front desk, maintenance and customer, with permissions per module.

### Stack
Laravel 12 (PHP 8.2+), Blade, Tailwind CSS, MySQL 8 (SQLite for development and tests), Docker Compose (Nginx + PHP-FPM), PHPUnit. Designed with ICONIX (UML) and MVC.

### Run it
```bash
composer install && cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan db:seed --class=DemoSeeder && php artisan storage:link && php artisan serve
```
Log in at http://127.0.0.1:8000 with `admin` / `admin123`. Run the tests with `php artisan test`.

---

**Autor / Author:** Paul Arteaga · Ingeniería de Sistemas

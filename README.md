# Clases de Habilidades

Aplicación web desarrollada en **Laravel 13** para reservar clases de habilidades: cocina, fotografía, programación, carpintería, primeros auxilios y más.

Los usuarios pueden registrarse, explorar actividades por ubicación, hacer reservas y consultar su historial. Incluye una **API REST** para gestionar el calendario de citas y un **panel de administrador** para gestionar actividades, horarios y reservas.

---

## Instrucciones de instalación

### Requisitos

- PHP 8.3+
- Composer
- Node.js y npm
- MySQL (XAMPP recomendado)
- Extensión PHP `pdo_mysql` habilitada

### Pasos

1. **Clonar o descargar** el proyecto e ingresar a la carpeta:

```bash
cd clases-habilidades
```

2. **Instalar dependencias:**

```bash
composer install
npm install
```

3. **Configurar el entorno:**

```bash
copy .env.example .env
php artisan key:generate
```

4. **Crear la base de datos** en MySQL (phpMyAdmin o consola):

```sql
CREATE DATABASE clases_habilidades;
```

5. **Editar el archivo `.env`** con tus datos de MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clases_habilidades
DB_USERNAME=root
DB_PASSWORD=
```

> En XAMPP, `DB_PASSWORD` suele ir vacío.

6. **Ejecutar migraciones y datos de prueba:**

```bash
php artisan migrate:fresh --seed
npm run build
```

7. **Iniciar el servidor:**

```bash
php artisan serve
```

8. Abrir en el navegador: **http://127.0.0.1:8000**

> Asegúrate de tener **MySQL encendido** en XAMPP antes de iniciar la aplicación.

### Usuarios de prueba

| Email | Contraseña | Rol |
|-------|------------|-----|
| admin@clases.com | password | Administrador |
| demo@clases.com | password | Usuario |
| maria@clases.com | password | Usuario |

---

## Descripción general del proyecto

### Módulo de usuarios
- Registro e inicio de sesión
- **Mis reservas** (`/mis-reservas`): consultar, modificar y cancelar reservas pendientes
- **Historial** (`/historial`): ver citas realizadas y canceladas

### Módulo de actividades
- Listado de clases en `/actividades`
- Filtro por estado y ciudad
- Detalle con descripción, duración, costo, lugar y horarios disponibles

### Módulo de calendario (API)
- Crear, modificar, eliminar y reprogramar citas
- Consultar reservas por usuario o por actividad
- Horarios definidos con cupos disponibles

### Panel de administrador
- URL: `/admin` (requiere iniciar sesión como admin)
- Gestión de actividades, horarios, reservas y usuarios

---

## Rutas principales del API

**Base URL:** `http://127.0.0.1:8000/api/v1`

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/schedules` | Listar horarios disponibles |
| GET | `/schedules?activity_id=1` | Horarios de una actividad |
| GET | `/schedules/{id}` | Detalle de un horario |
| GET | `/reservations` | Listar reservas |
| GET | `/reservations?user_id=1` | Reservas por usuario |
| GET | `/reservations?activity_id=1` | Reservas por actividad |
| GET | `/reservations/{id}` | Detalle de una reserva |
| POST | `/reservations` | Crear cita |
| PUT | `/reservations/{id}` | Modificar cita |
| PATCH | `/reservations/{id}/reschedule` | Reprogramar fecha/hora |
| DELETE | `/reservations/{id}` | Cancelar cita |

---

## Cómo probar el API (Postman)

### Preparación

1. Inicia el servidor: `php artisan serve`
2. Importa en Postman:
   - Colección: `postman/Clases-de-Habilidades-API.postman_collection.json`
   - Entorno (opcional): `postman/Clases-de-Habilidades.postman_environment.json`
3. Selecciona el entorno **"Clases de Habilidades — Local"** en la esquina superior derecha de Postman.

### Datos de prueba (después del seeder)

En lugar de memorizar IDs sueltos, la colección usa **variables con nombre**:

| Variable | Valor | Qué representa |
|----------|-------|----------------|
| `user_demo_id` | 2 | Usuario Demo — demo@clases.com |
| `activity_cocina_id` | 1 | Cocina Básica Mexicana |
| `schedule_vespertino_id` | 2 | Horario 17:00 de Cocina |
| `schedule_reprogramar_id` | 3 | Otro horario de Cocina (para reprogramar) |
| `reservation_id` | *(automático)* | Se llena al crear una reserva |

### Orden de pruebas (sigue las carpetas de la colección)

| Paso | Petición | Qué hace |
|------|----------|----------|
| 0 | Horarios de Cocina Básica Mexicana | Ver horarios disponibles y sus fechas |
| 1 | Crear cita para Usuario Demo en Cocina | Reserva demo@clases.com en Cocina → guarda `reservation_id` |
| 2 | Modificar notas de la reserva | Cambia las notas de esa reserva |
| 2 | Reprogramar a otro horario | Mueve la cita a otro horario de la misma actividad |
| 2 | Consultar reservas de Usuario Demo | `GET ?user_id=2` — reservas de demo@clases.com |
| 2 | Consultar reservas de Cocina Básica | `GET ?activity_id=1` — reservas de Cocina |
| 3 | Cancelar la reserva creada | Elimina/cancela la reserva del paso 1 |

### Ejemplo: crear reserva (con contexto)

**POST** `/api/v1/reservations`

Reserva al **Usuario Demo** en **Cocina Básica Mexicana**, horario vespertino:

```json
{
  "user_id": 2,
  "activity_id": 1,
  "schedule_id": 2,
  "notes": "Reserva de Usuario Demo en Cocina Básica Mexicana"
}
```

| Campo | Valor | Significado |
|-------|-------|-------------|
| user_id | 2 | demo@clases.com |
| activity_id | 1 | Cocina Básica Mexicana |
| schedule_id | 2 | Horario 05/08 17:00 (aprox., según seeder) |

> Tras crear la reserva, Postman guarda el `id` devuelto en `reservation_id` para usarlo en modificar, reprogramar y cancelar.

> Headers en POST, PUT y PATCH: `Content-Type: application/json` y `Accept: application/json`

---

## Pruebas manuales del API (Postman)

Estas peticiones se pueden crear **a mano** en Postman (botón **New → HTTP Request**) sin usar la colección importada. Sirven para demostrar el funcionamiento del API paso a paso.

**Antes de empezar:** ejecuta `php artisan serve` y confirma que corriste `php artisan migrate:fresh --seed`.

### Referencia de datos de prueba

| ID | Nombre / descripción |
|----|----------------------|
| 2 | Usuario Demo — demo@clases.com |
| 1 | Actividad — Cocina Básica Mexicana |
| 2 | Horario vespertino de Cocina (17:00) |
| 3 | Otro horario de Cocina (para reprogramar) |

> Después de la **Prueba 1**, anota el `id` de la reserva creada en la respuesta JSON. Úsalo en las pruebas 2, 3 y 6 (en los ejemplos se usa `4`).

---

### Prueba 1 — Crear nueva cita

| **Método** | `POST` |
| **URL** | `http://127.0.0.1:8000/api/v1/reservations` |
| **Headers** | `Content-Type: application/json` · `Accept: application/json` |

**Body (raw → JSON):**

```json
{
  "user_id": 2,
  "activity_id": 1,
  "schedule_id": 2,
  "notes": "Reserva manual — Usuario Demo en Cocina Básica Mexicana"
}
```

**Respuesta esperada:** `201 Created`

**Qué significa cada campo:**

| Campo | Valor | Descripción |
|-------|-------|-------------|
| user_id | 2 | Usuario Demo (demo@clases.com) |
| activity_id | 1 | Clase de Cocina Básica Mexicana |
| schedule_id | 2 | Horario vespertino disponible de esa actividad |
| notes | texto libre | Comentario opcional de la reserva |

---

### Prueba 2 — Modificar cita

| **Método** | `PUT` |
| **URL** | `http://127.0.0.1:8000/api/v1/reservations/4` |
| **Headers** | `Content-Type: application/json` · `Accept: application/json` |

*(Cambia `4` por el `id` que obtuviste en la Prueba 1.)*

**Body (raw → JSON):**

```json
{
  "notes": "Notas actualizadas manualmente desde Postman"
}
```

**Respuesta esperada:** `200 OK` con la reserva actualizada.

---

### Prueba 3 — Reprogramar fecha/hora

| **Método** | `PATCH` |
| **URL** | `http://127.0.0.1:8000/api/v1/reservations/4/reschedule` |
| **Headers** | `Content-Type: application/json` · `Accept: application/json` |

*(Cambia `4` por el `id` de tu reserva.)*

**Body (raw → JSON):**

```json
{
  "schedule_id": 3
}
```

**Respuesta esperada:** `200 OK` con el nuevo horario asignado.

| Campo | Valor | Descripción |
|-------|-------|-------------|
| schedule_id | 3 | Nuevo horario de la **misma actividad** (Cocina Básica Mexicana) |

---

### Prueba 4 — Consultar citas por usuario

| **Método** | `GET` |
| **URL** | `http://127.0.0.1:8000/api/v1/reservations?user_id=2` |
| **Headers** | `Accept: application/json` |

**Respuesta esperada:** `200 OK` con un arreglo de reservas del Usuario Demo (demo@clases.com).

---

### Prueba 5 — Consultar citas por actividad

| **Método** | `GET` |
| **URL** | `http://127.0.0.1:8000/api/v1/reservations?activity_id=1` |
| **Headers** | `Accept: application/json` |

**Respuesta esperada:** `200 OK` con un arreglo de reservas de **Cocina Básica Mexicana**.

---

### Prueba 6 — Eliminar / cancelar cita

| **Método** | `DELETE` |
| **URL** | `http://127.0.0.1:8000/api/v1/reservations/4` |
| **Headers** | `Accept: application/json` |

*(Cambia `4` por el `id` de tu reserva.)*

**Respuesta esperada:** `200 OK` con `"status": "cancelled"`.

---

### Prueba opcional — Consultar horarios disponibles

| **Método** | `GET` |
| **URL** | `http://127.0.0.1:8000/api/v1/schedules?activity_id=1` |
| **Headers** | `Accept: application/json` |

**Respuesta esperada:** `200 OK` con la lista de horarios futuros de Cocina Básica Mexicana, incluyendo fecha, hora y cupos.

---

### Orden sugerido para la demostración

```
1. GET  horarios disponibles     (opcional, para ver qué se puede reservar)
2. POST crear cita               → anotar el id de la reserva
3. PUT  modificar notas
4. PATCH reprogramar horario
5. GET  consultar por usuario
6. GET  consultar por actividad
7. DELETE cancelar cita
```

### Capturas para entrega

Para cada prueba, tomar captura de pantalla mostrando: método, URL completa, body (si aplica), código de respuesta y JSON devuelto.

---

## Rutas web principales

| URL | Descripción |
|-----|-------------|
| `/actividades` | Listado de clases |
| `/actividades/{id}` | Detalle de una clase |
| `/mis-reservas` | Reservas del usuario |
| `/historial` | Historial de citas |
| `/admin` | Panel de administrador |
| `/login` | Inicio de sesión |
| `/register` | Registro |

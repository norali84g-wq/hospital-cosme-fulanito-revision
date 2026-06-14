# Hospital Cosme Fulanito

Sistema de gestión hospitalaria interna desarrollado como proyecto integrador.

## Tecnologías

- PHP 8.0.30
- CodeIgniter 3.1.13
- MariaDB
- Bootstrap 5.3
- HeidiSQL

## Sedes

| Sede | Dirección | Tipo |
|------|-----------|------|
| La Plata | Av. 51 N° 1120 | Central |
| Quilmes | Av. Mitre 842 | Sucursal |
| Berazategui | Calle 14 N° 3020 | Sucursal |

## Instalación

1. Clonar el repositorio en `C:/xampp/htdocs/`
2. Copiar `application/config/database.example.php` a `application/config/database.php`
3. Completar los datos de conexión en `database.php`
4. Crear la base de datos en HeidiSQL
5. Acceder a `http://localhost/hospital_cosme_fulanito/index.php`

## Base de datos

Crear una base de datos llamada `hospital_cosme_fulanito` en MariaDB con cotejamiento `utf8_general_ci`.

## Usuarios de prueba

| Rol | Email | Contraseña |
|-----|-------|------------|
| Administrador | admin@hospital.com | Admin1234 |
| Recepción | recepcion@hospital.com | Recep1234 |
| Médico | medico@hospital.com | Medic1234 |
| Enfermería | enfermeria@hospital.com | Enfer1234 |

## Estructura del proyecto
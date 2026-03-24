# Provedatos - Empleados

php
Laravel con boostrap por link

##  Requisitos

- PHP 8.2 
- Composer 2
- MySQL 
- Node.js 18+ y npm

## 3) Instalar dependencias
Tener ejecutando XAMPP: apache y mysql.
```bash
composer install
```

## 4) Configurar variables de entorno

En el archivo `.env.example` y luego editar su nombre p[or .env



## 5) Crear base de datos y migrar

Primero crear la base `provedatos` en MySQL.
Ejecutar migraciones:

```bash
php artisan migrate:fresh --seed
```


## 6) Ejecutar proyecto

Servidor Laravel:

```bash
php artisan serve
```

- http://127.0.0.1:8000

## 7) Rutas principales del modulo

- Listado de empleados: `http://127.0.0.1:8000/empleados`
- Crear empleado: `http://127.0.0.1:8000/empleados/create`
- Reporte: `http://127.0.0.1:8000/reporte`

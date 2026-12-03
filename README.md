# 🌿 Armonía Spa - Sistema de Gestión de Turnos

**Estudiante:** [Suarez baltasar]
**Proyecto:** Sistema de Turnos para un Spa en Laravel (Recuperatorio TPN2)  
**Video Demo:** [https://drive.google.com/file/d/1KpgLoALBJJO1zACOciUsQuN6mA-CkQ3T/view?usp=sharing]

---

## 📋 Descripción del Proyecto

Aplicación web desarrollada en Laravel bajo el patrón **MVC** para la gestión de reservas de un spa urbano. Cuenta con una sección pública informativa (Inicio, Carta de Servicios y Contacto) y un módulo de gestión de turnos que permite agendar reservas vinculando múltiples tratamientos, visualizar el listado ordenado por fecha y hora, y cancelar turnos existentes.

---

## 🚀 Instalación y Ejecución

1. Clonar el repositorio e ingresar a la carpeta del proyecto:
   ```bash
 [https://github.com/baltasarsuarez-cmyk/armonia-spa-laravel.git]
   cd sparecuperacion

   Instalar dependencias de PHP:

Bash
composer install
Copiar el archivo de entorno y generar la clave de aplicación:

Bash
cp .env.example .env
php artisan key:generate
Asegurarse de tener configurada la conexión SQLite en .env (DB_CONNECTION=sqlite) y ejecutar migraciones junto con los seeders:

Bash
php artisan migrate:fresh --seed
Iniciar el servidor local de desarrollo:

Bash
php artisan serve
Acceder desde el navegador a http://127.0.0.1:8000.

## 🛣️ Listado de Rutas

| Método | URL | Nombre de Ruta | Controlador y Método | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `paginas.inicio` | `PaginaController@inicio` | Página de bienvenida del spa |
| `GET` | `/servicios` | `paginas.servicios` | `PaginaController@servicios` | Catálogo completo de servicios |
| `GET` | `/contacto` | `paginas.contacto` | `PaginaController@contacto` | Dirección, horarios y teléfono |
| `GET` | `/turnos` | `turnos.index` | `TurnoController@index` | Listado de turnos agendados |
| `GET` | `/turnos/create` | `turnos.create` | `TurnoController@create` | Formulario de reserva de turno |
| `POST` | `/turnos` | `turnos.store` | `TurnoController@store` | Validación y guardado de turno |
| `DELETE` | `/turnos/{turno}` | `turnos.destroy` | `TurnoController@destroy` | Cancelación de un turno |



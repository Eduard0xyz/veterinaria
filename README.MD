# Sistema de Gestión de Clínica Veterinaria

Proyecto del curso Lenguaje de Programación III de la Universidad de Huánuco. Es una aplicacion web en Laravel con MySQL para manejar propietarios, mascotas y turnos.

## Que se necesita

- PHP 8.3 o mas
- Composer
- Node.js y npm
- MySQL (se uso Laragon)

## Como instalarlo

1. Clonar el repositorio y entrar a la carpeta
2. Instalar dependencias
   composer install
   npm install
3. Copiar el .env y generar la clave
   copy .env.example .env
   php artisan key:generate
4. Crear en MySQL la base de datos `veterinaria`
5. Crear las tablas y los usuarios de prueba
   php artisan migrate:fresh --seed
6. Levantar el proyecto cada comando en una terminal
   npm run dev
   php artisan serve
7. Entrar a http://localhost:8000

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Veterinario | vet@vet.com | password |
| Propietario | dueno@vet.com | password |

Son solo usuarios para probar el sistema.

## Documentos

En la carpeta `docs` esta la bitacora, la paleta de colores, la matriz de navegacion y las capturas en `docs/evidencias`.

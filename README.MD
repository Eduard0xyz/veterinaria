# Sistema de Gestión de Clínica Veterinaria

Proyecto del curso Lenguaje de Programación III de la Universidad de Huánuco. Es una aplicacion web en Laravel con MySQL para manejar propietarios, mascotas y turnos.

## Que se necesita

- PHP 8.3 o mas
- Composer
- Node.js y npm
- MySQL (se uso Laragon)

## Como instalarlo

1. Clonar el repositorio y entrar a la carpeta

```
git clone https://github.com/Eduard0xyz/veterinaria.git
cd veterinaria
```

2. Instalar dependencias

```
composer install
npm install
```

3. Copiar el .env y generar la clave

```
copy .env.example .env
php artisan key:generate
```

4. Crear la base de datos, las tablas y los usuarios de prueba. Cuando pregunte si se quiere crear la base de datos `veterinaria`, se escribe `yes`

```
php artisan migrate:fresh --seed
```

5. Levantar el proyecto, cada comando en una terminal distinta

```
npm run dev
```

```
php artisan serve
```

6. Entrar a http://localhost:8000

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Veterinario | vet@vet.com | password |
| Propietario | dueno@vet.com | password |

Son solo usuarios para probar el sistema. Los propietarios que registra el veterinario entran con su correo y su DNI como contraseña.

## Que hace el sistema

- Veterinario: registrar propietarios, registrar mascotas y ver la agenda para confirmar o cancelar turnos
- Propietario: ver sus mascotas, solicitar turnos y ver el estado de sus turnos

## Documentos

En la carpeta `docs` esta la bitacora, la paleta de colores, la matriz de navegacion y las capturas en `docs/evidencias`. Los documentos de cada hito estan en `docs/hito2` y `docs/Hito3`.

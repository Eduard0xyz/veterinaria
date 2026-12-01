# Sistema de Gestión de Clínica Veterinaria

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

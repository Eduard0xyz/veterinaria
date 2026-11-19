# Casos de prueba - Hito 3

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Registrar propietario con campos vacios | Como veterinario ir a Propietarios, Nuevo propietario y dar Guardar sin llenar | Muestra error en cada campo / Mostro los errores | Aprobado |
| 2 | Registrar propietario con datos correctos | Llenar nombre, DNI de 8 digitos, telefono de 9 y correo y dar Guardar | Guarda y muestra mensaje / Mostro Propietario registrado correctamente | Aprobado |
| 3 | Propietario guardado en la base de datos | En MySQL Workbench ejecutar SELECT id, name, email, dni, rol FROM veterinaria.users | Aparece el propietario nuevo con rol propietario / Aparecio | Aprobado |
| 4 | Registrar mascota con campos vacios | Ir a Mascotas, Nueva mascota y dar Guardar sin llenar | Muestra error en cada campo / Mostro los errores | Aprobado |
| 5 | Registrar mascota con datos correctos | Elegir propietario, llenar nombre, especie, raza y fecha y dar Guardar | Guarda y muestra mensaje / Mostro Mascota registrada correctamente | Aprobado |
| 6 | Confirmar un turno en la agenda | En Agenda dar Confirmar en un turno pendiente | Cambia a Confirmado / Cambio a Confirmado | Aprobado |
| 7 | Propietario ve solo sus mascotas | Entrar como dueno@vet.com e ir a Mis mascotas | Solo salen Firulais y Michi / Solo salieron sus mascotas | Aprobado |
| 8 | Propietario ve el turno confirmado | Entrar como dueno@vet.com e ir a Mis turnos | El turno sale Confirmado / Salio Confirmado | Aprobado |


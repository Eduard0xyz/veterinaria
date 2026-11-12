# Casos de prueba

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Solicitar turno con campos vacios | Entrar como propietario, ir a Mis turnos, Solicitar turno y dar Enviar sin llenar nada | Muestra error en cada campo / Mostro los errores en rojo | Aprobado |
| 2 | Solicitar turno con datos correctos | Elegir Firulais, fecha 22/11/2026, motivo No come y dar Enviar | Guarda y vuelve a la lista con mensaje / Mostro Turno solicitado correctamente y el turno en la lista | Aprobado |
| 3 | Turno guardado en la base de datos | Abrir MySQL Workbench y ejecutar SELECT * FROM veterinaria.turnos | Aparece el turno nuevo / Aparece con id 3 | Aprobado |
| 4 | Estado del turno nuevo | Revisar el estado del turno recien solicitado en Mis turnos | Queda en Pendiente / Quedo en Pendiente | Aprobado |
| 5 | Veterinario entra a Mis turnos | Iniciar sesion como veterinario y escribir localhost:8000/propietario/turnos | Muestra error 403 /  | Pendiente |
| 6 | Solicitar turno con fecha pasada | Elegir una mascota, poner una fecha de ayer y dar Enviar | Muestra error en la fecha /  | Pendiente |


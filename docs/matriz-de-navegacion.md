# Matriz de navegación

| Paginas | Invitado | Veterinario | Propietario |
|---|---|---|---|
| Bienvenida, login y registro | Sí | Sí | Sí |
| /veterinario (panel y propietarios) | Login | Sí | 403 |
| /propietario (panel y turnos) | Login | 403 | Sí |

Login es que lo manda a iniciar sesion y 403 es que no lo deja entrar porque no es su rol.

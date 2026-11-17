# Bitácora de desarrollo

## Hito 1

| Fecha | Actividad realizada | Responsable | Tiempo | Dificultades y solución |
|---|---|---|---|---|
| 10/11/2026 | Se preparo el proyecto en la PC de la universidad, se cambio el .env a mysql y se corrieron las migraciones con el seeder | Eduardo Morales | 37 min | Ninguna |
| 10/11/2026 | Se creo el middleware de rol y se registro en bootstrap/app.php | Eduardo Morales | 18 min | Salio parse error en bootstrap/app.php linea 18 por una llave mal puesta, se reemplazo el bloque completo de withMiddleware |
| 10/11/2026 | Se crearon los controladores Dashboard, Veterinario y Propietario con la vista dashboard de cada rol | Eduardo Morales | 43 min | Salieron errores de sintaxis, en uno faltaba cerrar una llave y en otro el return estaba sin la funcion. Tambien se creo Propietario.php en vez de PropietarioController.php, se borro y se creo de nuevo con artisan |
| 10/11/2026 | Se agregaron las rutas por rol y se probo el error 403 entre usuarios | Eduardo Morales | 21 min | Salia could not open input file porque la terminal estaba en otra carpeta. |
| 10/11/2026 | Se cambio el menu para que cada rol vea solo sus opciones | Eduardo Morales | 14 min | Editando por partes el menu no cambiaba, se reemplazo el archivo completo |
| 10/11/2026 | Se empezo la tabla y el formulario de propietarios del veterinario | Eduardo Morales | 17 min | Se acabo la hora y se subio sin probar |
| 11/11/2026 | Se agrego propietarios al menu del veterinario y se probo la tabla y el formulario | Eduardo Morales | 19 min | Ninguna |
| 11/11/2026 | Se hizo la tabla y el formulario de turnos del propietario | Eduardo Morales | 32 min | Ninguna |
| 11/11/2026 | Se aplico la paleta de colores con variables en app.css | Eduardo Morales | 26 min | Al reemplazar en varios archivos se pusieron las carpetas en files to exclude, se paso a files to include |
| 11/11/2026 | Se hizo el readme, el branding y la matriz de navegacion | Eduardo Morales | 29 min | El pdf de hito 1 no especifica en que formato realizar la matriz de navegación se decidió por .md |
| 11/11/2026 | Se subieron las capturas a docs/evidencias | Eduardo Morales | 12 min | Las capturas estaban solo en el word, se sacaron del documento y se guardaron como imagen |
| 11/11/2026 | Se hizo el pull request de la rama Eduardo a develop | Eduardo Morales | 9 min | No salia el boton, se hizo desde la pestaña pull requests |

## Hito 2

| Fecha | Actividad realizada | Responsable | Tiempo | Dificultades y solución |
|---|---|---|---|---|
| 12/11/2026 | Se creo la rama feature/modulo-propietario para el hito 2 | Eduardo Morales | 4 min | Primero se creo como feature/modulo-cliente, se cambio el nombre con git branch -m |
| 12/11/2026 | Se crearon las migraciones de mascotas y turnos | Eduardo Morales | 15 min | Ninguna |
| 12/11/2026 | Se crearon los modelos Mascota y Turno con sus relaciones y se agregaron las relaciones en User | Eduardo Morales | 17 min | Ninguna |
| 12/11/2026 | Se agregaron mascotas y turnos de prueba en el seeder | Eduardo Morales | 6 min | Ninguna |
| 12/11/2026 | Se conecto mis turnos y solicitar turno con la base de datos | Eduardo Morales | 20 min | Ninguna |
| 12/11/2026 | Se revisaron los turnos guardados en MySQL Workbench y se saco el diagrama de las tablas | Eduardo Morales | 10 min | Ninguna |
| 12/11/2026 | Se armo el informe de evidencias, la tabla de avance y los casos de prueba | Eduardo Morales | 22 min | Ninguna |

## Hito 3

| Fecha | Actividad realizada | Responsable | Tiempo | Dificultades y solución |
|---|---|---|---|---|
| 17/11/2026 | Se creo la rama feature/modulo-veterinario y se agrego dni y telefono a los usuarios | Eduardo Morales | 14 min | Ninguna |
| 17/11/2026 | Se conecto propietarios del veterinario con la base de datos | Eduardo Morales | 21 min | Ninguna |
| 17/11/2026 | Se agrego el registro de mascotas para el veterinario | Eduardo Morales | 26 min | No existia la carpeta mascotas en las vistas, se creo dentro de veterinario |
| 17/11/2026 | Se agrego la agenda con confirmar y cancelar turnos | Eduardo Morales | 19 min | Ninguna |
| 17/11/2026 | Se agrego mis mascotas del propietario y las opciones del menu | Eduardo Morales | 11 min | Las pantallas salieron sin colores porque no estaba corriendo npm run dev, se ejecuto en otra pestaña |
| 17/11/2026 | Se genero el script de la base de datos con mysqldump | Eduardo Morales | 7 min | Ninguna |

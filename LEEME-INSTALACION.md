# Plataforma Python desde cero (Laravel)

Plataforma del curso para los aprendices del SENA:

- Los aprendices entran con su nombre y su documento, sin contraseña.
- Suben su archivo `.py` en cada ejercicio, el programa se prueba y van sumando puntos.
- Responden el quiz de cada día.
- Al llegar a 140 de 200 puntos descargan su PDF de felicitaciones.

Al abrir el sitio aparece primero el **dashboard del curso**. Su botón **Ingresar ›** lleva a la pantalla de acceso.

El instructor entra con una contraseña a un panel donde:

- ve a todos los aprendices con sus puntos por día y su total;
- revisa el código de cada entrega y lo descarga;
- exporta las notas a Excel y descarga todas las entregas en un .zip;
- habilita los días del curso a medida que avanza;
- puede reiniciar el quiz de un aprendiz.

## Qué se guarda y dónde

| Qué | Dónde |
| --- | --- |
| Aprendices, entregas, puntos y quizzes | Base de datos MySQL |
| Archivos `.py` de cada entrega (todos los intentos) | `storage/app/private/entregas/<documento>/` |
| Ejercicios, pruebas y preguntas | `resources/curso/curso.json` |
| Dashboard del curso (público y del instructor) | `resources/views/dashboard/` |

Los programas de los aprendices se ejecutan con Python dentro de su propio navegador (Pyodide, incluido en `public/pyodide`). Así el servidor nunca ejecuta código ajeno.

---

## Opción A: instalar en Laravel Forge

Necesitas PHP 8.3 o superior y MySQL. Forge ya los trae.

1. **Subir el proyecto a GitHub.** Crea un repositorio privado vacío, por ejemplo `nefica25/python-sena`, y sube esta carpeta. Con GitHub Desktop: *File → Add local repository*, elige la carpeta y luego *Publish repository*.
2. **Crear el sitio en Forge.** En tu servidor, *New Site*:
   - Dominio: por ejemplo `python.nestorfigueroa.com`. Antes crea en tu DNS un registro A que apunte a la IP del servidor.
   - Tipo: *Laravel*.
   - Versión de PHP: 8.3 o 8.4.
   - Repositorio: `nefica25/python-sena`, rama `main`.
   - Marca *Install Composer dependencies*.
3. **Crear la base de datos.** En Forge, pestaña *Database*: crea la base `python_sena` y un usuario con su contraseña.
4. **Editar el archivo .env.** En el sitio, pestaña *Environment*, deja estas líneas con tus datos:

   ```
   APP_NAME="Python desde cero"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://python.nestorfigueroa.com
   APP_LOCALE=es
   APP_TIMEZONE=America/Bogota

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=python_sena
   DB_USERNAME=el_usuario_que_creaste
   DB_PASSWORD=la_contraseña_de_ese_usuario

   SESSION_DRIVER=database
   INSTRUCTOR_PASSWORD=una-contraseña-solo-para-ti
   ```

   Si `APP_KEY` está vacía, en *Commands* ejecuta `php artisan key:generate --force`.
5. **Revisar el script de despliegue.** En *Deployments → Deploy Script*, debe incluir `php artisan migrate --force`. Forge lo trae por defecto. Pulsa **Deploy Now**.
6. **Activar HTTPS.** Pestaña *SSL → Let's Encrypt*.
7. **Probar.**
   - `https://tu-dominio/` abre el **dashboard del curso**.
   - El botón **Ingresar ›** lleva a `https://tu-dominio/ingresar`, con dos accesos:
     - **Soy aprendiz:** nombre y documento. El documento es su usuario y no hay contraseña.
     - **Soy instructor:** tu `INSTRUCTOR_PASSWORD`. Entras a tu **panel de notas** (`/instructor/panel`).
   - Con la sesión de instructor abierta, el dashboard muestra la versión completa (soluciones, quizzes y el botón **Panel de notas ›**). Sin sesión, muestra la versión pública, sin soluciones ni quizzes.

**Si Python no carga en el navegador**, Nginx no está enviando bien los archivos `.wasm`. En *Files → Edit Nginx Configuration*, dentro de `server { ... }`, agrega esto y guarda:

```
location ~* \.wasm$ { types { application/wasm wasm; } }
```

## Opción B: probar en tu computador con XAMPP

1. Copia la carpeta, por ejemplo a `C:\xampp\htdocs\python-sena`.
2. En la terminal, dentro de la carpeta:

   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

3. Crea la base `python_sena` en phpMyAdmin y pon los datos de MySQL en `.env`: `DB_CONNECTION=mysql`, usuario `root` y contraseña vacía en XAMPP. Escribe también una `INSTRUCTOR_PASSWORD`.
4. Ejecuta `php artisan migrate` y luego `php artisan serve`.
5. Abre `http://localhost:8000`: verás el dashboard, y con **Ingresar ›** entras como aprendiz o como instructor.

---

## Cómo se califica

- Cada día vale 40 puntos: 3 ejercicios de 10 puntos (básico, intermedio y avanzado) y un quiz de 5 preguntas de 2 puntos.
- El curso completo vale 200 puntos. Se aprueba con 140 (70 %).
- En cada ejercicio cuenta la mejor entrega. Los intentos son ilimitados y se guardan todos los archivos.
- El quiz tiene una sola oportunidad. El instructor puede reiniciarlo desde el panel.

## Cambiar ejercicios o preguntas

Edita `resources/curso/curso.json`. Cada ejercicio tiene una lista de `pruebas`; cada prueba puede llevar:

- `entradas`: lo que «escribe» el usuario, en orden.
- `contiene`: textos que deben aparecer en la salida. No distingue mayúsculas ni tildes. Una lista dentro de la lista significa «cualquiera de estos».
- `no_contiene`: textos que no deben aparecer.
- `codigo_contiene`: palabras que el código debe usar, por ejemplo `while`.
- `archivos`: archivos que existen antes de ejecutar, por ejemplo un CSV.
- `archivo`: archivos que el programa debe crear y lo que deben contener.
- `simulaciones`: respuestas falsas de APIs para `requests.get` y `requests.post`.
- `verificar`: expresiones de Python que deben dar `True`, por ejemplo para revisar una función.

## Límites que conviene conocer

- El aprendiz entra solo con nombre y documento, sin contraseña. Alguien que conozca el documento de otro podría entrar a su cuenta.
- La calificación ocurre en el navegador del aprendiz. Un aprendiz con conocimientos avanzados podría alterar el resultado antes de enviarlo. Por eso el panel guarda y muestra el código real de cada entrega, para que lo revises.
- El PDF de felicitaciones es una constancia de la plataforma. No reemplaza la certificación oficial del SENA.

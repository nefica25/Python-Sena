<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard del instructor · Python desde cero</title>
<meta name="claude:search" content="Tablero de preparación para un curso de Python de cinco días de cuatro horas, con un día dedicado a consumir APIs con Python y Postman, pensado para aprendices principiantes que trabajan en Visual Studio Code. Por cada día muestra la agenda, un editor con el código del taller y de tres ejercicios (básico, intermedio y avanzado) que se explican línea por línea al hacer clic, conceptos clave, lista de preparación del instructor y un quiz interactivo. Incluye una pestaña de evaluación con rúbrica, un consolidado del instructor que lee los PDF de avance de los aprendices y exporta las notas a CSV, y un botón para ingresar a la plataforma del aprendiz. Se parece a un editor de código con un plan de clase.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
/* VOICE everyday learning, clear and confident
   IDEA a VS Code window that doubles as the lesson plan
   PICTURE the day's workshop program in an editor; click a line, read its explanation
   COLOUR Python blue #3776ab dominant, Python yellow #ffd43b accent, editor charcoal
   TYPE Outfit + JetBrains Mono
   LAYOUT tabs on a blue band; editor + explanation side by side, agenda and quiz below; stacked on phones */
:root{color-scheme:light dark;--bg:light-dark(#ffffff,#0f1620);--ink:light-dark(#121a24,#e8eef5);--mute:light-dark(#566372,#9fb0c2);--line:light-dark(#dbe3ec,#263445);--blue:#3776ab;--blue2:light-dark(#e8f1f9,#162638);--yel:#ffd43b;--ed:#1e1f24;--ed2:#26282f;--ok:light-dark(#1d7a46,#5fd393);--bad:light-dark(#b3261e,#ff8a80)}
:root[data-theme=light]{color-scheme:light}:root[data-theme=dark]{color-scheme:dark}
*{box-sizing:border-box;min-width:0}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.55 Outfit,system-ui,sans-serif;overflow-x:clip}
.band{padding:clamp(24px,3.5vw,48px) max(5vw,16px)}
.wrap{max-width:1240px;margin:0 auto}
h1,h2,h3{line-height:1.08;letter-spacing:-.02em;margin:0;text-wrap:balance}
h2{font-size:clamp(26px,3.4vw,38px);font-weight:800}
h3{font-size:20px;font-weight:600;margin-bottom:10px}
code,pre,.mono{font-family:"JetBrains Mono",ui-monospace,monospace}
button{font:inherit;cursor:pointer}
:focus-visible{outline:3px solid var(--yel);outline-offset:2px}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}
</style>
<style>
.drop{display:block;position:relative;border:2.5px dashed var(--blue);border-radius:16px;padding:28px 20px;text-align:center;background:var(--blue2);cursor:pointer;margin-bottom:12px}
.drop.on{background:color-mix(in srgb,var(--blue) 18%,var(--bg))}
.drop input{position:absolute;width:1px;height:1px;opacity:0}
.drop b{display:block;font-size:19px;color:var(--ink)}
.drop span{font-size:15px;color:var(--mute)}
.tools{display:flex;flex-wrap:wrap;gap:10px;align-items:end;margin:18px 0 12px}
.tools label{font-size:14px;font-weight:600;display:flex;flex-direction:column;gap:4px}
.tools input,.tools select{font:inherit;font-size:16px;padding:9px 10px;border:1.5px solid var(--line);border-radius:10px;background:var(--bg);color:var(--ink);min-height:44px}
.btn2{font:inherit;font-weight:600;border:1.5px solid var(--blue);background:var(--bg);color:var(--ink);border-radius:10px;padding:9px 16px;min-height:44px;cursor:pointer}
.btn2.del{border-color:var(--bad);color:var(--bad)}
.ok-t{color:var(--ok);font-weight:700;white-space:nowrap}
.warn-t{color:var(--bad);font-weight:600;font-size:13px}
td.n,th.n{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}
.lect{font-size:15px;margin:6px 0}
.lect li.e{color:var(--bad)}
.det{border:1px solid var(--line);border-radius:16px;padding:18px;margin-top:20px}
.det pre{background:var(--ed);color:#e6eaf0;border-radius:10px;padding:12px;font-size:13px;white-space:pre;overflow:auto;max-height:340px}
.det summary{cursor:pointer;color:var(--blue);font-weight:600}
:root[data-theme=dark] .det summary{color:#8cc0ef}
</style>
</head>
<body>

<style>
.top{background:var(--blue);color:#fff;padding-bottom:0}
.top h1{font-size:clamp(30px,4.4vw,48px);font-weight:800;max-width:20ch}
.inst{display:flex;align-items:center;gap:16px;margin-bottom:22px;flex-wrap:wrap}
.inst img{width:72px;height:72px;border-radius:50%;flex:none;box-shadow:0 0 0 3px #ffffff33}
.inst div{display:flex;flex-direction:column;font-size:15px;line-height:1.4;color:#e3eef8}
.inst b{color:#fff;font-size:16px}
.top p{margin:10px 0 22px;max-width:62ch;color:#e3eef8;font-size:17px}
.meta{display:flex;flex-wrap:wrap;gap:8px 22px;margin-bottom:22px;font-size:15px;color:#fff}
.meta b{color:var(--yel)}
.tabs{display:flex;gap:2px;overflow-x:auto;scrollbar-width:none}
@media(min-width:1000px){.top .wrap{max-width:1360px}}
@media(min-width:760px){.tabs{flex-wrap:wrap;overflow:visible;row-gap:4px}}
.tabs a{flex:none;color:#fff;text-decoration:none;padding:12px 10px;font-size:14.5px;border-radius:10px 10px 0 0;font-weight:600;min-height:44px;display:flex;align-items:center;gap:8px}
.tabs a:hover{background:#ffffff22}
.tabs a[aria-current=page]{background:var(--bg);color:var(--ink)}
.tabs a.ingresar{background:var(--yel);color:#121a24;border-radius:999px;margin:4px 0 8px 8px;padding:8px 18px;font-weight:800;box-shadow:0 2px 0 #c9a400}
.tabs a.ingresar:hover{background:#ffe27a}
.tabs .n{display:inline-grid;place-items:center;width:24px;height:24px;border-radius:50%;background:var(--yel);color:#121a24;font-size:13px;font-weight:800}
</style>
<header class="band top">
  <div class="wrap">
    <div class="inst"><img alt="Logo del SENA" src="data:image/png;base64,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"><div><b>Centro de Gestión y Desarrollo Agroindustrial de Arauca</b><span>Instructor: Néstor Figueroa Cardona</span><span>Red: Informática, Diseño y Desarrollo de Software</span></div></div>
    <h1>Python desde cero en Visual Studio Code</h1>
    <p>Plan de clase para cinco jornadas. Cada día cierra con un programa funcional que los aprendices escriben y ejecutan; haz clic en cualquier línea del código para ver cómo explicarla. El Día 5 conecta los programas con APIs reales usando Postman y Python.</p>
    <div class="meta"><span><b>5</b> días × <b>4</b> horas</span><span><b>20</b> horas en total</span><span>Jornada: 2:00 a 6:00 p. m.</span><span>Nivel: sin experiencia previa</span><span>Herramientas: VS Code, Python 3 y Postman</span></div>
    <nav class="tabs" id="tabs" aria-label="Días del curso"></nav>
  </div>
</header>

<style>
.hero{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:28px;align-items:end;margin-bottom:24px}
.hero .obj{color:var(--mute);font-size:17px;margin-top:8px;max-width:60ch}
.goal{background:var(--blue2);border-radius:14px;padding:16px 18px}
.goal ul{margin:6px 0 0;padding-left:20px}
.ide{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);border-radius:14px;overflow:hidden;background:var(--ed);color:#d6dbe3;box-shadow:0 10px 30px #0b1a2e33}
.bar{grid-column:1/-1;display:flex;align-items:center;gap:10px;background:#2c2e36;padding:8px 12px;font-size:13px;flex-wrap:wrap}
.dots{display:flex;gap:6px}.dots i{width:11px;height:11px;border-radius:50%;background:#ff5f57}.dots i+i{background:#febc2e}.dots i+i+i{background:#28c840}
.file{background:var(--ed);padding:5px 12px;border-radius:6px 6px 0 0;border-top:2px solid var(--yel);font-family:"JetBrains Mono",monospace}
.bar .sp{flex:1}
.cbtn{background:#3a3d47;color:#fff;border:0;border-radius:6px;padding:8px 12px;font-size:13px;min-height:36px}
.cbtn:hover{background:var(--blue)}
.code{max-height:560px;overflow:auto;padding:10px 0;font:14px/1.7 "JetBrains Mono",monospace}
.ln{display:grid;grid-template-columns:44px minmax(0,1fr);padding-right:12px;border-left:3px solid transparent;cursor:pointer}
.ln:hover{background:#ffffff0d}
.ln.on{background:#3776ab40;border-left-color:var(--yel)}
.ln.blank{cursor:default}.ln.blank:hover{background:none}
.ln .no{color:#6b7280;text-align:right;padding-right:14px;user-select:none}
.ln code{white-space:pre;font-family:inherit}
.k{color:#c792ea}.s{color:#c3e88d}.c{color:#7f8a9a;font-style:italic}.nm{color:#f78c6c}.b{color:#82aaff}
.exp{background:var(--ed2);padding:20px;display:flex;flex-direction:column;gap:12px;border-left:1px solid #33363f}
.exp .tag{font-size:13px;color:var(--yel);font-weight:600}
.exp pre{margin:0;background:#15161a;border-radius:8px;padding:10px 12px;font-size:14px;white-space:pre-wrap;overflow-wrap:anywhere;color:#fff}
.exp p{margin:0;font-size:16px;color:#e6eaf0}
.exp .tip{font-size:15px;color:#ffe58a;border-top:1px solid #3a3d47;padding-top:10px}
.nav2{display:flex;gap:8px;margin-top:auto}
.nav2 button{flex:1;background:#3a3d47;color:#fff;border:0;border-radius:8px;min-height:44px}
.nav2 button:hover{background:var(--blue)}
.run{grid-column:1/-1;background:#111216;border-top:1px solid #33363f;padding:10px 14px;font:13.5px/1.6 "JetBrains Mono",monospace;color:#b9f6ca;white-space:pre-wrap}
.run b{color:#8b95a5;font-weight:400}
.ftabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px}
.ftabs button{font:inherit;font-weight:600;font-size:15px;border:1.5px solid var(--line);background:var(--bg);color:var(--ink);border-radius:999px;padding:8px 16px;min-height:44px;cursor:pointer}
.ftabs button[aria-selected=true]{background:var(--blue);border-color:var(--blue);color:#fff}
.enun{background:var(--blue2);border-radius:14px;padding:14px 18px;margin-bottom:12px}
.enun p{margin:4px 0 6px;white-space:pre-wrap}
.enun span{font-size:13px;color:var(--mute)}
.enun.pub{padding:20px 22px}
.enun .nivelp{display:inline-block;font-size:13px;font-weight:700;background:var(--yel);color:#121a24;border-radius:999px;padding:3px 10px}
.ejpub{background:#0e1013;color:#b9f6ca;border-radius:10px;padding:12px 14px;font-size:14px;margin:6px 0 0;white-space:pre-wrap}
.enun details summary{cursor:pointer;color:var(--blue);font-weight:600}
.entregar{display:inline-flex;align-items:center;min-height:44px;margin-top:8px;padding:10px 20px;border-radius:999px;background:var(--yel);color:#121a24;font-weight:800;text-decoration:none}
.entregar:hover{background:#ffe27a}
@media(max-width:820px){.hero,.ide{grid-template-columns:minmax(0,1fr)}.exp{border-left:0;border-top:1px solid #33363f}.code{max-height:380px}}
</style>
<main class="band"><div class="wrap" id="day"></div></main>

<style>
.grid3{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);gap:28px;margin-top:36px}
.ag{list-style:none;margin:0;padding:0}
.ag li{display:grid;grid-template-columns:6.6em minmax(0,1fr);gap:14px;padding:12px 0;border-top:1px solid var(--line)}
.ag .t{font-size:20px;font-weight:800;color:var(--blue);white-space:nowrap;font-variant-numeric:tabular-nums}
:root[data-theme=dark] .ag .t{color:#8cc0ef}
@media(prefers-color-scheme:dark){:root:not([data-theme=light]) .ag .t{color:#8cc0ef}}
.ag b{display:block}.ag span{color:var(--mute);font-size:15px}
.ag li.brk .t,.ag li.brk b{color:var(--mute)}
.card{border:1px solid var(--line);border-radius:14px;padding:18px;margin-bottom:20px}
.chk label{display:flex;gap:10px;align-items:flex-start;padding:8px 0;cursor:pointer}
.chk input{width:20px;height:20px;margin-top:3px;accent-color:var(--blue);flex:none}
.chk input:checked+span{text-decoration:line-through;color:var(--mute)}
.cn{display:grid;grid-template-columns:repeat(auto-fit,minmax(15em,1fr));gap:12px}
.cn div{background:var(--blue2);border-radius:12px;padding:14px}
.cn code{display:block;margin-top:6px;font-size:13.5px;white-space:pre-wrap;overflow-wrap:anywhere}
.ex li{margin-bottom:8px}
.mini{font-size:14px;color:var(--mute);margin:6px 0 0}
.solcal summary{cursor:pointer;color:var(--blue);font-size:14px;font-weight:600}
.solcal pre{background:var(--ed);color:#e6eaf0;border-radius:8px;padding:10px;font-size:12.5px;white-space:pre;overflow:auto;margin:6px 0 4px}
.ex em{font-style:normal;font-size:13px;background:var(--yel);color:#121a24;border-radius:6px;padding:1px 7px;margin-left:6px;white-space:nowrap}
@media(max-width:820px){.grid3{grid-template-columns:minmax(0,1fr)}}
</style>

<style>
.quiz{margin-top:16px;border-top:4px solid var(--yel);padding-top:24px}
.qhead{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:16px}
.score{font-size:20px;font-weight:800}
.q{border:1px solid var(--line);border-radius:14px;padding:16px 18px;margin-bottom:14px}
.q p{margin:0 0 10px;font-weight:600}
.q pre{background:var(--ed);color:#e6eaf0;border-radius:8px;padding:10px 12px;font-size:14px;margin:0 0 10px;overflow-x:auto}
.opts button{overflow-wrap:anywhere}
.opts{display:grid;grid-template-columns:repeat(auto-fit,minmax(14em,1fr));gap:8px}
.opts button{text-align:left;border:1.5px solid var(--line);background:var(--bg);color:var(--ink);border-radius:10px;padding:10px 12px;min-height:44px}
.opts button:hover:not(:disabled){border-color:var(--blue)}
.opts button.ok{border-color:var(--ok);background:color-mix(in srgb,var(--ok) 14%,var(--bg))}
.opts button.no{border-color:var(--bad);background:color-mix(in srgb,var(--bad) 12%,var(--bg))}
.opts button:disabled{cursor:default}
.why{margin-top:10px;font-size:15px;color:var(--mute)}
.reset{background:none;border:1.5px solid var(--blue);color:var(--ink);border-radius:10px;padding:8px 14px;min-height:44px}
table{border-collapse:collapse;width:100%;font-size:15px}
th,td{text-align:left;padding:10px 8px;border-bottom:1px solid var(--line);vertical-align:top}
th{font-weight:600}
.scroll{overflow-x:auto}
.pct{display:flex;height:42px;border-radius:10px;overflow:hidden;margin:8px 0 6px;font-weight:600;font-size:14px}
.pct div{display:grid;place-items:center;color:#fff;padding:0 6px;text-align:center}
.keys{display:grid;grid-template-columns:repeat(auto-fit,minmax(16em,1fr));gap:6px 20px;font-size:15px}
.keys kbd{font-family:"JetBrains Mono",monospace;font-size:13px;background:var(--blue2);border:1px solid var(--line);border-radius:6px;padding:2px 6px;white-space:nowrap}
footer{color:var(--mute);font-size:14px;border-top:1px solid var(--line)}
@media(max-width:600px){table{font-size:13px}th,td{padding:6px 4px}.stack thead{display:none}.stack tr{display:grid;padding-block:10px;border-bottom:1px solid var(--line)}.stack td{border:0;display:grid;grid-template-columns:7.5em minmax(0,1fr);gap:8px;padding:3px 0}.stack td::before{content:attr(data-l);font-weight:600}}
</style>

<section class="band" style="padding-top:0"><div class="wrap card">
  <h3>Atajos de VS Code para proyectar en clase</h3>
  <div class="keys">
    <div><kbd>Ctrl</kbd> + <kbd>Ñ</kbd> abrir la terminal (en teclado español)</div>
    <div><kbd>F5</kbd> o ▶ ejecutar el archivo de Python</div>
    <div><kbd>Ctrl</kbd> + <kbd>+</kbd> agrandar letra para el video beam</div>
    <div><kbd>Ctrl</kbd> + <kbd>/</kbd> comentar o descomentar líneas</div>
    <div><kbd>Shift</kbd> + <kbd>Alt</kbd> + <kbd>F</kbd> dar formato al código</div>
    <div><kbd>Ctrl</kbd> + <kbd>S</kbd> guardar (activa Auto Save en el menú Archivo)</div>
    <div><kbd>Alt</kbd> + <kbd>↑</kbd> / <kbd>↓</kbd> mover una línea</div>
    <div><kbd>Ctrl</kbd> + <kbd>Shift</kbd> + <kbd>P</kbd> paleta: «Python: Select Interpreter»</div>
    <div>Terminal: <kbd>pip install requests</kbd> antes del Día 5</div>
    <div>Postman: botón <kbd>&lt;/&gt;</kbd> genera el código Python-Requests</div>
  </div>
</div></section>

<footer class="band"><div class="wrap">La jornada es de 2:00 a 6:00 p. m. Todo el código fue probado con Python 3.13; funciona igual desde Python 3.8. El taller del Día 5 se probó con respuestas simuladas de las APIs: los valores de clima y tasa de cambio del ejemplo son ilustrativos y cambian cada día. La API de tasas pide dar crédito a exchangerate-api.com donde se muestren. La lista de preparación se guarda solo en este navegador.</div></footer>

<script>
{
const DAYS=[
{id:"dia-1",tab:"Primeros pasos",title:"Día 1 · Primeros pasos con Python",obj:"Instalar el entorno, entender qué es una variable y escribir un programa que pide datos y hace cálculos.",
goals:["Instalar Python 3 y VS Code con la extensión Python","Usar print(), input() y variables","Distinguir int, float, str y bool","Calcular y mostrar resultados con f-strings"],
file:"dia1_factura.py",
code:[
["# Día 1 - Factura de una compra","Un comentario. Python ignora todo lo que va después de #. Sirve para dejar notas a quien lea el código.","Pide a cada aprendiz que escriba su nombre en un comentario en la primera línea de sus archivos."],
["IVA = 0.19","Crea una variable llamada IVA y le guarda el número decimal 0.19 (19 %). Al ser decimal, Python la trata como float.","Las variables en MAYÚSCULAS son una convención para valores que no cambian (constantes)."],
[""],
['print("=== FACTURA TIENDA SENA ===")',"print() muestra texto en la terminal. El texto va entre comillas: eso es un str (cadena de texto).",""],
['producto = input("Producto: ")',"input() muestra el mensaje, espera a que el usuario escriba y presione Enter, y devuelve lo escrito. Se guarda en la variable producto.","input() siempre devuelve texto (str), aunque el usuario escriba números."],
['precio = float(input("Precio unitario: "))',"Pide el precio y lo convierte a número decimal con float(). Sin esta conversión no se podría multiplicar.","Pregunta: ¿qué pasa si el usuario escribe «cuatro mil»? Muestra el ValueError; lo resolvemos el Día 4."],
['cantidad = int(input("Cantidad: "))',"Igual que la línea anterior, pero int() convierte a número entero, porque no se compran 2.5 unidades.",""],
[""],
["subtotal = precio * cantidad","Multiplica precio por cantidad y guarda el resultado. El * es el operador de multiplicación.","Operadores: + suma, - resta, * multiplica, / divide, // división entera, % residuo, ** potencia."],
["impuesto = subtotal * IVA","Calcula el valor del IVA usando la constante definida arriba.",""],
["total = subtotal + impuesto","Suma subtotal e impuesto para obtener el total a pagar.",""],
[""],
['print(f"{cantidad} x {producto}")',"Una f-string: la f antes de las comillas permite meter variables entre llaves { } dentro del texto.",""],
['print(f"Subtotal: ${subtotal:,.0f}")',"El :,.0f después de la variable da formato: separador de miles con coma y 0 decimales. El $ es solo texto.","Prueba quitar :,.0f para que vean la diferencia: 12600.0 contra 12,600."],
['print(f"IVA 19%:  ${impuesto:,.0f}")',"Muestra el impuesto con el mismo formato.",""],
['print(f"TOTAL:    ${total:,.0f}")',"Muestra el total. Los espacios extra alinean los valores en columna.",""]],
run:"Producto: Arroz\nPrecio unitario: 4200\nCantidad: 3\n3 x Arroz\nSubtotal: $12,600\nIVA 19%:  $2,394\nTOTAL:    $14,994",
agenda:[["2:00 p. m.","Bienvenida y diagnóstico","¿Qué es programar? Dónde se usa Python: datos, automatización, web, logística."],["2:30 p. m.","Instalación del entorno","Python 3 (marcar «Add python.exe to PATH»), VS Code y la extensión Python de Microsoft. Verificar con python --version."],["3:15 p. m.","Primer programa: hola.py","Crear carpeta curso_python, archivo .py, print() y comentarios. Ejecutar con ▶ y desde la terminal."],["3:45 p. m.","Variables y tipos de datos","int, float, str, bool y la función type()."],["4:15 p. m.","Descanso","",1],["4:30 p. m.","Entrada de datos y operadores","input(), int(), float(), operadores aritméticos y f-strings."],["5:15 p. m.","Taller guiado: factura con IVA","Escribir dia1_factura.py línea por línea."],["5:45 p. m.","Quiz y cierre","Quiz de 5 preguntas y dudas."]],
concepts:[["Variable","Un nombre que guarda un valor.","edad = 17"],["Tipos","Entero, decimal, texto y lógico.","3   3.5   \"hola\"   True"],["Entrada","Lee texto del teclado.","nombre = input(\"Nombre: \")"],["Conversión","Pasa texto a número.","n = int(\"25\")"]],
prep:["Compartir con los aprendices la dirección de la plataforma y habilitar el Día 1 en el panel","Verificar que Python y VS Code estén instalados en todos los equipos","Tener el instalador de Python sin conexión en una USB","Probar el video beam con VS Code a 150 % de zoom","Crear la carpeta curso_python de ejemplo","Revisar la guía: ejercicios 1.1 a 1.5"],
ex:[["Saludo personalizado: pedir nombre y ciudad","Básico"],["Conversor de pesos a dólares","Básico"],["Área y perímetro de un rectángulo","Básico"],["Promedio de 3 notas","Intermedio"],["Reto: tiempo de despacho en horas y minutos con // y %","Reto"]],
quiz:[["¿Qué muestra print(type(3.5))?","",["<class 'int'>","<class 'float'>","<class 'str'>","Error"],1,"3.5 tiene punto decimal, así que es float."],["¿Qué tipo de dato devuelve input()?","",["int","float","str","Depende de lo que escriba el usuario"],2,"input() siempre devuelve str; por eso usamos int() o float() para convertir."],["¿Qué imprime este código?","x = 7\nprint(x // 2, x % 2)",["3.5 1","3 1","3 0","3.5 0"],1,"// es división entera (3) y % es el residuo (1)."],["¿Cuál es un nombre de variable válido?","",["2precio","precio total","precio_total","precio-total"],2,"No puede empezar con número ni tener espacios ni guiones. Se usa guion bajo."],["¿Qué imprime print(f\"Hola {nombre}\") si nombre = \"Ana\"?","",["Hola {nombre}","Hola Ana","Hola nombre","Error"],1,"La f permite reemplazar {nombre} por el valor de la variable."]]},
{id:"dia-2",tab:"Decisiones y ciclos",title:"Día 2 · Decisiones y repeticiones",obj:"Hacer que el programa tome decisiones con if y repita acciones con while y for.",
goals:["Usar operadores de comparación y lógicos","Escribir condicionales if / elif / else","Repetir con while y for + range()","Usar el módulo random"],
file:"dia2_adivina.py",
code:[
["# Día 2 - Juego: adivina el número","Comentario con el nombre del programa.",""],
["import random","Importa el módulo random, que viene con Python y sirve para generar números al azar.","Un módulo es una caja de herramientas: hay que traerla con import antes de usarla."],
[""],
["secreto = random.randint(1, 50)","randint(1, 50) devuelve un entero al azar entre 1 y 50, ambos incluidos. Es el número que el jugador debe adivinar.","Para probar en clase puedes poner secreto = 25 y luego volver a randint."],
["intentos = 0","Un contador: empieza en 0 y sube cada vez que el jugador intenta.",""],
["max_intentos = 6","El límite de intentos permitidos.",""],
[""],
['print("Pensé un número entre 1 y 50. Tienes 6 intentos.")',"Mensaje de bienvenida con las reglas.",""],
[""],
["while intentos < max_intentos:","Un ciclo while repite el bloque indentado mientras la condición sea verdadera: aquí, mientras queden intentos.","Los dos puntos : y la sangría de 4 espacios marcan el bloque. Es el error más común del día."],
['    numero = int(input("Tu número: "))',"Pide un número y lo convierte a entero. Está dentro del while, así que se pide en cada vuelta.",""],
["    intentos += 1","Suma 1 al contador. Es lo mismo que intentos = intentos + 1.","Si se olvida esta línea, el ciclo nunca termina: buen momento para mostrar Ctrl + C."],
["    if numero == secreto:","Compara con ==, que pregunta «¿es igual?». Un solo = asigna; dos == comparan.",""],
['        print(f"¡Ganaste en {intentos} intentos!")',"Si acertó, felicita y muestra cuántos intentos usó.",""],
["        break","break sale del ciclo de inmediato, aunque queden intentos.",""],
["    elif numero < secreto:","elif («si no, si…») revisa otra condición solo cuando la anterior fue falsa.",""],
['        print("Más alto ↑")',"Pista: el número secreto es mayor.",""],
["    else:","else cubre todos los demás casos. Aquí solo queda que el número sea mayor que el secreto.",""],
['        print("Más bajo ↓")',"Pista: el número secreto es menor.",""],
["else:","Este else pertenece al while, no al if: se ejecuta cuando el ciclo termina sin break, es decir, cuando se agotaron los intentos.","Es una característica poco conocida de Python; vale la pena dibujar el flujo en el tablero."],
['    print(f"Perdiste. El número era {secreto}")',"Revela el número secreto al perder.",""]],
run:"Pensé un número entre 1 y 50. Tienes 6 intentos.\nTu número: 25\nMás bajo ↓\nTu número: 12\nMás alto ↑\nTu número: 18\n¡Ganaste en 3 intentos!",
agenda:[["2:00 p. m.","Repaso y reto relámpago","Calcular el IVA de un producto en 5 minutos."],["2:20 p. m.","Comparaciones y lógica","==, !=, <, >, <=, >=, and, or, not. True y False."],["2:50 p. m.","Condicionales","if, elif, else e indentación de 4 espacios. Ejemplo: descuento por cantidad."],["3:40 p. m.","Ciclo while","Contadores, condición de parada y break."],["4:15 p. m.","Descanso","",1],["4:30 p. m.","Ciclo for y range()","Recorrer rangos, acumular sumas, tablas de multiplicar."],["5:00 p. m.","Taller guiado: adivina el número","Escribir dia2_adivina.py y jugar en parejas."],["5:45 p. m.","Quiz y cierre","Quiz de 5 preguntas."]],
concepts:[["Condicional","Ejecuta un bloque solo si se cumple algo.","if edad >= 18:\n    print(\"Mayor\")"],["while","Repite mientras la condición sea True.","while n < 5:\n    n += 1"],["for + range","Repite un número fijo de veces.","for i in range(1, 11):\n    print(i)"],["Lógicos","Combinan condiciones.","if x > 0 and x < 10:"]],
prep:["Dibujar en el tablero el diagrama de flujo del if / elif / else","Preparar un ejemplo de error de indentación para mostrar","Revisar la guía: ejercicios 2.1 a 2.5","Tener listo el código del Día 1 por si alguien no terminó"],
ex:[["Par o impar","Básico"],["Clasificar nota: Aprobado o No aprobado","Básico"],["Tabla de multiplicar con for","Básico"],["Sumar números hasta que escriba 0","Intermedio"],["Reto: tarifa de envío por peso y ciudad","Reto"]],
quiz:[["¿Qué imprime este código?","x = 15\nif x > 10:\n    print(\"A\")\nelif x > 5:\n    print(\"B\")\nelse:\n    print(\"C\")",["A","B","A y B","C"],0,"La primera condición verdadera se ejecuta y las demás se saltan."],["¿Qué números genera range(1, 5)?","",["1, 2, 3, 4, 5","0, 1, 2, 3, 4","1, 2, 3, 4","2, 3, 4, 5"],2,"range llega hasta el número final sin incluirlo."],["¿Qué hace break dentro de un ciclo?","",["Reinicia el ciclo","Sale del ciclo","Salta a la siguiente vuelta","Detiene todo el programa"],1,"break termina el ciclo; continue sería saltar a la siguiente vuelta."],["¿Cuál es el resultado de True and False?","",["True","False","None","Error"],1,"and solo es True si ambas condiciones son True."],["¿Qué pasa si en un while olvidamos aumentar el contador?","",["El programa no arranca","El ciclo se repite sin fin","Python lo aumenta solo","Se ejecuta una vez"],1,"La condición nunca cambia, así que es un ciclo infinito. Se detiene con Ctrl + C."]]},
{id:"dia-3",tab:"Listas y funciones",title:"Día 3 · Listas, diccionarios y funciones",obj:"Guardar muchos datos en una sola estructura y organizar el código en funciones reutilizables.",
goals:["Crear y recorrer listas","Representar registros con diccionarios","Definir funciones con parámetros y return","Combinar listas de diccionarios como una tabla"],
file:"dia3_inventario.py",
code:[
["# Día 3 - Inventario con listas, diccionarios y funciones","Comentario con el propósito del programa.",""],
["inventario = [","Abre una lista con [. La lista se escribe en varias líneas para que sea fácil de leer.","Una lista guarda varios valores en orden. Cada uno tiene una posición (índice) que empieza en 0."],
['    {"codigo": "A01", "nombre": "Arroz", "stock": 40, "precio": 4200},',"Cada elemento es un diccionario: pares clave: valor entre llaves. Es como una fila de una hoja de cálculo.","Compara con Excel: las claves son los encabezados de columna."],
['    {"codigo": "A02", "nombre": "Aceite", "stock": 8, "precio": 12500},',"Segundo producto. La coma al final separa los elementos de la lista.",""],
['    {"codigo": "A03", "nombre": "Panela", "stock": 3, "precio": 3000},',"Tercer producto.",""],
["]","Cierra la lista.",""],
[""],
["def mostrar(productos):","def define una función llamada mostrar que recibe un parámetro: productos. El código no se ejecuta aquí, solo se guarda para usarlo después.","Una función es una receta: se escribe una vez y se usa muchas veces."],
["    for p in productos:","Recorre la lista: en cada vuelta p es un diccionario (un producto).",""],
["        print(f\"{p['codigo']} | {p['nombre']:<8} | {p['stock']:>3} und\")","Accede a cada valor con p['clave']. :<8 alinea a la izquierda en 8 espacios y :>3 a la derecha en 3, para formar columnas.","Dentro de una f-string con comillas dobles, las claves van con comillas simples."],
[""],
["def valor_total(productos):","Segunda función: calcula cuánto dinero hay en bodega.",""],
["    total = 0","Acumulador que empieza en cero.",""],
["    for p in productos:","Recorre todos los productos.",""],
['        total += p["stock"] * p["precio"]',"Multiplica unidades por precio y lo suma al acumulador.",""],
["    return total","return devuelve el resultado a quien llamó la función. Sin return, la función devolvería None.","Diferencia clave: print muestra; return entrega un valor para seguir usándolo."],
[""],
["def stock_bajo(productos, minimo=10):","minimo=10 es un parámetro con valor por defecto: si no se envía, vale 10.",""],
['    return [p["nombre"] for p in productos if p["stock"] < minimo]',"Una comprensión de lista: construye una lista nueva con los nombres de los productos cuyo stock es menor que el mínimo, en una sola línea.","Muestra la versión larga con for, if y append para que la entiendan primero."],
[""],
["mostrar(inventario)","Aquí sí se ejecuta la función, enviándole la lista inventario.",""],
['print(f"Valor del inventario: ${valor_total(inventario):,}")',"Llama a valor_total dentro de la f-string y le da formato de miles.",""],
['print("Reabastecer:", stock_bajo(inventario))',"print puede recibir varios valores separados por coma; los muestra con un espacio entre ellos.","Reto rápido: llama stock_bajo(inventario, 5) y comparen el resultado."]],
run:"A01 | Arroz    |  40 und\nA02 | Aceite   |   8 und\nA03 | Panela   |   3 und\nValor del inventario: $277,000\nReabastecer: ['Aceite', 'Panela']",
agenda:[["2:00 p. m.","Repaso","Juego del Día 2 con un cambio: limitar a 4 intentos."],["2:15 p. m.","Listas","Crear, índices, append, remove, len y recorrer con for."],["2:55 p. m.","Diccionarios","Pares clave: valor, leer, modificar y agregar claves."],["3:35 p. m.","Lista de diccionarios","Representar una tabla de productos."],["4:00 p. m.","Descanso","",1],["4:15 p. m.","Funciones","def, parámetros, return y valores por defecto."],["5:00 p. m.","Taller guiado: inventario","Escribir dia3_inventario.py."],["5:45 p. m.","Quiz y cierre","Quiz de 5 preguntas."]],
concepts:[["Lista","Colección ordenada y modificable.","frutas = [\"mango\", \"pera\"]\nfrutas.append(\"uva\")"],["Diccionario","Datos con nombre (clave).","p = {\"nombre\": \"Arroz\"}\np[\"nombre\"]"],["Función","Bloque reutilizable.","def doble(n):\n    return n * 2"],["Índice","Posición, empieza en 0.","frutas[0]  # \"mango\""]],
prep:["Preparar una hoja de cálculo de ejemplo para comparar con la lista de diccionarios","Revisar la guía: ejercicios 3.1 a 3.5","Escribir en el tablero la diferencia entre print y return"],
ex:[["Lista de compras con append y len","Básico"],["Mayor y menor de una lista de notas","Básico"],["Agenda de contactos con diccionario","Intermedio"],["Función que calcula el IVA","Intermedio"],["Reto: función que busca un producto por código","Reto"]],
quiz:[["¿Qué imprime este código?","colores = [\"rojo\", \"azul\", \"verde\"]\nprint(colores[1])",["rojo","azul","verde","Error"],1,"Los índices empiezan en 0, así que [1] es el segundo elemento."],["¿Cómo se obtiene el precio de p = {\"precio\": 500}?","",["p.precio","p[\"precio\"]","p(precio)","precio[p]"],1,"En un diccionario se accede con corchetes y la clave."],["¿Qué devuelve una función que no tiene return?","",["0","\"\"","None","Error"],2,"Sin return, Python devuelve None."],["¿Qué imprime este código?","def sumar(a, b=5):\n    return a + b\nprint(sumar(3))",["3","5","8","Error"],2,"b toma su valor por defecto, 5. 3 + 5 = 8."],["¿Qué método agrega un elemento al final de una lista?","",["add()","push()","append()","insert_end()"],2,"append() agrega al final."]]},
{id:"dia-4",tab:"Archivos y proyecto",title:"Día 4 · Archivos, errores y proyecto integrador",obj:"Guardar información en un archivo para que no se pierda al cerrar el programa y unir todo en un proyecto.",
goals:["Manejar errores con try / except","Importar módulos (os, csv)","Leer y escribir archivos CSV","Construir un menú interactivo completo"],
file:"dia4_bodega.py",
code:[
["# Día 4 - Proyecto integrador: control de bodega con archivo CSV","Comentario del proyecto final.",""],
["import csv","Módulo para leer y escribir archivos CSV, el formato que también abre Excel.",""],
["import os","Módulo para hablar con el sistema operativo; aquí lo usamos para saber si un archivo existe.",""],
[""],
['ARCHIVO = "inventario.csv"',"Constante con el nombre del archivo. Se crea en la misma carpeta desde donde se ejecuta el programa.","Si el archivo aparece en otra carpeta, revisa en qué carpeta está abierta la terminal de VS Code."],
[""],
["def cargar():","Función que lee el inventario guardado.",""],
["    if not os.path.exists(ARCHIVO):","os.path.exists devuelve True si el archivo existe. Con not preguntamos si no existe.",""],
["        return []","La primera vez no hay archivo, así que devolvemos una lista vacía.",""],
['    with open(ARCHIVO, newline="", encoding="utf-8") as f:',"open abre el archivo y with lo cierra solo al terminar el bloque. encoding utf-8 permite tildes y ñ.","newline=\"\" es una recomendación de la documentación del módulo csv para evitar líneas en blanco en Windows."],
["        return list(csv.DictReader(f))","DictReader lee cada fila como un diccionario usando la primera línea como claves. list() lo convierte en lista.","Todo lo que se lee de un archivo es texto: el stock llega como \"20\", no como 20."],
[""],
["def guardar(productos):","Función que escribe toda la lista en el archivo.",""],
['    with open(ARCHIVO, "w", newline="", encoding="utf-8") as f:',"El modo \"w\" (write) crea el archivo o lo sobrescribe completo.","\"a\" sería agregar al final sin borrar; compáralos."],
['        campos = ["nombre", "stock"]',"Lista con los nombres de las columnas.",""],
["        escritor = csv.DictWriter(f, fieldnames=campos)","Crea un escritor que sabe convertir diccionarios en filas CSV.",""],
["        escritor.writeheader()","Escribe la primera fila con los encabezados: nombre,stock.",""],
["        escritor.writerows(productos)","Escribe una fila por cada diccionario de la lista.",""],
[""],
["def agregar(productos):","Función para registrar un producto nuevo.",""],
['    nombre = input("Nombre: ").strip().title()',"strip() quita espacios sobrantes y title() pone mayúscula inicial: «  arroz » queda «Arroz».","Encadenar métodos es muy común en Python."],
["    try:","try intenta ejecutar un bloque que podría fallar.",""],
['        stock = int(input("Cantidad: "))',"Si el usuario escribe letras, int() lanza un ValueError.",""],
["    except ValueError:","except atrapa ese error específico en lugar de que el programa se cierre.","Haz que un aprendiz escriba «diez» antes y después de agregar el try para ver la diferencia."],
['        print("⚠ La cantidad debe ser un número entero.")',"Mensaje amable para el usuario.",""],
["        return","Sale de la función sin guardar nada.",""],
['    productos.append({"nombre": nombre, "stock": stock})',"Agrega el producto nuevo como diccionario al final de la lista.",""],
["    guardar(productos)","Guarda de inmediato en el archivo, así no se pierde si se cierra el programa.",""],
['    print(f"✔ {nombre} guardado.")',"Confirma al usuario.",""],
[""],
["def listar(productos):","Función que muestra todo el inventario.",""],
["    if not productos:","Una lista vacía cuenta como False, así que not productos es True cuando no hay nada.",""],
['        print("La bodega está vacía.")',"Mensaje cuando no hay productos.",""],
["    for i, p in enumerate(productos, start=1):","enumerate entrega la posición y el elemento a la vez; start=1 hace que empiece a contar en 1.",""],
["        print(f\"{i}. {p['nombre']} - {p['stock']} und\")","Muestra cada producto numerado.",""],
[""],
["productos = cargar()","Programa principal: al iniciar carga lo que ya estaba guardado.",""],
["while True:","Ciclo infinito a propósito: el menú se repite hasta que el usuario elija salir.",""],
['    print("\\n1) Agregar  2) Listar  3) Salir")',"\\n es un salto de línea, para separar visualmente cada menú.",""],
['    opcion = input("Opción: ")',"Lee la opción como texto; por eso se compara con \"1\" entre comillas y no con 1.",""],
['    if opcion == "1":',"Si eligió 1…",""],
["        agregar(productos)","…llama a la función agregar.",""],
['    elif opcion == "2":',"Si eligió 2…",""],
["        listar(productos)","…muestra el inventario.",""],
['    elif opcion == "3":',"Si eligió 3…",""],
['        print("¡Hasta luego!")',"…se despide…",""],
["        break","…y rompe el ciclo infinito, lo que termina el programa.",""],
["    else:","Cualquier otra cosa que escriba.",""],
['        print("Opción no válida.")',"Avisa y el ciclo vuelve a mostrar el menú.","Proyecto integrador: agregar opciones 4) Buscar, 5) Registrar salida y 6) Eliminar."]],
run:"1) Agregar  2) Listar  3) Salir\nOpción: 1\nNombre: arroz\nCantidad: 20\n✔ Arroz guardado.\n\n1) Agregar  2) Listar  3) Salir\nOpción: 1\nNombre: sal\nCantidad: diez\n⚠ La cantidad debe ser un número entero.\n\n1) Agregar  2) Listar  3) Salir\nOpción: 2\n1. Arroz - 20 und",
agenda:[["2:00 p. m.","Repaso","Funciones del Día 3: ¿print o return?"],["2:15 p. m.","Errores y try / except","Leer un mensaje de error (Traceback) y atrapar ValueError."],["2:45 p. m.","Módulos","import, os y csv. Cómo buscar en la documentación."],["3:15 p. m.","Archivos","with open, modos \"r\", \"w\" y \"a\", DictReader y DictWriter."],["3:45 p. m.","Taller guiado: bodega","Escribir dia4_bodega.py y abrir el CSV en Excel."],["4:15 p. m.","Descanso","",1],["4:30 p. m.","Proyecto integrador en parejas","Ampliar la bodega con buscar, registrar salida y eliminar."],["5:30 p. m.","Sustentación y evaluación","Cada pareja muestra su programa; quiz final."]],
concepts:[["try / except","Evita que el programa se caiga.","try:\n    n = int(x)\nexcept ValueError:\n    print(\"No es número\")"],["with open","Abre y cierra archivos solo.","with open(\"a.txt\") as f:\n    texto = f.read()"],["CSV","Texto separado por comas; lo abre Excel.","nombre,stock\nArroz,20"],["import","Trae un módulo.","import random"]],
prep:["Mostrar dónde se crea inventario.csv en el explorador de VS Code","Tener Excel o LibreOffice para abrir el CSV","Imprimir o compartir la rúbrica del proyecto","Revisar la guía: ejercicios 4.1 a 4.4 y el proyecto integrador"],
ex:[["Dividir dos números con manejo de errores","Básico"],["Guardar una lista de nombres en un .txt","Básico"],["Leer el CSV y calcular el total de unidades","Intermedio"],["Opción Buscar producto en la bodega","Intermedio"],["Proyecto: opciones de salida de mercancía y eliminar","Proyecto"]],
quiz:[["¿Qué error lanza int(\"diez\")?","",["TypeError","ValueError","NameError","SyntaxError"],1,"El texto no se puede convertir a número entero: ValueError."],["¿Qué hace el modo \"w\" en open()?","",["Lee el archivo","Agrega al final","Crea o sobrescribe el archivo","Borra el archivo"],2,"\"w\" escribe desde cero; \"a\" agrega al final."],["¿Por qué se usa with open(...)?","",["Abre más rápido","Cierra el archivo automáticamente","Es obligatorio en Python","Permite abrir varios a la vez"],1,"Al terminar el bloque with, el archivo se cierra aunque haya un error."],["Al leer un CSV con DictReader, ¿de qué tipo es el stock \"20\"?","",["int","float","str","bool"],2,"Todo lo leído de un archivo es texto; hay que convertirlo con int()."],["¿Qué imprime este código?","try:\n    print(10 / 0)\nexcept ZeroDivisionError:\n    print(\"No se puede\")",["0","Infinito","No se puede","Error y se cierra"],2,"Dividir entre cero lanza ZeroDivisionError, que el except atrapa."]]},
{id:"dia-5",tab:"APIs y Postman",title:"Día 5 · Consumir APIs con Python y Postman",obj:"Conectar los programas con servicios reales de internet: probar tres APIs en Postman y luego consumirlas desde Python con requests.",
goals:["Explicar qué es una API, una petición y una respuesta","Probar peticiones GET y POST en Postman","Consumir APIs desde Python con la librería requests","Leer respuestas JSON como diccionarios y manejar errores de conexión"],
file:"dia5_apis.py",
code:[
["# Día 5 - Consumir tres APIs con la librería requests","Comentario del taller del día.",""],
["import requests","Importa requests, la librería más usada en Python para hablar con APIs. No viene con Python: se instala una vez con pip install requests en la terminal.","Si pip no funciona, prueba python -m pip install requests. En redes con proxy institucional puede requerir configuración."],
[""],
["def clima(lat, lon):","Función que recibe una latitud y una longitud y muestra el clima actual de ese punto.",""],
['    url = "https://api.open-meteo.com/v1/forecast"',"La dirección (endpoint) de la API de Open-Meteo. Es gratuita y no pide clave.","Primero prueba esta misma URL en Postman y luego en el navegador: verán el mismo JSON."],
["    params = {","Diccionario con los parámetros de la consulta. requests los agrega a la URL después del signo ?.","En Postman equivale a la pestaña Params."],
['        "latitude": lat,',"Latitud del lugar. Arauca capital está cerca de 7.08 norte.",""],
['        "longitude": lon,',"Longitud del lugar. Arauca está cerca de -70.76 (oeste).",""],
['        "current": "temperature_2m,relative_humidity_2m,wind_speed_10m",',"Variables que pedimos para el momento actual: temperatura a 2 metros, humedad relativa y velocidad del viento.",""],
['        "timezone": "America/Bogota",',"Hora de Colombia para que la fecha de la respuesta salga en hora local.",""],
["    }","Cierra el diccionario de parámetros.",""],
["    r = requests.get(url, params=params, timeout=10)","Envía una petición GET. r es la respuesta. timeout=10 evita que el programa se quede esperando para siempre si la API no contesta.",""],
["    r.raise_for_status()","Si el código de estado es de error (4xx o 5xx), lanza una excepción en lugar de seguir con datos malos.","Compáralo con Postman: allí el código aparece en verde (200) o rojo (404, 500)."],
['    actual = r.json()["current"]',"r.json() convierte el JSON de la respuesta en un diccionario de Python. De él tomamos la parte current.","Es la misma lista de diccionarios del Día 3, solo que llega de internet."],
["    print(f\"Temperatura: {actual['temperature_2m']} °C\")","Muestra la temperatura leyendo la clave temperature_2m.",""],
["    print(f\"Humedad: {actual['relative_humidity_2m']} %\")","Muestra la humedad relativa.",""],
["    print(f\"Viento: {actual['wind_speed_10m']} km/h\")","Muestra la velocidad del viento; Open-Meteo la da en km/h por defecto.",""],
[""],
["def dolar_en_pesos(dolares):","Segunda API: convierte dólares a pesos con la tasa del día.","Retoma el conversor del ejercicio 1.2, ahora con un dato real."],
['    r = requests.get("https://open.er-api.com/v6/latest/USD", timeout=10)',"Pide las tasas de cambio con base en el dólar. Esta API abierta no pide clave y se actualiza una vez al día.",""],
["    r.raise_for_status()","Revisa que la respuesta no sea un error.",""],
['    tasa = r.json()["rates"]["COP"]',"Dentro de rates hay un diccionario con todas las monedas; tomamos COP, el peso colombiano.",""],
['    print(f"USD {dolares} = ${dolares * tasa:,.0f} COP")',"Multiplica y muestra el resultado con separador de miles.",""],
['    print("Tasas por Exchange Rate API (exchangerate-api.com)")',"Las condiciones de uso de esta API piden dar crédito a la fuente donde se muestren las tasas.","Buen momento para hablar de leer los términos de uso de cualquier API."],
[""],
["def crear_tarea(titulo):","Tercera API: envía datos con POST para crear un recurso.",""],
['    nueva = {"title": titulo, "completed": False, "userId": 1}',"El diccionario con los datos de la tarea nueva.",""],
['    url = "https://jsonplaceholder.typicode.com/todos"',"JSONPlaceholder es una API de práctica: responde como si guardara los datos, pero no los guarda de verdad.","Por eso se puede practicar POST sin dañar nada."],
["    r = requests.post(url, json=nueva, timeout=10)","Envía un POST. json=nueva convierte el diccionario a JSON y agrega el encabezado Content-Type: application/json.","En Postman: método POST, pestaña Body, opción raw y formato JSON."],
['    print("Código de estado:", r.status_code)',"201 significa «creado». 200 es «correcto», 404 «no encontrado».",""],
['    print("Respuesta:", r.json())',"La API devuelve lo que enviamos más un id nuevo.",""],
[""],
["try:","Todo el programa principal va dentro de try por si no hay internet o la API falla.",""],
['    print("=== Clima en Arauca ===")',"Título de la primera sección.",""],
["    clima(7.08, -70.76)","Llama la función con las coordenadas aproximadas de Arauca capital.","Reto: cambia las coordenadas por las de tu municipio."],
['    print("\\n=== Dólar hoy ===")',"Título de la segunda sección.",""],
["    dolar_en_pesos(100)","Convierte 100 dólares.",""],
['    print("\\n=== Crear tarea (POST) ===")',"Título de la tercera sección.",""],
['    crear_tarea("Estudiar APIs con Python")',"Crea una tarea de prueba.",""],
["except requests.exceptions.RequestException as e:","RequestException agrupa todos los errores de red de requests: sin conexión, tiempo agotado o código de error.","as e guarda el error en una variable para mostrarlo."],
['    print("⚠ No se pudo conectar con la API:", e)',"Mensaje amable en lugar de que el programa se cierre con un error largo.","Desconecta el wifi un momento y ejecuta para que lo vean."]],
run:"=== Clima en Arauca ===\nTemperatura: 31.4 °C\nHumedad: 58 %\nViento: 9.7 km/h\n\n=== Dólar hoy ===\nUSD 100 = $350,931 COP\nTasas por Exchange Rate API (exchangerate-api.com)\n\n=== Crear tarea (POST) ===\nCódigo de estado: 201\nRespuesta: {'title': 'Estudiar APIs con Python', 'completed': False, 'userId': 1, 'id': 201}\n\n(Ejemplo: el clima y la tasa cambian cada día.)",
agenda:[["2:00 p. m.","Qué es una API","Cliente, servidor, petición y respuesta. Analogía: el mesero que lleva el pedido a la cocina."],["2:30 p. m.","HTTP y JSON","URL, parámetros, métodos GET y POST, códigos 200, 201, 404 y 500. El JSON se lee como un diccionario."],["3:00 p. m.","Postman","Instalar la app y usar el cliente ligero sin cuenta. GET a Open-Meteo con la pestaña Params; leer Status, Time y Body."],["3:45 p. m.","Python con requests","pip install requests. requests.get, status_code y json(). Clima en Arauca."],["4:15 p. m.","Descanso","",1],["4:30 p. m.","API 2: tasa del dólar","Probar en Postman y luego en Python. El conversor del Día 1 con la tasa real."],["5:00 p. m.","API 3: JSONPlaceholder","GET de una tarea y POST para crear otra: en Postman con Body › raw › JSON, y en Python con json=."],["5:30 p. m.","Del Postman al código y cierre","El botón Code (</>) de Postman genera el código Python-Requests. Quiz de 5 preguntas."]],
concepts:[["API","Puerta para que un programa pida datos a otro.","GET https://open.er-api.com/v6/latest/USD"],["Petición GET","Consultar sin cambiar nada.","r = requests.get(url, params=p)"],["JSON","Texto que Python lee como diccionario.","r.json()[\"rates\"][\"COP\"]"],["Código de estado","Cómo le fue a la petición.","200 bien · 201 creado · 404 no existe"]],
prep:["Probar las tres URLs en el navegador del aula el día anterior (red y proxy institucional)","Instalar Postman en los equipos o tener el instalador en USB","Ejecutar pip install requests en todos los equipos antes de la clase","Preparar una colección de Postman con las tres peticiones para proyectar","Revisar la guía: ejercicios 5.1 a 5.5"],
ex:[["Probar las tres APIs en Postman y registrar código y tiempo","Básico"],["Clima actual de tu municipio","Básico"],["Conversor de pesos a dólares y euros con tasa real","Intermedio"],["Listar las tareas de un usuario con GET y params","Intermedio"],["Reto: menú con las tres APIs que guarda cada consulta en CSV","Reto"]],
quiz:[["¿Qué método HTTP se usa para consultar datos sin modificarlos?","",["POST","GET","DELETE","PUT"],1,"GET pide información; POST envía datos para crear algo."],["¿Qué código de estado indica que un recurso se creó?","",["200","201","404","500"],1,"201 Created. 200 es correcto, 404 no encontrado y 500 error del servidor."],["¿Qué devuelve r.json() en requests?","",["Un texto sin formato","Un diccionario o lista de Python","Un archivo .json","El código de estado"],1,"Convierte el JSON de la respuesta en estructuras de Python."],["En Postman, ¿dónde se escribe el JSON que se envía en un POST?","",["En Params","En Headers","En Body › raw › JSON","En la URL"],2,"Params es para la URL; el cuerpo de un POST va en Body, modo raw, formato JSON."],["¿Qué imprime este código?","datos = {\"current\": {\"temperature_2m\": 31.4}}\nprint(datos[\"current\"][\"temperature_2m\"])",["current","31.4","{'temperature_2m': 31.4}","Error"],1,"Primero se entra a current y luego a temperature_2m: diccionarios dentro de diccionarios."]]}
];

const CALIF={"1": [["Básico", "Tarjeta del aprendiz", "d1e1"], ["Intermedio", "Costo de un transporte", "d1e2"], ["Avanzado", "Cajas para un despacho", "d1e3"]], "2": [["Básico", "¿Mayor de edad?", "d2e1"], ["Intermedio", "Descuento por cantidad", "d2e2"], ["Avanzado", "Revisión de existencias", "d2e3"]], "3": [["Básico", "Notas de un aprendiz", "d3e1"], ["Intermedio", "Función kilos a libras", "d3e2"], ["Avanzado", "Directorio de proveedores", "d3e3"]], "4": [["Básico", "Edad dentro de 5 años", "d4e1"], ["Intermedio", "Registro de despachos", "d4e2"], ["Avanzado", "Valor del inventario", "d4e3"]], "5": [["Básico", "Humedad y viento", "d5e1"], ["Intermedio", "¿Cuántos dólares compro?", "d5e2"], ["Avanzado", "Tareas pendientes de un usuario", "d5e3"]]};
const CALSOL={"d1e1": "# Calificable Día 1 - Básico: Tarjeta del aprendiz\nnombre = input(\"Nombre: \")\nprograma = input(\"Programa: \")\nficha = input(\"Ficha: \")\nprint(f\"Aprendiz: {nombre}\")\nprint(f\"Programa: {programa}\")\nprint(f\"Ficha: {ficha}\")", "d1e2": "# Calificable Día 1 - Intermedio: Costo de un transporte\nkm = float(input(\"Kilómetros: \"))\nprecio = float(input(\"Precio por km: \"))\nprint(f\"Costo total: {km * precio}\")", "d1e3": "# Calificable Día 1 - Avanzado: Cajas para un despacho\nunidades = int(input(\"Unidades: \"))\npor_caja = int(input(\"Unidades por caja: \"))\nprint(f\"Cajas completas: {unidades // por_caja}\")\nprint(f\"Unidades sueltas: {unidades % por_caja}\")", "d2e1": "# Calificable Día 2 - Básico: ¿Mayor de edad?\nedad = int(input(\"Edad: \"))\nif edad >= 18:\n    print(\"Es mayor de edad\")\nelse:\n    print(\"Es menor de edad\")", "d2e2": "# Calificable Día 2 - Intermedio: Descuento por cantidad\ncantidad = int(input(\"Cantidad: \"))\nprecio = int(input(\"Precio unitario: \"))\nif cantidad >= 100:\n    descuento = 15\nelif cantidad >= 50:\n    descuento = 10\nelif cantidad >= 10:\n    descuento = 5\nelse:\n    descuento = 0\nsubtotal = cantidad * precio\ntotal = subtotal - subtotal * descuento / 100\nprint(f\"Descuento: {descuento}%\")\nprint(f\"Total: {total}\")", "d2e3": "# Calificable Día 2 - Avanzado: Revisión de existencias\nn = int(input(\"Productos a revisar: \"))\ntotal = 0\nbajos = 0\nfor i in range(1, n + 1):\n    stock = int(input(f\"Stock {i}: \"))\n    total += stock\n    if stock < 10:\n        bajos += 1\nprint(f\"Total: {total}\")\nprint(f\"Bajo stock: {bajos}\")", "d3e1": "# Calificable Día 3 - Básico: Notas de un aprendiz\nnotas = []\nfor i in range(1, 5):\n    notas.append(float(input(f\"Nota {i}: \")))\nprint(\"Notas:\", notas)\nprint(f\"Promedio: {sum(notas) / len(notas):.1f}\")", "d3e2": "# Calificable Día 3 - Intermedio: Función kilos a libras\ndef kg_a_libras(kg):\n    return kg * 2.20462\n\nkilos = float(input(\"Kilos: \"))\nprint(f\"Libras: {kg_a_libras(kilos):.2f}\")", "d3e3": "# Calificable Día 3 - Avanzado: Directorio de proveedores\nproveedores = {\"arroz\": \"Molino Arauca\", \"aceite\": \"Grasas del Llano\", \"panela\": \"Trapiche Tame\"}\n\ndef proveedor_de(producto):\n    if producto in proveedores:\n        return proveedores[producto]\n    return \"Sin proveedor\"\n\nproducto = input(\"Producto: \").strip().lower()\nprint(f\"Proveedor: {proveedor_de(producto)}\")", "d4e1": "# Calificable Día 4 - Básico: Edad dentro de 5 años\ntry:\n    edad = int(input(\"Edad: \"))\n    if edad < 0:\n        print(\"La edad no puede ser negativa\")\n    else:\n        print(f\"En 5 años tendrás {edad + 5} años\")\nexcept ValueError:\n    print(\"Escribe un número entero\")", "d4e2": "# Calificable Día 4 - Intermedio: Registro de despachos\nwith open(\"despachos.txt\", \"a\", encoding=\"utf-8\") as f:\n    for i in range(2):\n        f.write(input(\"Destino: \") + \"\\n\")\nwith open(\"despachos.txt\", encoding=\"utf-8\") as f:\n    lineas = f.readlines()\nprint(f\"Total de despachos: {len(lineas)}\")", "d4e3": "# Calificable Día 4 - Avanzado: Valor del inventario\nimport csv\nimport os\n\nif not os.path.exists(\"productos.csv\"):\n    print(\"No existe el archivo\")\nelse:\n    total = 0\n    errores = 0\n    mayor_valor = -1\n    mas_valioso = \"\"\n    with open(\"productos.csv\", newline=\"\", encoding=\"utf-8\") as f:\n        for fila in csv.DictReader(f):\n            try:\n                valor = int(fila[\"cantidad\"]) * float(fila[\"precio\"])\n            except ValueError:\n                errores += 1\n                continue\n            total += valor\n            if valor > mayor_valor:\n                mayor_valor = valor\n                mas_valioso = fila[\"nombre\"]\n    print(f\"Valor total: {total:.0f}\")\n    print(f\"Más valioso: {mas_valioso}\")\n    print(f\"Filas con error: {errores}\")", "d5e1": "# Calificable Día 5 - Básico: Humedad y viento\nimport requests\nlat = float(input(\"Latitud: \"))\nlon = float(input(\"Longitud: \"))\nparams = {\"latitude\": lat, \"longitude\": lon, \"current\": \"relative_humidity_2m,wind_speed_10m\"}\nr = requests.get(\"https://api.open-meteo.com/v1/forecast\", params=params, timeout=10)\nr.raise_for_status()\nactual = r.json()[\"current\"]\nprint(f\"Humedad: {actual['relative_humidity_2m']} %\")\nprint(f\"Viento: {actual['wind_speed_10m']} km/h\")", "d5e2": "# Calificable Día 5 - Intermedio: ¿Cuántos dólares compro?\nimport requests\npesos = float(input(\"Pesos: \"))\nr = requests.get(\"https://open.er-api.com/v6/latest/USD\", timeout=10)\ntasa = r.json()[\"rates\"][\"COP\"]\nprint(f\"Puedes comprar USD {pesos / tasa:.2f}\")", "d5e3": "# Calificable Día 5 - Avanzado: Tareas pendientes de un usuario\nimport requests\nusuario = input(\"Usuario: \")\ntry:\n    r = requests.get(\"https://jsonplaceholder.typicode.com/todos\", params={\"userId\": usuario}, timeout=10)\n    tareas = r.json()\n    pendientes = [t for t in tareas if not t[\"completed\"]]\n    print(f\"Pendientes: {len(pendientes)}\")\n    if pendientes:\n        print(f\"Primera pendiente: {pendientes[0]['title']}\")\nexcept requests.exceptions.RequestException:\n    print(\"No se pudo conectar\")"};
const EXTRA={"1": [{"tab": "Básico", "file": "d1e1.py", "titulo": "Saludo personalizado", "enunciado": "Pide el nombre y la ciudad del aprendiz. Muestra el mensaje: Hola, NOMBRE de CIUDAD. ¡Bienvenido al curso de Python!", "code": [["# Día 1 - Básico: Saludo personalizado", "Comentario con el día, el nivel y el nombre del ejercicio.", ""], ["nombre = input(\"Nombre: \")", "input() muestra «Nombre: », espera lo que escriba el aprendiz y lo guarda como texto en la variable nombre.", ""], ["ciudad = input(\"Ciudad: \")", "Igual que la línea anterior, pero guarda la ciudad.", ""], ["print(f\"Hola, {nombre} de {ciudad}. ¡Bienvenido al curso de Python!\")", "Una f-string arma el saludo metiendo las dos variables entre llaves.", "Errores típicos: olvidar la f antes de las comillas, o escribir {Nombre} con mayúscula cuando la variable es nombre."]], "run": "Nombre: Ana\nCiudad: Arauca\nHola, Ana de Arauca. ¡Bienvenido al curso de Python!"}, {"tab": "Intermedio", "file": "d1e2.py", "titulo": "Área y perímetro de una bodega", "enunciado": "Pide el largo y el ancho de una bodega en metros (pueden tener decimales). Muestra el área (largo × ancho) y el perímetro (2 × largo + 2 × ancho).", "code": [["# Día 1 - Intermedio: Área y perímetro de una bodega", "Comentario del ejercicio.", ""], ["largo = float(input(\"Largo (m): \"))", "Pide el largo y lo convierte con float() para aceptar decimales como 4.5.", "Si usan int(), el programa falla con 4.5: la plataforma lo muestra como ValueError."], ["ancho = float(input(\"Ancho (m): \"))", "Pide el ancho, también como decimal.", ""], ["print(f\"Área: {largo * ancho} m²\")", "Calcula el área dentro de la f-string (largo × ancho) y la muestra con su unidad.", "Python permite hacer la operación directamente dentro de las llaves."], ["print(f\"Perímetro: {2 * largo + 2 * ancho} m\")", "Calcula el perímetro: dos veces el largo más dos veces el ancho.", "Recuerda el orden de operaciones: primero las multiplicaciones, luego la suma."]], "run": "Largo (m): 4.5\nAncho (m): 2\nÁrea: 9.0 m²\nPerímetro: 13.0 m"}, {"tab": "Avanzado", "file": "d1e3.py", "titulo": "Tiempo de despacho", "enunciado": "Pide el tiempo total de un despacho en minutos (número entero) y muéstralo en horas y minutos con el formato: N horas y M minutos.", "code": [["# Día 1 - Avanzado: Tiempo de despacho", "Comentario del ejercicio.", ""], ["minutos = int(input(\"Minutos totales: \"))", "Pide los minutos y los convierte a entero con int().", ""], ["print(f\"{minutos // 60} horas y {minutos % 60} minutos\")", "minutos // 60 da las horas completas y minutos % 60 los minutos que sobran. Ambos van dentro de la f-string.", "Hazlo primero en el tablero: 135 // 60 = 2 y 135 % 60 = 15."]], "run": "Minutos totales: 135\n2 horas y 15 minutos"}], "2": [{"tab": "Básico", "file": "d2e1.py", "titulo": "Par o impar", "enunciado": "Pide un número entero y muestra si es par o impar con el formato: N es par / N es impar.", "code": [["# Día 2 - Básico: Par o impar", "Comentario del ejercicio.", ""], ["n = int(input(\"Número: \"))", "Pide el número como entero.", ""], ["if n % 2 == 0:", "Si el residuo de dividir entre 2 es 0, el número es par.", "== compara; un solo = asigna. Es el error más común del Día 2."], ["    print(f\"{n} es par\")", "Este print está indentado: solo se ejecuta si la condición es verdadera.", ""], ["else:", "else cubre todos los demás casos: el número es impar.", ""], ["    print(f\"{n} es impar\")", "Mensaje para los impares.", ""]], "run": "Número: 8\n8 es par"}, {"tab": "Intermedio", "file": "d2e2.py", "titulo": "Clasificar una nota", "enunciado": "Pide una nota de 0 a 5 (puede tener decimales). Si está fuera de ese rango muestra «Nota inválida»; si es 3.0 o más, «Aprobado»; si no, «No aprobado».", "code": [["# Día 2 - Intermedio: Clasificar una nota", "Comentario del ejercicio.", ""], ["nota = float(input(\"Nota: \"))", "Pide la nota como decimal.", ""], ["if nota < 0 or nota > 5:", "Primero se revisa el caso inválido: menor que 0 o mayor que 5. or es verdadero si se cumple cualquiera de las dos.", "El orden importa: si se revisa primero «>= 3.0», una nota de 7 diría Aprobado."], ["    print(\"Nota inválida\")", "Mensaje para notas fuera de rango.", ""], ["elif nota >= 3.0:", "elif solo se revisa si la condición anterior fue falsa: aquí la nota ya está entre 0 y 5.", ""], ["    print(\"Aprobado\")", "Mensaje de aprobado.", ""], ["else:", "Lo que queda: notas entre 0 y menos de 3.0.", ""], ["    print(\"No aprobado\")", "Mensaje de no aprobado.", ""]], "run": "Nota: 4.5\nAprobado"}, {"tab": "Avanzado", "file": "d2e3.py", "titulo": "Sumar hasta que escriba 0", "enunciado": "Pide números enteros uno tras otro hasta que el usuario escriba 0. Al final muestra «Cantidad: N» (sin contar el 0) y «Suma: S».", "code": [["# Día 2 - Avanzado: Sumar hasta que escriba 0", "Comentario del ejercicio.", ""], ["suma = 0", "Acumulador de la suma: empieza en 0.", ""], ["cantidad = 0", "Contador de cuántos números se escribieron.", ""], ["while True:", "Ciclo infinito a propósito: se repite hasta que encuentre un break.", "Sin el break, el programa nunca termina; la plataforma avisa a los 10 segundos."], ["    n = int(input(\"Número (0 para terminar): \"))", "En cada vuelta pide un número.", ""], ["    if n == 0:", "Si el número es 0, es la señal para terminar.", ""], ["        break", "break sale del ciclo sin sumar el 0.", ""], ["    suma += n", "Suma el número al acumulador (es lo mismo que suma = suma + n).", ""], ["    cantidad += 1", "Aumenta el contador en 1.", ""], ["print(f\"Cantidad: {cantidad}\")", "Fuera del ciclo (sin sangría): muestra la cantidad.", ""], ["print(f\"Suma: {suma}\")", "Muestra la suma total.", ""]], "run": "Número (0 para terminar): 10\nNúmero (0 para terminar): 25\nNúmero (0 para terminar): 5\nNúmero (0 para terminar): 0\nCantidad: 3\nSuma: 40"}], "3": [{"tab": "Básico", "file": "d3e1.py", "titulo": "Lista de compras", "enunciado": "Crea una lista vacía, pide 3 productos con un for y agrégalos con append(). Muestra la lista y la línea «Total de productos: N».", "code": [["# Día 3 - Básico: Lista de compras", "Comentario del ejercicio.", ""], ["compras = []", "Crea una lista vacía.", ""], ["for i in range(1, 4):", "range(1, 4) da 1, 2 y 3: el ciclo se repite tres veces.", ""], ["    compras.append(input(f\"Producto {i}: \"))", "Pide un producto y lo agrega al final de la lista con append(). La f-string numera la pregunta.", "Versión en dos pasos para explicar: producto = input(...) y luego compras.append(producto)."], ["print(\"Tu lista:\", compras)", "Muestra la lista completa con sus corchetes.", ""], ["print(\"Total de productos:\", len(compras))", "len() cuenta cuántos elementos tiene la lista.", ""]], "run": "Producto 1: leche\nProducto 2: pan\nProducto 3: café\nTu lista: ['leche', 'pan', 'café']\nTotal de productos: 3"}, {"tab": "Intermedio", "file": "d3e2.py", "titulo": "Función precio con IVA", "enunciado": "Escribe la función precio_con_iva(precio, tasa=0.19) que devuelva (return) el precio con el IVA incluido. Luego pide un precio y muestra «Total con IVA: X».", "code": [["# Día 3 - Intermedio: Función precio con IVA", "Comentario del ejercicio.", ""], ["def precio_con_iva(precio, tasa=0.19):", "Define la función con dos parámetros. tasa=0.19 es un valor por defecto: si no se envía, vale 19 %.", ""], ["    return precio * (1 + tasa)", "return devuelve el precio con IVA a quien llamó la función.", "Si usan print en lugar de return, la plataforma lo detecta: la función devuelve None."], [""], ["precio = float(input(\"Precio: \"))", "Pide el precio como decimal.", ""], ["print(f\"Total con IVA: {precio_con_iva(precio):,.0f}\")", "Llama la función y muestra el resultado con separador de miles y sin decimales.", "Reto: llamar precio_con_iva(precio, 0.05) para un IVA del 5 %."]], "run": "Precio: 10000\nTotal con IVA: 11,900"}, {"tab": "Avanzado", "file": "d3e3.py", "titulo": "Buscar producto por código", "enunciado": "Copia esta lista al inicio de tu programa:\n\ninventario = [\n    {\"codigo\": \"A01\", \"nombre\": \"Arroz\", \"stock\": 40},\n    {\"codigo\": \"A02\", \"nombre\": \"Aceite\", \"stock\": 8},\n    {\"codigo\": \"A03\", \"nombre\": \"Panela\", \"stock\": 3},\n]\n\nEscribe la función buscar(productos, codigo) que devuelva el diccionario del producto o None si no existe. Pide un código (acepta minúsculas) y muestra «NOMBRE: STOCK und» o «No existe».", "code": [["# Día 3 - Avanzado: Buscar producto por código", "Comentario del ejercicio.", ""], ["inventario = [", "Abre la lista del inventario.", ""], ["    {\"codigo\": \"A01\", \"nombre\": \"Arroz\", \"stock\": 40},", "Cada producto es un diccionario con código, nombre y stock.", ""], ["    {\"codigo\": \"A02\", \"nombre\": \"Aceite\", \"stock\": 8},", "Segundo producto.", ""], ["    {\"codigo\": \"A03\", \"nombre\": \"Panela\", \"stock\": 3},", "Tercer producto.", ""], ["]", "Cierra la lista.", ""], [""], ["def buscar(productos, codigo):", "Define la función buscar con la lista y el código que se busca.", ""], ["    for p in productos:", "Recorre los productos uno por uno.", ""], ["        if p[\"codigo\"] == codigo:", "Compara el código del producto con el que se busca.", ""], ["            return p", "Si coincide, devuelve el diccionario y la función termina ahí mismo.", ""], ["    return None", "Si el ciclo terminó sin encontrarlo, devuelve None (nada).", "Ojo con la sangría: este return va al nivel del for, no dentro del if."], [""], ["c = input(\"Código: \").strip().upper()", "Pide el código. strip() quita espacios y upper() lo pasa a mayúsculas, así «a02» funciona igual que «A02».", ""], ["p = buscar(inventario, c)", "Llama la función y guarda lo que devuelve.", ""], ["if p is None:", "is None revisa si no se encontró nada.", ""], ["    print(\"No existe\")", "Mensaje cuando el código no existe.", ""], ["else:", "Si sí se encontró…", ""], ["    print(f\"{p['nombre']}: {p['stock']} und\")", "…muestra su nombre y stock leyendo las claves del diccionario.", "Dentro de una f-string con comillas dobles, las claves van con comillas simples."]], "run": "Código: A02\nAceite: 8 und"}], "4": [{"tab": "Básico", "file": "d4e1.py", "titulo": "División segura", "enunciado": "Pide dos números y muestra «Resultado: X». Si el usuario escribe letras, muestra «Debes escribir números»; si el divisor es 0, «No se puede dividir entre cero». El programa nunca debe cerrarse con error.", "code": [["# Día 4 - Básico: División segura", "Comentario del ejercicio.", ""], ["try:", "try intenta ejecutar el bloque; si algo falla, salta al except correspondiente.", ""], ["    a = float(input(\"Dividendo: \"))", "Pide el dividendo. Si escriben letras, float() lanza ValueError.", ""], ["    b = float(input(\"Divisor: \"))", "Pide el divisor.", ""], ["    print(f\"Resultado: {a / b}\")", "Divide y muestra el resultado. Si el divisor es 0, se lanza ZeroDivisionError.", ""], ["except ValueError:", "Atrapa el error de letras en lugar de números.", ""], ["    print(\"Debes escribir números\")", "Mensaje amable para ese error.", ""], ["except ZeroDivisionError:", "Atrapa la división entre cero.", "Cada except atrapa un error distinto: así el mensaje es preciso."], ["    print(\"No se puede dividir entre cero\")", "Mensaje para la división entre cero.", ""]], "run": "Dividendo: 10\nDivisor: 4\nResultado: 2.5"}, {"tab": "Intermedio", "file": "d4e2.py", "titulo": "Lista de asistentes en un archivo", "enunciado": "Pide 3 nombres y guárdalos, uno por línea, en el archivo asistentes.txt usando el modo \"w\" (así el archivo empieza vacío). Después lee el archivo, muestra los nombres y la línea «Total en archivo: N» con la cantidad de líneas leídas.", "code": [["# Día 4 - Intermedio: Lista de asistentes en un archivo", "Comentario del ejercicio.", ""], ["with open(\"asistentes.txt\", \"w\", encoding=\"utf-8\") as f:", "Abre (o crea) asistentes.txt en modo \"w\": empieza vacío cada vez. with lo cierra solo al terminar.", "Con \"a\" se agregaría al final y el total saldría mayor que 3: la plataforma lo detecta."], ["    for i in range(3):", "Repite tres veces.", ""], ["        f.write(input(\"Nombre: \") + \"\\n\")", "Pide un nombre y lo escribe en el archivo con un salto de línea al final.", ""], ["with open(\"asistentes.txt\", encoding=\"utf-8\") as f:", "Vuelve a abrir el archivo, ahora para leerlo (modo \"r\" por defecto).", ""], ["    lineas = f.readlines()", "readlines() devuelve una lista con todas las líneas.", ""], ["for l in lineas:", "Recorre las líneas leídas.", ""], ["    print(l.strip())", "strip() quita el salto de línea antes de mostrar cada nombre.", ""], ["print(f\"Total en archivo: {len(lineas)}\")", "len(lineas) dice cuántas líneas tiene el archivo.", ""]], "run": "Nombre: Ana\nNombre: Luis\nNombre: Marta\nAna\nLuis\nMarta\nTotal en archivo: 3"}, {"tab": "Avanzado", "file": "d4e3.py", "titulo": "Resumen del inventario CSV", "enunciado": "Lee el archivo inventario.csv (columnas nombre,stock) con el módulo csv y muestra tres líneas: «Productos: N», «Unidades: U» (suma del stock) y «Stock bajo: …» con los nombres de los productos con menos de 10 unidades, separados por coma y espacio. Si el archivo no existe, muestra «No existe el archivo».", "code": [["# Día 4 - Avanzado: Resumen del inventario CSV", "Comentario del ejercicio.", ""], ["import csv", "Módulo para leer archivos CSV.", ""], ["import os", "Módulo para preguntar si un archivo existe.", ""], [""], ["if not os.path.exists(\"inventario.csv\"):", "Si el archivo no existe…", ""], ["    print(\"No existe el archivo\")", "…muestra un mensaje en lugar de cerrarse con error.", "Otra forma válida: try / except FileNotFoundError."], ["else:", "Si existe, continúa.", ""], ["    with open(\"inventario.csv\", newline=\"\", encoding=\"utf-8\") as f:", "Abre el CSV para leerlo.", ""], ["        productos = list(csv.DictReader(f))", "DictReader convierte cada fila en un diccionario con las claves nombre y stock.", ""], ["    total = sum(int(p[\"stock\"]) for p in productos)", "Suma todo el stock. int() es necesario porque del archivo todo llega como texto.", "Versión para explicar: total = 0 y un for que va sumando."], ["    bajos = [p[\"nombre\"] for p in productos if int(p[\"stock\"]) < 10]", "Una comprensión de lista: guarda los nombres de los productos con menos de 10 unidades.", ""], ["    print(f\"Productos: {len(productos)}\")", "Cantidad de productos.", ""], ["    print(f\"Unidades: {total}\")", "Total de unidades.", ""], ["    print(\"Stock bajo: \" + \", \".join(bajos))", "\", \".join() une los nombres separados por coma y espacio.", ""]], "run": "Productos: 3\nUnidades: 57\nStock bajo: Azucar"}], "5": [{"tab": "Básico", "file": "d5e1.py", "titulo": "Clima actual", "enunciado": "Pide la latitud y la longitud de un lugar. Consulta https://api.open-meteo.com/v1/forecast con requests.get, enviando en params latitude, longitude y current=\"temperature_2m\". Muestra «Temperatura: X °C» con el valor de r.json()[\"current\"][\"temperature_2m\"].", "code": [["# Día 5 - Básico: Clima actual", "Comentario del ejercicio.", ""], ["import requests", "Importa requests (en el computador se instala con pip install requests).", "En la plataforma la API se simula; en VS Code consulta el clima real."], ["lat = float(input(\"Latitud: \"))", "Pide la latitud como decimal.", ""], ["lon = float(input(\"Longitud: \"))", "Pide la longitud.", ""], ["params = {\"latitude\": lat, \"longitude\": lon, \"current\": \"temperature_2m\"}", "Diccionario de parámetros que requests agrega a la URL después del signo ?.", "En Postman es la pestaña Params."], ["r = requests.get(\"https://api.open-meteo.com/v1/forecast\", params=params, timeout=10)", "Petición GET a Open-Meteo. timeout=10 evita esperar para siempre.", ""], ["r.raise_for_status()", "Si la API responde con error (4xx o 5xx), lanza una excepción.", ""], ["print(f\"Temperatura: {r.json()['current']['temperature_2m']} °C\")", "r.json() convierte la respuesta en diccionario; se entra a current y luego a temperature_2m.", ""]], "run": "Latitud: 7.08\nLongitud: -70.76\nTemperatura: 31.4 °C"}, {"tab": "Intermedio", "file": "d5e2.py", "titulo": "Conversor con la tasa del día", "enunciado": "Pide una cantidad en pesos colombianos. Consulta https://open.er-api.com/v6/latest/COP y, con las tasas de r.json()[\"rates\"], muestra «USD X» y «EUR Y» con dos decimales.", "code": [["# Día 5 - Intermedio: Conversor con la tasa del día", "Comentario del ejercicio.", ""], ["import requests", "Importa requests.", ""], ["pesos = float(input(\"Pesos: \"))", "Pide la cantidad en pesos.", ""], ["r = requests.get(\"https://open.er-api.com/v6/latest/COP\", timeout=10)", "Pide las tasas de cambio con base en el peso colombiano (COP).", ""], ["tasas = r.json()[\"rates\"]", "De la respuesta toma el diccionario rates, con todas las monedas.", ""], ["print(f\"USD {pesos * tasas['USD']:,.2f}\")", "Multiplica por la tasa del dólar y muestra con dos decimales.", ""], ["print(f\"EUR {pesos * tasas['EUR']:,.2f}\")", "Lo mismo con el euro.", "Recuerda dar crédito a Exchange Rate API donde se muestren sus tasas."]], "run": "Pesos: 1000000\nUSD 250.00\nEUR 220.00"}, {"tab": "Avanzado", "file": "d5e3.py", "titulo": "Crear una tarea con POST", "enunciado": "Pide el título de una tarea y envíala con requests.post a https://jsonplaceholder.typicode.com/todos usando json={\"title\": titulo, \"completed\": False, \"userId\": 1}. Muestra «Código: X» con r.status_code e «Id: Y» con el id que devuelve la API. Si no hay conexión, muestra «No se pudo conectar» (usa try / except requests.exceptions.RequestException).", "code": [["# Día 5 - Avanzado: Crear una tarea con POST", "Comentario del ejercicio.", ""], ["import requests", "Importa requests.", ""], ["titulo = input(\"Título: \")", "Pide el título de la tarea.", ""], ["nueva = {\"title\": titulo, \"completed\": False, \"userId\": 1}", "Diccionario con los datos que se van a enviar.", ""], ["try:", "try protege la petición por si no hay internet.", ""], ["    r = requests.post(\"https://jsonplaceholder.typicode.com/todos\", json=nueva, timeout=10)", "Envía un POST. json=nueva convierte el diccionario a JSON y agrega el encabezado correcto.", "En Postman: método POST, Body › raw › JSON."], ["    print(\"Código:\", r.status_code)", "Muestra el código de estado: 201 significa «creado».", ""], ["    print(\"Id:\", r.json()[\"id\"])", "Muestra el id que asignó la API a la tarea nueva.", ""], ["except requests.exceptions.RequestException:", "RequestException atrapa cualquier error de red.", ""], ["    print(\"No se pudo conectar\")", "Mensaje cuando no hay conexión.", ""]], "run": "Título: Estudiar APIs\nCódigo: 201\nId: 201"}]};
const EVAL={id:"evaluacion",tab:"Evaluación"};
const CONS={id:"consolidado",tab:"Consolidado"};
const ALL=[...DAYS,EVAL];
let vista="dia";
const KW=/^(import|from|def|return|if|elif|else|while|for|in|break|continue|try|except|with|as|not|and|or|is|True|False|None)$/;
const BI=/^(print|input|int|float|str|list|len|range|open|enumerate|type|requests)$/;
const esc=s=>String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
function hl(line){
  const re=/(#.*$)|(f?"(?:[^"\\]|\\.)*"|f?'(?:[^'\\]|\\.)*')|(\b\d+(?:\.\d+)?\b)|([A-Za-z_]\w*)/g;
  let out="",last=0,m;
  while((m=re.exec(line))){
    out+=esc(line.slice(last,m.index));
    if(m[1])out+=`<span class="c">${esc(m[1])}</span>`;
    else if(m[2])out+=`<span class="s">${esc(m[2])}</span>`;
    else if(m[3])out+=`<span class="nm">${esc(m[3])}</span>`;
    else{const w=m[4];out+=KW.test(w)?`<span class="k">${w}</span>`:BI.test(w)?`<span class="b">${w}</span>`:esc(w)}
    last=re.lastIndex;
  }
  return out+esc(line.slice(last));
}
const store={get(k,d){try{return JSON.parse(localStorage.getItem(k))??d}catch(e){return d}},set(k,v){try{localStorage.setItem(k,JSON.stringify(v))}catch(e){}}};
const answers={};
const tabs=document.getElementById("tabs"),day=document.getElementById("day");
tabs.innerHTML=ALL.map((d,i)=>`<a href="#${d.id}" data-id="${d.id}">${i<DAYS.length?`<span class="n">${i+1}</span>`:""}${d.tab}</a>`).join("")+`<a class="ingresar" href="/instructor/panel">Panel de notas ›</a>`;

function quizHTML(d,qs,key){
  const a=answers[key]||{};
  const got=Object.entries(a).filter(([i,v])=>qs[i][3]===v).length;
  return `<div class="quiz"><div class="qhead"><h3>Quiz${d?` del ${d.title.split(" ·")[0]}`:` final: ${qs.length} preguntas`}</h3><span class="score" aria-live="polite">${got} de ${qs.length}</span><button class="reset" data-reset="${key}">Reiniciar</button></div>`+
  qs.map((q,i)=>{const sel=a[i];const done=sel!==undefined;return `<div class="q"><p>${i+1}. ${esc(q[0])}</p>${q[1]?`<pre>${esc(q[1])}</pre>`:""}<div class="opts">${q[2].map((o,j)=>`<button data-q="${key}|${i}|${j}" ${done?"disabled":""} class="${done&&j===q[3]?"ok":done&&j===sel?"no":""}">${esc(o)}</button>`).join("")}</div>${done?`<div class="why">${sel===q[3]?"Correcto.":"Incorrecto."} ${esc(q[4])}</div>`:""}</div>`}).join("")+`</div>`;
}

let cur=0,dd=null;
let af=null,fileIdx=0;
function filesOf(d){return [{tab:"Taller guiado",file:d.file,code:d.code,run:d.run},...(EXTRA[d.id.split("-")[1]]||[])]}
function renderDay(d){
  if(!dd||dd.id!==d.id)fileIdx=0;
  dd=d;
  const prepKey="prep-"+d.id,done=store.get(prepKey,[]);
  day.innerHTML=`<div class="hero"><div><h2>${esc(d.title)}</h2><p class="obj">${esc(d.obj)}</p></div><div class="goal"><b>Al terminar, el aprendiz podrá:</b><ul>${d.goals.map(g=>`<li>${esc(g)}</li>`).join("")}</ul></div></div>
  <div id="ide-wrap"></div>
  <div class="grid3"><div><h3>Agenda de la jornada</h3><ol class="ag">${d.agenda.map(a=>`<li class="${a[3]?"brk":""}"><span class="t">${a[0]}</span><div><b>${esc(a[1])}</b>${a[2]?`<span>${esc(a[2])}</span>`:""}</div></li>`).join("")}</ol></div>
  <div><div class="card chk"><h3>Lista de preparación</h3>${d.prep.map((p,i)=>`<label><input type="checkbox" data-p="${i}" ${done.includes(i)?"checked":""}><span>${esc(p)}</span></label>`).join("")}</div>
  <div class="card ex"><h3>Ejercicios calificables en la plataforma</h3><ol>${CALIF[d.id.split("-")[1]].map(e=>`<li>${esc(e[1])}<em>${esc(e[0])}</em>${CALSOL[e[2]]?`<details class="solcal"><summary>Ver solución (solo instructor)</summary><pre>${esc(CALSOL[e[2]])}</pre></details>`:""}</li>`).join("")}</ol><p class="mini">Distintos a los resueltos del editor, sobre el mismo tema. 10 puntos cada uno + quiz de 10 puntos = 40 puntos del día.</p></div>
  <div class="card ex"><h3>Ejercicios de práctica de la guía</h3><ol>${d.ex.map(e=>`<li>${esc(e[0])}<em>${e[1]}</em></li>`).join("")}</ol></div></div></div>
  <h3 style="margin-top:12px">Conceptos clave</h3><div class="cn">${d.concepts.map(c=>`<div><b>${esc(c[0])}</b><br><span>${esc(c[1])}</span><code>${esc(c[2])}</code></div>`).join("")}</div>
  ${d.quiz.length?quizHTML(d,d.quiz,d.id):""}`;
  renderIde(fileIdx);
  day.querySelectorAll("[data-p]").forEach(c=>c.addEventListener("change",()=>{store.set(prepKey,[...day.querySelectorAll("[data-p]:checked")].map(x=>+x.dataset.p))}));
}
function renderIde(k){
  const fs=filesOf(dd);fileIdx=k;af=fs[k];
  if(af.publico){
    document.getElementById("ide-wrap").innerHTML=`<div class="ftabs" role="tablist" aria-label="Taller y ejercicios del día">${fs.map((f,i)=>`<button role="tab" type="button" data-f="${i}" aria-selected="${i===k}">${i===0?"Taller guiado":"Ejercicio "+i+" · "+esc(f.tab)}</button>`).join("")}</div>
    <div class="enun pub"><span class="nivelp">${esc(af.tab)} · vale 10 puntos</span><h3 style="margin:6px 0 4px">${esc(af.titulo)}</h3><p>${esc(af.enunciado)}</p>
    <div class="mini" style="margin-top:10px">Ejemplo de ejecución:</div><pre class="ejpub">${esc(af.ejemplo)}</pre>
    <details style="margin-top:10px"><summary>Ver pista</summary><p>${esc(af.pista)}</p></details>
    <p class="mini">Escríbelo en Visual Studio Code, pruébalo en la terminal y entrega tu archivo <code>.py</code> en la plataforma: se prueba con varios casos y suma puntos.</p>
    <a class="entregar" href="/ingresar">Entregar en la plataforma ›</a></div>`;
    document.querySelectorAll("[data-f]").forEach(b=>b.addEventListener("click",()=>renderIde(+b.dataset.f)));
    return;
  }
  const lines=af.code;
  const first=lines.findIndex(l=>l[1]);cur=first;
  document.getElementById("ide-wrap").innerHTML=`${fs.length>1?`<div class="ftabs" role="tablist" aria-label="Programas del día">${fs.map((f,i)=>`<button role="tab" type="button" data-f="${i}" aria-selected="${i===k}">${i===0?"Taller guiado":"Resuelto "+i+" · "+esc(f.tab)}</button>`).join("")}</div>`:""}
  ${af.enunciado?`<div class="enun"><b>${esc(af.titulo)}</b><p>${esc(af.enunciado)}</p><span>Ejercicio resuelto: estúdialo línea por línea. En la plataforma tendrás tres ejercicios nuevos sobre este mismo tema.</span></div>`:""}
  <div class="ide"><div class="bar"><span class="dots"><i></i><i></i><i></i></span><span class="file">${esc(af.file)}</span><span class="sp"></span><button class="cbtn" id="copy">Copiar código</button></div>
  <div class="code" id="code" role="list">${lines.map((l,i)=>`<div class="ln${l[1]?"":" blank"}" data-i="${i}" role="listitem" ${l[1]?'tabindex="0"':""}><span class="no">${i+1}</span><code>${hl(l[0])||" "}</code></div>`).join("")}</div>
  <div class="exp" id="exp" aria-live="polite"></div>
  <div class="run"><b>Salida de ejemplo en la terminal</b>\n${esc(af.run)}</div></div>`;
  document.querySelectorAll("[data-f]").forEach(b=>b.addEventListener("click",()=>renderIde(+b.dataset.f)));
  document.getElementById("copy").addEventListener("click",e=>{const b=e.currentTarget;navigator.clipboard.writeText(lines.map(l=>l[0]).join("\n")+"\n").then(()=>{b.textContent="Copiado ✔"},()=>{b.textContent="Selecciona y copia"});setTimeout(()=>b.textContent="Copiar código",1800)});
  showLine(first,false);
}
function showLine(i,scroll){
  const lines=af.code;if(!lines[i]||!lines[i][1])return;cur=i;
  day.querySelectorAll(".ln").forEach(n=>n.classList.toggle("on",+n.dataset.i===i));
  const idx=lines.map((l,k)=>l[1]?k:-1).filter(k=>k>=0),pos=idx.indexOf(i);
  document.getElementById("exp").innerHTML=`<span class="tag">Línea ${i+1} · ${pos+1} de ${idx.length}</span><pre>${esc(lines[i][0].trim())}</pre><p>${esc(lines[i][1])}</p>${lines[i][2]?`<p class="tip">Para el instructor: ${esc(lines[i][2])}</p>`:""}<div class="nav2"><button id="pv" ${pos===0?"disabled":""}>← Anterior</button><button id="nx" ${pos===idx.length-1?"disabled":""}>Siguiente →</button></div>`;
  document.getElementById("pv").onclick=()=>showLine(idx[pos-1],true);
  document.getElementById("nx").onclick=()=>showLine(idx[pos+1],true);
  if(scroll){const n=day.querySelector(`.ln[data-i="${i}"]`),box=document.getElementById("code");box.scrollTop=n.offsetTop-box.clientHeight/2}
}

const RUB=[["Funcionalidad","El menú funciona y todas las opciones hacen lo que dicen","Funciona con fallas menores en una opción","Varias opciones fallan o no ejecuta"],["Estructuras de control","Usa if, while y for de forma correcta y clara","Las usa con errores leves","Uso incorrecto o ausente"],["Datos y funciones","Lista de diccionarios y al menos 4 funciones con return donde aplica","Usa listas y funciones pero con código repetido","Todo el código sin funciones"],["Archivos y errores","Guarda y carga el CSV; try / except en las entradas numéricas","Guarda el CSV pero sin manejo de errores","No guarda en archivo"],["Legibilidad","Nombres claros, comentarios e indentación ordenada","Nombres poco claros o pocos comentarios","Difícil de leer"],["Sustentación","Explica cualquier línea que se le pregunte","Explica su parte con ayuda","No logra explicar su código"]];
function renderEval(){
  dd=null;
  const all=DAYS.flatMap(d=>d.quiz);
  day.innerHTML=`<div class="hero"><div><h2>Evaluación del curso</h2><p class="obj">Se combinan tres evidencias. Para un juicio de Aprobado se sugiere lograr al menos el 70 % en cada una.</p></div>
  <div><div class="pct"><div style="width:20%;background:#566372">Conocimiento 20 %</div><div style="width:30%;background:#3776ab">Desempeño 30 %</div><div style="width:50%;background:#ffd43b;color:#121a24">Producto 50 %</div></div><span style="color:var(--mute);font-size:15px">Distribución sugerida: ajústala al instrumento de tu ficha.</span></div></div>
  <div class="cn" style="margin-bottom:28px"><div><b>Conocimiento · 20 %</b><br>Quiz de los cinco días (25 preguntas). Abajo está la versión interactiva.</div><div><b>Desempeño · 30 %</b><br>Talleres guiados terminados y ejecutando: factura, adivina, inventario, bodega y APIs.</div><div><b>Producto · 50 %</b><br>Proyecto integrador «Control de bodega» en parejas (Día 4), con sustentación de 5 minutos. El reto del Día 5 suma puntos extra.</div></div>
  <div class="card" style="border-color:var(--blue)"><h3>Plataforma del aprendiz: puntos automáticos</h3><p style="margin:0 0 8px">Cada día suma 40 puntos: 3 ejercicios calificados automáticamente (10 puntos cada uno, cuenta el mejor intento) y un quiz de 5 preguntas (2 puntos cada una, una sola oportunidad). Total del curso: 200 puntos. Con 140 puntos (70 %) el aprendiz descarga su PDF de felicitaciones.</p><p class="mini" style="margin:0">Evidencia para Zajuna: el PDF de avance de cada aprendiz trae sus puntos por día y el código de cada ejercicio entregado.</p></div>
  <h3>Rúbrica del proyecto integrador</h3><div class="scroll"><table class="stack"><thead><tr><th>Criterio</th><th>Logrado</th><th>En proceso</th><th>No logrado</th></tr></thead><tbody>${RUB.map(r=>`<tr>${r.map((c,i)=>i?`<td>${esc(c)}</td>`:`<td><b>${esc(c)}</b></td>`).join("")}</tr>`).join("")}</tbody></table></div>
  <p style="color:var(--mute);font-size:15px">Requisitos mínimos del proyecto: opciones Agregar, Listar, Buscar, Registrar salida (descontar stock sin dejarlo negativo) y Salir, con datos guardados en inventario.csv.</p>
  ${all.length?quizHTML(null,all,"final"):""}`;
}

// ---------- Consolidado del instructor ----------
const CKEY="consolidado-v1";
const NOMBRES={};Object.entries(EXTRA).forEach(([n,l])=>l.forEach(e=>NOMBRES[e.file.replace(".py","")]={dia:+n,nivel:e.tab,titulo:e.titulo}));
function fnv(t){let h=0x811c9dc5;for(let i=0;i<t.length;i++){h^=t.charCodeAt(i);h=Math.imul(h,0x01000193)>>>0}return h.toString(16)}
function ptsDia(r,n){let s=0;for(let k=1;k<=3;k++)s+=(r.entregas[`d${n}e${k}`]?.mejor)??0;return s+((r.quizzes[n]?.puntos)??0)}
function leerPdf(file){return file.arrayBuffer().then(buf=>{
  const txt=new TextDecoder("latin1").decode(buf);
  const m=/\/Subject \(PYSENA1:([0-9a-f]+):([A-Za-z0-9+\/=]+)\)/.exec(txt);
  if(!m)throw new Error("no es un PDF de avance de la plataforma");
  const bin=atob(m[2]),bytes=new Uint8Array(bin.length);for(let i=0;i<bin.length;i++)bytes[i]=bin.charCodeAt(i);
  const json=new TextDecoder("utf-8").decode(bytes);const datos=JSON.parse(json);
  if(!datos.aprendiz||!datos.aprendiz.documento)throw new Error("el PDF no trae los datos del aprendiz");
  datos.integro=fnv(json+"|python-sena-arauca")===m[1];datos.archivoPdf=file.name;
  return datos;})}
function cargarCons(){return store.get(CKEY,{})}
async function procesar(files,out){
  const reg=cargarCons();const lista=[];
  for(const f of files){
    try{const d=await leerPdf(f);const prev=reg[d.aprendiz.documento];
      if(!prev||new Date(d.generado)>=new Date(prev.generado)){reg[d.aprendiz.documento]=d;lista.push([true,f.name+": "+d.aprendiz.nombre+" · "+d.total+" puntos"+(d.integro?"":" · ⚠ el PDF fue modificado")])}
      else lista.push([true,f.name+": ya había un PDF más reciente de "+d.aprendiz.nombre+"; se conservó el más reciente"]);
    }catch(e){lista.push([false,f.name+": "+e.message])}
  }
  store.set(CKEY,reg);
  out.innerHTML=`<ul class="lect">${lista.map(([ok,t])=>`<li class="${ok?"":"e"}">${ok?"✔":"✘"} ${esc(t)}</li>`).join("")}</ul>`;
}
let consSel=null;
async function guardarArchivo(nombre,data){
  if(window.claude&&typeof window.claude.use==="function"){const dl=await window.claude.use("downloads");
    if(dl){try{await dl.save({filename:nombre,data})}catch(e){if(e&&e.code!=="declined")alert("No se pudo descargar ("+(e.code||e.message)+").")}return}}
  const a=document.createElement("a");a.href=URL.createObjectURL(new Blob([data],{type:"text/csv"}));a.download=nombre;document.body.append(a);a.click();a.remove();
}
function renderCons(msg){
  dd=null;const reg=cargarCons();let filas=Object.values(reg);
  const fichas=[...new Set(filas.map(r=>r.aprendiz.ficha).filter(Boolean))].sort();
  const fsel=store.get("cons-ficha",""),q=store.get("cons-q","");
  filas=filas.filter(r=>(!fsel||r.aprendiz.ficha===fsel)&&(!q||(r.aprendiz.nombre+" "+r.aprendiz.documento).toLowerCase().includes(q.toLowerCase()))).sort((a,b)=>a.aprendiz.nombre.localeCompare(b.aprendiz.nombre,"es"));
  const aprob=filas.filter(r=>r.total>=r.aprobacion).length,prom=filas.length?Math.round(filas.reduce((s,r)=>s+r.total,0)/filas.length):0,alert_=filas.filter(r=>!r.integro).length;
  day.innerHTML=`<div class="hero"><div><h2>Consolidado de entregas</h2><p class="obj">Reúne en una tabla los puntos y el código de tus aprendices a partir de los PDF de avance que suben a Zajuna.</p></div>
  <div class="goal"><b>Cómo se usa</b><ol style="margin:6px 0 0;padding-left:20px"><li>Pide a cada aprendiz que, en la plataforma, descargue su <b>PDF de avance</b> y lo suba a la evidencia de Zajuna.</li><li>Descarga esos PDF de Zajuna a tu computador.</li><li>Arrástralos aquí, todos a la vez. Repite cuando quieras: se actualiza con el PDF más reciente de cada aprendiz.</li></ol></div></div>
  <label class="drop" id="drop" for="pdfs"><input type="file" id="pdfs" accept=".pdf,application/pdf" multiple><b>Selecciona o arrastra aquí los PDF de avance</b><span>Puedes soltar muchos a la vez. </span></label>
  <div id="lectura" role="status" aria-live="polite">${msg||""}</div>
  <div class="cn" style="margin-top:14px"><div><b style="font-size:28px">${filas.length}</b><br>aprendices${fsel?" de la ficha "+esc(fsel):""}</div><div><b style="font-size:28px">${aprob}</b><br>aprobados (140 de 200 o más)</div><div><b style="font-size:28px">${prom}</b><br>puntos en promedio</div><div><b style="font-size:28px">${alert_}</b><br>PDF con alerta de modificación</div></div>
  <div class="tools"><label>Buscar<input type="search" id="c-q" value="${esc(q)}" placeholder="Nombre o documento"></label><label>Ficha<select id="c-ficha"><option value="">Todas</option>${fichas.map(f=>`<option ${f===fsel?"selected":""}>${esc(f)}</option>`).join("")}</select></label><span style="flex:1"></span><button class="btn2" id="c-csv" type="button" ${filas.length?"":"disabled"}>Exportar a Excel (CSV)</button><button class="btn2 del" id="c-borrar" type="button" ${Object.keys(reg).length?"":"disabled"}>Borrar consolidado</button></div>
  <div class="scroll"><table><thead><tr><th>Aprendiz</th><th>Documento</th><th>Ficha</th>${DAYS.map((d,i)=>`<th class="n">Día ${i+1}</th>`).join("")}<th class="n">Total</th><th>Estado</th><th>PDF</th><th></th></tr></thead><tbody>
  ${filas.length?filas.map(r=>`<tr><td>${esc(r.aprendiz.nombre)}</td><td>${esc(r.aprendiz.documento)}</td><td>${esc(r.aprendiz.ficha||"")}</td>${DAYS.map((d,i)=>`<td class="n">${ptsDia(r,i+1)}</td>`).join("")}<td class="n"><b>${r.total}</b>/${r.maximo}</td><td>${r.total>=r.aprobacion?'<span class="ok-t">Aprobado</span>':"En proceso"}${r.integro?"":'<br><span class="warn-t">⚠ PDF modificado</span>'}</td><td style="white-space:nowrap">${esc(new Date(r.generado).toLocaleDateString("es-CO"))}</td><td><button class="btn2" type="button" data-ver="${esc(r.aprendiz.documento)}" style="min-height:36px;padding:4px 12px">Ver</button></td></tr>`).join(""):`<tr><td colspan="${6+DAYS.length}">Todavía no has cargado PDF de avance.</td></tr>`}
  </tbody></table></div>
  <div id="detalle"></div>`;
  const drop=document.getElementById("drop"),inp=document.getElementById("pdfs"),out=document.getElementById("lectura");
  const go=async fl=>{if(!fl.length)return;out.textContent="Leyendo "+fl.length+" PDF…";await procesar([...fl],out);const keep=out.innerHTML;renderCons(keep)};
  inp.addEventListener("change",()=>go(inp.files));
  drop.addEventListener("dragover",e=>{e.preventDefault();drop.classList.add("on")});drop.addEventListener("dragleave",()=>drop.classList.remove("on"));
  drop.addEventListener("drop",e=>{e.preventDefault();drop.classList.remove("on");go(e.dataTransfer.files)});
  document.getElementById("c-q").addEventListener("change",e=>{store.set("cons-q",e.target.value);renderCons()});
  document.getElementById("c-ficha").addEventListener("change",e=>{store.set("cons-ficha",e.target.value);renderCons()});
  document.getElementById("c-borrar").addEventListener("click",e=>{const b=e.currentTarget;if(b.dataset.c!=="1"){b.dataset.c="1";b.textContent="¿Seguro? Clic otra vez para borrar";return}store.set(CKEY,{});consSel=null;renderCons()});
  document.getElementById("c-csv").addEventListener("click",()=>{
    const cab=["Nombre","Documento","Ficha",...DAYS.map((d,i)=>"Día "+(i+1)),"Total","Máximo","Estado","Fecha del PDF","Integridad"];
    const q=v=>'"'+String(v??"").replace(/"/g,'""')+'"';
    const lin=[cab.map(q).join(";"),...filas.map(r=>[r.aprendiz.nombre,r.aprendiz.documento,r.aprendiz.ficha||"",...DAYS.map((d,i)=>ptsDia(r,i+1)),r.total,r.maximo,r.total>=r.aprobacion?"Aprobado":"En proceso",new Date(r.generado).toLocaleString("es-CO"),r.integro?"OK":"PDF modificado"].map(q).join(";"))];
    guardarArchivo("consolidado-python-"+new Date().toLocaleDateString("en-CA")+".csv","﻿"+lin.join("\r\n"));
  });
  day.querySelectorAll("[data-ver]").forEach(b=>b.addEventListener("click",()=>{consSel=b.dataset.ver;verDetalle();document.getElementById("detalle").scrollIntoView({behavior:"smooth"})}));
  if(consSel&&reg[consSel])verDetalle();
}
function verDetalle(){
  const r=cargarCons()[consSel];const box=document.getElementById("detalle");if(!r){box.innerHTML="";return}
  box.innerHTML=`<section class="det"><h3>${esc(r.aprendiz.nombre)} · Doc. ${esc(r.aprendiz.documento)}${r.aprendiz.ficha?" · Ficha "+esc(r.aprendiz.ficha):""}</h3><p class="mini">PDF: ${esc(r.archivoPdf)} · generado el ${esc(new Date(r.generado).toLocaleString("es-CO"))} · ${r.total} de ${r.maximo} puntos</p>
  ${DAYS.map((d,i)=>{const n=i+1,qz=r.quizzes[n];return `<h3 style="margin-top:16px">Día ${n} · ${ptsDia(r,n)}/40 puntos</h3><div class="scroll"><table><thead><tr><th>Ejercicio</th><th class="n">Puntos</th><th class="n">Pruebas</th><th class="n">Intentos</th><th>Fecha</th></tr></thead><tbody>
  ${[1,2,3].map(k=>{const c=`d${n}e${k}`,e=r.entregas[c],nm=NOMBRES[c];return `<tr><td>${esc(nm.nivel)}: ${esc(nm.titulo)}${e?`<details><summary>Ver código (${esc(e.mejorIntento.archivo)})</summary><pre>${esc(e.mejorIntento.codigo)}</pre></details>`:""}</td><td class="n">${e?e.mejor+"/10":"—"}</td><td class="n">${e?e.mejorIntento.aprobadas+"/"+e.mejorIntento.total:""}</td><td class="n">${e?e.intentos:""}</td><td>${e?esc(e.mejorIntento.fecha):"Sin entregar"}</td></tr>`}).join("")}
  <tr><td>Quiz</td><td class="n">${qz?qz.puntos+"/10":"—"}</td><td class="n">${qz?qz.correctas+"/5":""}</td><td class="n"></td><td>${qz?esc(qz.fecha):"Sin responder"}</td></tr></tbody></table></div>`}).join("")}</section>`;
}

function route(){
  const h=location.hash.slice(1);const d=ALL.find(x=>x.id===h)||ALL[0];
  tabs.querySelectorAll("a").forEach(a=>{if(a.dataset.id===d.id)a.setAttribute("aria-current","page");else a.removeAttribute("aria-current")});
  vista=d===EVAL?"eval":d===CONS?"cons":"dia";
  d===EVAL?renderEval():d===CONS?renderCons():renderDay(d);
  store.set("lastTab",d.id);
}
day.addEventListener("click",e=>{
  const ln=e.target.closest(".ln");if(ln&&!ln.classList.contains("blank")){showLine(+ln.dataset.i,false);if(innerWidth<820)document.getElementById("exp").scrollIntoView({block:"nearest",behavior:"smooth"});return}
  const b=e.target.closest("[data-q]");if(b){const [k,i,j]=b.dataset.q.split("|");(answers[k]=answers[k]||{})[i]=+j;rerender();return}
  const r=e.target.closest("[data-reset]");if(r){answers[r.dataset.reset]={};rerender()}
});
day.addEventListener("keydown",e=>{
  const ln=e.target.closest(".ln");if(ln&&(e.key==="Enter"||e.key===" ")){e.preventDefault();showLine(+ln.dataset.i,false)}
  if(dd&&e.target.closest("#code")&&(e.key==="ArrowDown"||e.key==="ArrowUp")){e.preventDefault();const idx=af.code.map((l,k)=>l[1]?k:-1).filter(k=>k>=0),p=idx.indexOf(cur),n=idx[p+(e.key==="ArrowDown"?1:-1)];if(n!==undefined){showLine(n,true);day.querySelector(`.ln[data-i="${n}"]`).focus()}}
});
function rerender(){if(vista==="cons")return;const y=scrollY,c=cur;dd?renderDay(dd):renderEval();if(dd)showLine(c,false);scrollTo(0,y)}
addEventListener("hashchange",route);
if(!location.hash){const l=store.get("lastTab",null);if(l&&ALL.some(x=>x.id===l))history.replaceState(null,"","#"+l)}
route();
}
</script>
</body>
</html>

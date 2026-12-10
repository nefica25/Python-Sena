// Plataforma del aprendiz: pestañas por día, ejercicios calificables y quiz.
(function () {
  'use strict';

  const datos = JSON.parse(document.getElementById('datos-plataforma').textContent);
  const curso = datos.curso;
  let puntaje = datos.puntaje;
  const habilitados = datos.habilitados;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const TIEMPO_MAXIMO_MS = 10000;

  // ---------- utilidades ----------
  function el(etiqueta, attrs, hijos) {
    const nodo = document.createElement(etiqueta);
    for (const [k, v] of Object.entries(attrs || {})) {
      if (v === null || v === undefined || v === false) continue;
      if (k === 'texto') nodo.textContent = v;
      else if (k === 'clase') nodo.className = v;
      else if (k.startsWith('on')) nodo.addEventListener(k.slice(2), v);
      else nodo.setAttribute(k, v === true ? '' : v);
    }
    for (const h of [].concat(hijos || [])) {
      if (h === null || h === undefined || h === false) continue;
      nodo.append(h instanceof Node ? h : document.createTextNode(String(h)));
    }
    return nodo;
  }

  async function enviar(url, cuerpo, esJson) {
    const opciones = { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, body: cuerpo };
    if (esJson) {
      opciones.headers['Content-Type'] = 'application/json';
      opciones.body = JSON.stringify(cuerpo);
    }
    const r = await fetch(url, opciones);
    let json = {};
    try { json = await r.json(); } catch (e) { /* respuesta sin JSON */ }
    if (r.status === 401) { window.location.href = '/ingresar'; }
    if (r.status === 419) throw new Error('La página estuvo abierta mucho tiempo. Recárgala (F5) e intenta de nuevo.');
    if (!r.ok) {
      const errores = json.errors ? Object.values(json.errors).flat().join(' ') : '';
      throw new Error(json.mensaje || errores || 'No se pudo guardar. Intenta de nuevo.');
    }
    return json;
  }

  // ---------- Python en el navegador (Web Worker con Pyodide) ----------
  let worker = null;
  let workerListo = null;
  let siguienteId = 1;
  const pendientes = new Map();

  function crearWorker() {
    worker = new Worker(datos.rutas.worker);
    workerListo = new Promise((resolver, rechazar) => {
      worker.onmessage = (e) => {
        const m = e.data;
        if (m.tipo === 'listo') resolver();
        else if (m.tipo === 'resultado' && pendientes.has(m.id)) { pendientes.get(m.id).resolver(m.resultado); pendientes.delete(m.id); }
        else if (m.tipo === 'error') {
          if (m.id && pendientes.has(m.id)) { pendientes.get(m.id).rechazar(new Error(m.mensaje)); pendientes.delete(m.id); }
          else rechazar(new Error('No se pudo cargar Python en este navegador: ' + m.mensaje));
        }
      };
      worker.onerror = (e) => rechazar(new Error('No se pudo cargar Python en este navegador.'));
    });
  }

  function reiniciarWorker() {
    if (worker) worker.terminate();
    for (const p of pendientes.values()) p.rechazar(new Error('cancelado'));
    pendientes.clear();
    worker = null;
  }

  async function calificar(codigo, pruebas, alAvisar) {
    if (!worker) crearWorker();
    alAvisar('Cargando Python en tu navegador… (la primera vez tarda unos segundos)');
    try {
      await workerListo;
    } catch (e) {
      reiniciarWorker();
      throw e;
    }
    alAvisar('Probando tu programa…');
    const id = siguienteId++;
    return new Promise((resolver, rechazar) => {
      const reloj = setTimeout(() => {
        pendientes.delete(id);
        reiniciarWorker();
        rechazar(new Error('Tu programa tardó más de 10 segundos. Revisa si tienes un ciclo que nunca termina (por ejemplo, un while sin break).'));
      }, TIEMPO_MAXIMO_MS);
      pendientes.set(id, {
        resolver: (r) => { clearTimeout(reloj); resolver(r); },
        rechazar: (e) => { clearTimeout(reloj); rechazar(e); },
      });
      worker.postMessage({ id, codigo, pruebas });
    });
  }

  // ---------- resumen de puntos ----------
  function actualizarResumen(nuevo) {
    puntaje = nuevo;
    const total = document.getElementById('total-puntos');
    total.firstChild.nodeValue = puntaje.total + ' ';
    document.getElementById('barra-lleno').style.width = Math.min(100, Math.round(100 * puntaje.total / Math.max(1, puntaje.maximo))) + '%';
    document.getElementById('boton-certificado').hidden = !puntaje.aprobado;
    document.getElementById('faltan').hidden = puntaje.aprobado;
    document.getElementById('faltan-n').textContent = Math.max(0, puntaje.aprobacion - puntaje.total);
    pintarPestanas();
  }

  // ---------- pestañas ----------
  const pestanas = document.getElementById('pestanas');
  const contenedor = document.getElementById('dia');

  function diaActual() {
    const m = /^#dia-(\d+)$/.exec(location.hash);
    const n = m ? Number(m[1]) : (habilitados.length ? Math.max(...habilitados) : 1);
    return curso.dias.find((d) => d.numero === n) || curso.dias[0];
  }

  function pintarPestanas() {
    const actual = diaActual();
    pestanas.replaceChildren(...curso.dias.map((d) => {
      const abierto = habilitados.includes(d.numero);
      const info = puntaje.por_dia[d.numero];
      return el('a', {
        href: '#dia-' + d.numero,
        clase: abierto ? '' : 'bloqueado',
        'aria-current': d.numero === actual.numero ? 'page' : null,
      }, ['Día ' + d.numero + ' · ' + d.titulo, abierto ? el('span', { clase: 'pts', texto: info.puntos + '/' + info.maximo }) : el('span', { clase: 'pts', texto: 'Cerrado' })]);
    }));
  }

  // ---------- ejercicio ----------
  function tarjetaEjercicio(dia, ej) {
    const info = puntaje.por_dia[dia.numero].ejercicios[ej.codigo];
    const max = curso.puntos_por_ejercicio;
    const mejor = el('span', { clase: 'mejor' + (info.mejor === null ? ' cero' : '') });
    const pintarMejor = (i) => {
      mejor.textContent = i.mejor === null ? 'Sin entregar' : 'Mejor: ' + i.mejor + '/' + max + ' pts · ' + i.intentos + (i.intentos === 1 ? ' intento' : ' intentos');
      mejor.className = 'mejor' + (i.mejor === null ? ' cero' : '');
    };
    pintarMejor(info);

    let archivo = null;
    let codigo = '';
    const vista = el('pre', { clase: 'vista', hidden: true });
    const nombreArchivo = el('span', { texto: 'Ningún archivo seleccionado' });
    const entrada = el('input', { type: 'file', accept: '.py', id: 'archivo-' + ej.codigo });
    const estado = el('div', { clase: 'estado', role: 'status', 'aria-live': 'polite' });
    const resultados = el('ul', { clase: 'resultados' });
    const boton = el('button', { clase: 'boton', type: 'button', disabled: true, texto: 'Probar y entregar' });

    function elegir(f) {
      resultados.replaceChildren();
      estado.textContent = '';
      if (!f) return;
      if (!/\.py$/i.test(f.name)) {
        archivo = null; boton.disabled = true; vista.hidden = true;
        nombreArchivo.textContent = f.name;
        estado.textContent = 'El archivo debe terminar en .py';
        return;
      }
      if (f.size > 100 * 1024) {
        archivo = null; boton.disabled = true;
        estado.textContent = 'El archivo es demasiado grande (máximo 100 KB).';
        return;
      }
      const lector = new FileReader();
      lector.onload = () => {
        archivo = f;
        codigo = String(lector.result).replace(/^﻿/, '');
        nombreArchivo.textContent = f.name;
        vista.textContent = codigo;
        vista.hidden = false;
        boton.disabled = false;
      };
      lector.readAsText(f, 'utf-8');
    }

    entrada.addEventListener('change', () => elegir(entrada.files[0]));
    const zona = el('label', { clase: 'zona', for: 'archivo-' + ej.codigo }, [
      entrada,
      el('div', {}, [el('b', { texto: 'Selecciona tu archivo .py' }), ' o arrástralo aquí']),
      el('div', { clase: 'ayuda' }, nombreArchivo),
    ]);
    zona.addEventListener('dragover', (e) => { e.preventDefault(); zona.classList.add('activa'); });
    zona.addEventListener('dragleave', () => zona.classList.remove('activa'));
    zona.addEventListener('drop', (e) => { e.preventDefault(); zona.classList.remove('activa'); elegir(e.dataTransfer.files[0]); });

    boton.addEventListener('click', async () => {
      if (!archivo) return;
      boton.disabled = true;
      resultados.replaceChildren();
      try {
        const r = await calificar(codigo, ej.pruebas, (t) => { estado.textContent = t; });
        resultados.replaceChildren(...r.resultados.map((p) => el('li', { clase: p.ok ? 'ok' : 'mal' }, [
          el('b', { texto: (p.ok ? '✔ ' : '✘ ') + p.nombre }),
          p.ok ? null : el('ul', {}, p.fallas.map((f) => el('li', { texto: f }))),
          el('details', {}, [el('summary', { texto: 'Ver la salida de tu programa' }), el('pre', { texto: p.salida || '(sin salida)' })]),
        ])));
        estado.textContent = 'Guardando tu entrega…';
        const form = new FormData();
        form.append('ejercicio', ej.codigo);
        form.append('archivo', archivo, archivo.name);
        form.append('aprobadas', r.aprobadas);
        form.append('total', r.total);
        form.append('detalle', JSON.stringify(r.resultados.map((p) => ({ nombre: p.nombre, ok: p.ok, fallas: p.fallas }))));
        const resp = await enviar(datos.rutas.entregas, form, false);
        estado.textContent = resp.mensaje + (r.aprobadas === r.total ? ' ¡Excelente!' : ' Corrige y vuelve a intentarlo: queda tu mejor puntaje.');
        actualizarResumen(resp.puntaje);
        pintarMejor(resp.puntaje.por_dia[dia.numero].ejercicios[ej.codigo]);
      } catch (e) {
        if (e.message !== 'cancelado') estado.textContent = e.message;
      } finally {
        boton.disabled = !archivo;
      }
    });

    return el('article', { clase: 'ejercicio', id: ej.codigo }, [
      el('div', { clase: 'cab' }, [
        el('span', { clase: 'nivel ' + ej.nivel.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''), texto: ej.nivel }),
        el('h3', { texto: ej.titulo }),
        mejor,
      ]),
      el('div', { clase: 'cuerpo' }, [
        el('div', {}, [
          el('p', { clase: 'enunciado', texto: ej.enunciado }),
          el('div', { clase: 'ayuda', texto: 'Ejemplo de ejecución:' }),
          el('pre', { clase: 'terminal', texto: ej.ejemplo }),
          el('details', { clase: 'pista' }, [el('summary', { texto: 'Ver pista' }), el('p', { texto: ej.pista })]),
          el('p', { clase: 'ayuda', texto: 'Se prueba con ' + ej.pruebas.length + ' casos distintos. Vale hasta ' + max + ' puntos.' }),
        ]),
        el('div', { clase: 'subir' }, [zona, vista, boton, estado, resultados]),
      ]),
    ]);
  }

  // ---------- quiz ----------
  function bloqueQuiz(dia) {
    const info = puntaje.por_dia[dia.numero].quiz;
    const seccion = el('section', { clase: 'quiz', 'aria-labelledby': 'quiz-' + dia.numero });
    const titulo = el('h2', { id: 'quiz-' + dia.numero, texto: 'Quiz del día ' + dia.numero });
    if (info) {
      seccion.append(titulo, el('p', { texto: 'Ya respondiste este quiz: ' + info.correctas + ' de ' + info.total + ' correctas (' + info.puntos + ' puntos).' }));
      return seccion;
    }
    const form = el('form', { novalidate: true });
    dia.quiz.forEach((p, i) => {
      form.append(el('fieldset', { clase: 'pregunta', style: 'border:1px solid var(--linea)' }, [
        el('legend', { style: 'font-weight:600;padding:0 4px', texto: (i + 1) + '. ' + p.pregunta }),
        p.codigo ? el('pre', { texto: p.codigo }) : null,
        el('div', { clase: 'opciones' }, p.opciones.map((o, j) => el('label', {}, [
          el('input', { type: 'radio', name: 'p' + i, value: j, required: true }),
          el('span', { texto: o }),
        ]))),
      ]));
    });
    const estado = el('div', { clase: 'estado', role: 'status', 'aria-live': 'polite' });
    const boton = el('button', { clase: 'boton', type: 'submit', texto: 'Enviar quiz (una sola oportunidad)' });
    form.append(boton, estado);
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const respuestas = dia.quiz.map((_, i) => {
        const marcada = form.querySelector('input[name="p' + i + '"]:checked');
        return marcada ? Number(marcada.value) : null;
      });
      if (respuestas.some((r) => r === null)) { estado.textContent = 'Responde todas las preguntas antes de enviar.'; return; }
      boton.disabled = true;
      estado.textContent = 'Enviando…';
      try {
        const resp = await enviar(datos.rutas.quiz + '/' + dia.numero, { respuestas }, true);
        resp.revision.forEach((r, i) => {
          form.querySelectorAll('input[name="p' + i + '"]').forEach((inp) => {
            inp.disabled = true;
            const v = Number(inp.value);
            if (v === r.correcta) inp.parentElement.classList.add('ok');
            else if (v === r.elegida) inp.parentElement.classList.add('mal');
          });
        });
        boton.remove();
        estado.textContent = resp.mensaje;
        actualizarResumen(resp.puntaje);
      } catch (err) {
        estado.textContent = err.message;
        boton.disabled = false;
      }
    });
    seccion.append(titulo, el('p', { clase: 'ayuda', texto: 'Cada respuesta correcta vale ' + curso.puntos_por_pregunta + ' puntos.' }), form);
    return seccion;
  }

  // ---------- día ----------
  function pintarDia() {
    const dia = diaActual();
    pintarPestanas();
    const abierto = habilitados.includes(dia.numero);
    const info = puntaje.por_dia[dia.numero];
    const cab = el('header', {}, [
      el('div', {}, [el('h2', { texto: 'Día ' + dia.numero + ' · ' + dia.titulo }), el('p', { texto: dia.tema })]),
      el('div', { clase: 'cifra', style: 'font-size:28px' }, [String(info.puntos), el('small', { texto: ' de ' + info.maximo + ' puntos' })]),
    ]);
    if (!abierto) {
      contenedor.replaceChildren(el('section', { clase: 'dia' }, [cab, el('div', { clase: 'bloqueo', texto: 'Este día se habilita cuando el instructor lo indique.' })]));
      return;
    }
    contenedor.replaceChildren(el('section', { clase: 'dia' }, [
      cab,
      dia.nota ? el('p', { clase: 'nota-dia', texto: dia.nota }) : null,
      ...dia.ejercicios.map((ej) => tarjetaEjercicio(dia, ej)),
      bloqueQuiz(dia),
    ]));
  }

  window.addEventListener('hashchange', pintarDia);
  pintarDia();
})();

// Worker que carga Python (Pyodide) y califica el programa del aprendiz sin bloquear la página.
const base = new URL('../pyodide/', self.location).href;
importScripts(base + 'pyodide.js');

const listo = (async () => {
  const pyodide = await loadPyodide({ indexURL: base });
  const respuesta = await fetch(new URL('calificador.py', self.location).href, { cache: 'no-cache' });
  await pyodide.runPythonAsync(await respuesta.text());
  self.postMessage({ tipo: 'listo' });
  return pyodide.globals.get('calificar');
})();

listo.catch((error) => self.postMessage({ tipo: 'error', mensaje: String(error) }));

self.onmessage = async (evento) => {
  const { id, codigo, pruebas } = evento.data;
  try {
    const calificar = await listo;
    const resultado = JSON.parse(calificar(codigo, JSON.stringify(pruebas)));
    self.postMessage({ tipo: 'resultado', id, resultado });
  } catch (error) {
    self.postMessage({ tipo: 'error', id, mensaje: String(error) });
  }
};

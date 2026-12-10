# Calificador de ejercicios del curso Python desde cero.
# Corre dentro de Pyodide (Python en el navegador del aprendiz).
# Ejecuta el programa del aprendiz con entradas simuladas y revisa la salida.
import builtins
import io
import json
import os
import sys
import tempfile
import types
import unicodedata

_MAX_SALIDA = 4000


def _norm(texto):
    """Minúsculas, sin tildes y con espacios simples, para comparar con tolerancia."""
    texto = unicodedata.normalize("NFD", str(texto).lower())
    texto = "".join(c for c in texto if unicodedata.category(c) != "Mn")
    return " ".join(texto.split())


def _alternativas(item):
    return item if isinstance(item, list) else [item]


class _Respuesta:
    def __init__(self, status, cuerpo, modulo):
        self.status_code = status
        self.ok = status < 400
        self._cuerpo = cuerpo
        self._modulo = modulo

    def json(self):
        return json.loads(json.dumps(self._cuerpo))

    @property
    def text(self):
        return json.dumps(self._cuerpo, ensure_ascii=False)

    def raise_for_status(self):
        if self.status_code >= 400:
            raise self._modulo.exceptions.HTTPError(f"{self.status_code} Error del servidor")


def _requests_simulado(simulaciones):
    """Un módulo requests falso: responde con datos fijos y registra cada llamada."""
    modulo = types.ModuleType("requests")
    excepciones = types.ModuleType("requests.exceptions")

    class RequestException(Exception):
        pass

    class HTTPError(RequestException):
        pass

    class ConnectionError(RequestException):
        pass

    class Timeout(RequestException):
        pass

    for clase in (RequestException, HTTPError, ConnectionError, Timeout):
        setattr(excepciones, clase.__name__, clase)
        setattr(modulo, clase.__name__, clase)
    modulo.exceptions = excepciones
    modulo.calls = []

    def _peticion(metodo, url, params=None, json_body=None):
        modulo.calls.append({"method": metodo, "url": str(url), "params": dict(params or {}), "json": json_body})
        for sim in simulaciones:
            if sim.get("metodo", "GET") == metodo and sim["url"] in str(url):
                return _Respuesta(sim.get("status", 200), sim.get("cuerpo", {}), modulo)
        raise ConnectionError(f"No hay conexión con {url}")

    def get(url, params=None, **kwargs):
        return _peticion("GET", url, params=params)

    def post(url, data=None, json=None, **kwargs):
        return _peticion("POST", url, params=kwargs.get("params"), json_body=json)

    modulo.get = get
    modulo.post = post
    return modulo, excepciones


def _ejecutar(codigo, prueba):
    entradas = [str(x) for x in prueba.get("entradas", [])]
    salida = io.StringIO()

    def _input(mensaje=""):
        salida.write(str(mensaje))
        if not entradas:
            raise EOFError("el programa pidió más datos de los que trae la prueba")
        valor = entradas.pop(0)
        salida.write(valor + "\n")
        return valor

    carpeta = tempfile.mkdtemp()
    os.chdir(carpeta)
    for nombre, contenido in prueba.get("archivos", {}).items():
        with open(nombre, "w", encoding="utf-8") as f:
            f.write(contenido)

    req, req_exc = _requests_simulado(prueba.get("simulaciones", []))
    sys.modules["requests"] = req
    sys.modules["requests.exceptions"] = req_exc

    espacio = {"__name__": "__main__", "__builtins__": builtins, "input": _input}
    stdout_original = sys.stdout
    sys.stdout = salida
    error = None
    try:
        exec(compile(codigo, "mi_programa.py", "exec"), espacio)
    except SystemExit:
        pass
    except BaseException as e:  # el error del aprendiz se informa, no detiene el calificador
        error = f"{type(e).__name__}: {e}"
    finally:
        sys.stdout = stdout_original
    return salida.getvalue(), error, espacio, req, carpeta


def _revisar(codigo, prueba):
    texto, error, espacio, req, carpeta = _ejecutar(codigo, prueba)
    salida_norm = _norm(texto)
    fallas = []

    if error:
        fallas.append(f"El programa terminó con un error: {error}")

    for item in prueba.get("contiene", []):
        if not any(_norm(alt) in salida_norm for alt in _alternativas(item)):
            fallas.append("No aparece en la salida: «" + " o ".join(_alternativas(item)) + "»")

    for item in prueba.get("no_contiene", []):
        if _norm(item) in salida_norm:
            fallas.append(f"No debería aparecer en la salida: «{item}»")

    codigo_norm = _norm(codigo)
    for item in prueba.get("codigo_contiene", []):
        if not any(_norm(alt) in codigo_norm for alt in _alternativas(item)):
            fallas.append("El código debe usar: «" + " o ".join(_alternativas(item)) + "»")

    for nombre, esperado in prueba.get("archivo", {}).items():
        ruta = os.path.join(carpeta, nombre)
        if not os.path.exists(ruta):
            fallas.append(f"No se creó el archivo {nombre}")
            continue
        with open(ruta, encoding="utf-8") as f:
            contenido = _norm(f.read())
        for item in esperado:
            if _norm(item) not in contenido:
                fallas.append(f"El archivo {nombre} no contiene «{item}»")

    for verificacion in prueba.get("verificar", []):
        stdout_original = sys.stdout
        sys.stdout = io.StringIO()  # lo que imprima la función durante la verificación no cuenta
        try:
            ok = eval(verificacion["expr"], dict(espacio, _req=req))
        except BaseException:
            ok = False
        finally:
            sys.stdout = stdout_original
        if not ok:
            fallas.append(verificacion["mensaje"])

    return {
        "nombre": prueba.get("nombre", "Prueba"),
        "ok": not fallas,
        "fallas": fallas,
        "salida": texto[:_MAX_SALIDA],
    }


def calificar(codigo, pruebas_json):
    pruebas = json.loads(pruebas_json)
    resultados = []
    directorio = os.getcwd()
    try:
        for prueba in pruebas:
            resultados.append(_revisar(codigo, prueba))
    finally:
        os.chdir(directorio)
        sys.modules.pop("requests", None)
        sys.modules.pop("requests.exceptions", None)
    aprobadas = sum(1 for r in resultados if r["ok"])
    return json.dumps({"aprobadas": aprobadas, "total": len(resultados), "resultados": resultados}, ensure_ascii=False)

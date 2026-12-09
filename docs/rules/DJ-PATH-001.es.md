# DJ-PATH-001: Acceso a archivos con ruta controlada por la petición (Django)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Datos de la petición forman la ruta de un archivo (open, os.remove, shutil, pathlib.Path, FileResponse, default_storage…) sin reducirla a un nombre de archivo: permite leer, escribir o borrar archivos fuera de la carpeta prevista (path traversal).

## Cómo corregirlo

Reducir la entrada a un nombre con os.path.basename() o get_valid_filename(), o usar una lista blanca o un identificador; resolver contra una carpeta base fija y comprobar que el resultado siga dentro de ella.

## Por qué importa

Esta regla corresponde a [CWE-22](https://cwe.mitre.org/data/definitions/22.html) y a la categoría A01:2025 Control de acceso roto del OWASP Top 10:2025.

## Cómo verificarlo

Sigue el parámetro hasta la función que abre el archivo y confirma que la ruta se normaliza y se limita a un directorio base. Prueba con `../` en un entorno de pruebas.

## Datos

| | |
|---|---|
| Severidad | ALTA |
| Confianza | MEDIA |
| Categoría | SAST |
| Stack | Python y Django |
| Lenguajes | `python` |
| CWE | [CWE-22](https://cwe.mitre.org/data/definitions/22.html) |
| OWASP | A01:2025 Control de acceso roto |

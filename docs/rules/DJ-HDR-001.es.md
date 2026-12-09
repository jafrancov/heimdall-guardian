# DJ-HDR-001: Valor de cabecera o nombre de descarga tomado de la petición (Django)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Datos de la petición se colocan en el valor de una cabecera de respuesta o en el nombre de un archivo de descarga sin codificarlos: un atacante puede suplantar el nombre del archivo descargado o el valor de la cabecera.

## Cómo corregirlo

No copiar datos de la petición a cabeceras. Para nombres de descarga, generar el nombre en el servidor o limpiarlo con get_valid_filename() y codificarlo con urllib.parse.quote(); os.path.basename() no basta.

## Por qué importa

Esta regla corresponde a [CWE-113](https://cwe.mitre.org/data/definitions/113.html) y a la categoría A05:2025 Inyección del OWASP Top 10:2025.

## Cómo verificarlo

Busca de dónde sale el valor de la cabecera. Un nombre de descarga o una cabecera que viene de la petición debe codificarse (`rawurlencode`, `encodeURIComponent`, `Uri.EscapeDataString`) o cambiarse por un nombre que decida el servidor.

## Datos

| | |
|---|---|
| Severidad | BAJA |
| Confianza | MEDIA |
| Categoría | SAST |
| Stack | Python y Django |
| Lenguajes | `python` |
| CWE | [CWE-113](https://cwe.mitre.org/data/definitions/113.html) |
| OWASP | A05:2025 Inyección |

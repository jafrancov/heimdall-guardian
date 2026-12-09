# PHP-HDR-001: Datos de la petición en una cabecera de respuesta (PHP)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Datos de la petición (parámetros, formulario, cookies, cabeceras o cuerpo) se escriben en una cabecera de la respuesta. El PHP moderno rechaza los saltos de línea en las cabeceras, así que no es división de cabeceras, pero el visitante aún puede falsificar el nombre de un archivo descargado, un tipo de contenido u otro valor de cabecera.

## Cómo corregirlo

No copies datos de la petición en cabeceras. Para el nombre de una descarga, constrúyelo desde una lista fija o redúcelo a un conjunto seguro de caracteres (letras, dígitos, punto, guion y guion bajo) y usa rawurlencode() en la forma filename*. Elige los tipos de contenido de una lista fija.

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
| Stack | PHP y Laravel |
| Lenguajes | `php` |
| CWE | [CWE-113](https://cwe.mitre.org/data/definitions/113.html) |
| OWASP | A05:2025 Inyección |

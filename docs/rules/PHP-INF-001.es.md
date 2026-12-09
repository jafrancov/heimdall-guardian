# PHP-INF-001: Detalles internos de errores enviados al cliente (PHP)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Detalles internos de un error (texto de error de la base de datos, mensaje o traza de una excepción, salida de phpinfo) se escriben en la respuesta: revelan consultas, rutas y versiones a quien provoque el error.

## Cómo corregirlo

Escribe el detalle en el registro del servidor (error_log($e-&gt;getMessage())) y responde al cliente con un mensaje genérico y, si ayuda, un identificador del error. Quita phpinfo() del código desplegado.

## Por qué importa

Esta regla corresponde a [CWE-209](https://cwe.mitre.org/data/definitions/209.html) y a la categoría A02:2025 Configuración de seguridad incorrecta del OWASP Top 10:2025.

## Cómo verificarlo

Provoca un error en un entorno de pruebas y revisa si la respuesta muestra rutas, consultas o trazas. Producción solo debe mostrar un mensaje genérico.

## Datos

| | |
|---|---|
| Severidad | MEDIA |
| Confianza | MEDIA |
| Categoría | SAST |
| Stack | PHP y Laravel |
| Lenguajes | `php` |
| CWE | [CWE-209](https://cwe.mitre.org/data/definitions/209.html) |
| OWASP | A02:2025 Configuración de seguridad incorrecta |

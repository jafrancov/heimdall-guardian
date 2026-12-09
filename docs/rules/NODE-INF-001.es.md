# NODE-INF-001: Detalles internos del error enviados al cliente (Node.js)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

El error capturado aquí (su mensaje, su stack o el objeto completo) se envía al cliente. Puede revelar rutas, consultas, versiones de librerías o la estructura del sistema.

## Cómo corregirlo

Registra el error en el servidor (logger o console.error) y responde un mensaje genérico con el código HTTP adecuado, por ejemplo res.status(500).json({ error: 'internal' }). Con Express, delega con next(err) a un manejador central que no devuelva el stack.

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
| Stack | Node.js y TypeScript |
| Lenguajes | `javascript`, `typescript` |
| CWE | [CWE-209](https://cwe.mitre.org/data/definitions/209.html) |
| OWASP | A02:2025 Configuración de seguridad incorrecta |

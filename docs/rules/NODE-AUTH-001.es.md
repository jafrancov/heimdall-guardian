# NODE-AUTH-001: Sesión no regenerada al iniciar sesión (Express)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

La sesión no se regenera después de validar la contraseña: un identificador de sesión fijado antes del inicio de sesión sigue siendo válido después (fijación de sesión).

## Cómo corregirlo

Llamar a req.session.regenerate() justo después de validar las credenciales y guardar los datos del usuario en la sesión nueva (o usar req.login() de Passport 0.6 o posterior, que la regenera).

## Por qué importa

Esta regla corresponde a [CWE-384](https://cwe.mitre.org/data/definitions/384.html) y a la categoría A07:2025 Fallas de autenticación del OWASP Top 10:2025.

## Cómo verificarlo

Lee el código del inicio de sesión: después de validar la contraseña hay que renovar el identificador de sesión (`session_regenerate_id(true)`, `req.session.regenerate`) antes de guardar al usuario en la sesión.

## Datos

| | |
|---|---|
| Severidad | MEDIA |
| Confianza | MEDIA |
| Categoría | CONTROL ACCESO |
| Stack | Node.js y TypeScript |
| Lenguajes | `javascript`, `typescript` |
| CWE | [CWE-384](https://cwe.mitre.org/data/definitions/384.html) |
| OWASP | A07:2025 Fallas de autenticación |

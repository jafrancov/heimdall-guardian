# PHP-AUTH-003: Id de sesión sin renovar al iniciar sesión (fijación de sesión)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

El inicio de sesión comprueba una contraseña y luego guarda al usuario en la sesión sin llamar a session_regenerate_id(). El id de sesión es el mismo antes y después de entrar, así que un atacante que fijó un id conocido (fijación de sesión) comparte la sesión autenticada de la víctima.

## Cómo corregirlo

Llama a session_regenerate_id(true) justo después de verificar las credenciales y antes (o justo después) de guardar al usuario en $_SESSION.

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
| Stack | PHP y Laravel |
| Lenguajes | `php` |
| CWE | [CWE-384](https://cwe.mitre.org/data/definitions/384.html) |
| OWASP | A07:2025 Fallas de autenticación |

# PHP-CONF-003: Cookie de sesión sin HttpOnly, Secure o modo estricto

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

La cookie de sesión se configura sin HttpOnly, sin Secure o sin modo estricto (o se envía sin HttpOnly una cookie que parece de sesión, token o inicio de sesión). Un script inyectado en la página puede leer la cookie, puede viajar por HTTP sin cifrar, o un atacante puede fijar un id de sesión conocido.

## Cómo corregirlo

Define session.cookie_httponly=1, session.cookie_secure=1, session.use_strict_mode=1 y session.use_only_cookies=1 (en php.ini o con session_set_cookie_params y 'httponly' =&gt; true, 'secure' =&gt; true, 'samesite' =&gt; 'Lax'). Pasa 'httponly' =&gt; true a setcookie() en las cookies de sesión, token e inicio de sesión.

## Por qué importa

Esta regla corresponde a [CWE-1004](https://cwe.mitre.org/data/definitions/1004.html) y a la categoría A02:2025 Configuración de seguridad incorrecta del OWASP Top 10:2025.

## Cómo verificarlo

Revisa los atributos de la cookie de sesión: debe llevar `HttpOnly` para que los scripts de la página no la lean.

## Datos

| | |
|---|---|
| Severidad | BAJA |
| Confianza | MEDIA |
| Categoría | CONFIGURACION |
| Stack | PHP y Laravel |
| Lenguajes | `regex` |
| CWE | [CWE-1004](https://cwe.mitre.org/data/definitions/1004.html) |
| OWASP | A02:2025 Configuración de seguridad incorrecta |

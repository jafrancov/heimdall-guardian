# NET-CONF-004: Cookie sin HttpOnly o Secure (.NET)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Cookie sin la marca HttpOnly o Secure (o con SameSite=None y sin Secure): los scripts pueden leerla y puede viajar por conexiones sin cifrar.

## Cómo corregirlo

Marcar las cookies de sesión y de autenticación con HttpOnly = true y Secure = true (CookieSecurePolicy.Always), y usar SameSite = Lax o Strict; SameSite = None exige Secure.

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
| Stack | .NET |
| Lenguajes | `csharp` |
| CWE | [CWE-1004](https://cwe.mitre.org/data/definitions/1004.html) |
| OWASP | A02:2025 Configuración de seguridad incorrecta |

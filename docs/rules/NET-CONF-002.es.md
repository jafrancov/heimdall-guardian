# NET-CONF-002: web.config inseguro (customErrors, debug, validateRequest, cookies)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Configuración de ASP.NET insegura para producción: errores detallados visibles, compilación en modo debug, validación de peticiones desactivada o cookies sin HttpOnly o sin la marca de solo HTTPS.

## Cómo corregirlo

Usa customErrors mode="RemoteOnly" u "On", compilation debug="false", mantén validateRequest activo y define &lt;httpCookies httpOnlyCookies="true" requireSSL="true" /&gt;.

## Por qué importa

Esta regla corresponde a [CWE-16](https://cwe.mitre.org/data/definitions/16.html) y a la categoría A02:2025 Configuración de seguridad incorrecta del OWASP Top 10:2025.

## Cómo verificarlo

Abre el archivo de configuración del entorno de producción y compare el valor con el recomendado: modo de depuración apagado, orígenes acotados y sin valores de prueba.

## Datos

| | |
|---|---|
| Severidad | MEDIA |
| Confianza | ALTA |
| Categoría | CONFIGURACION |
| Stack | .NET |
| Lenguajes | `regex` |
| CWE | [CWE-16](https://cwe.mitre.org/data/definitions/16.html) |
| OWASP | A02:2025 Configuración de seguridad incorrecta |

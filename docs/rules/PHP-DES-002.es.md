# PHP-DES-002: Deserialización a través de un parámetro de función (PHP)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Un parámetro de esta función o método llega a unserialize() sin restringir las clases. Quien la llame con datos que un cliente puede cambiar (una cookie, un campo de formulario, el cuerpo de una API) puede instanciar objetos arbitrarios y llegar a ejecución remota de código.

## Cómo corregirlo

Intercambia datos con json_decode(). Si unserialize() es indispensable, pasa ['allowed_classes' =&gt; false] como segundo argumento y firma el contenido (por ejemplo con hash_hmac) antes de leerlo.

## Por qué importa

Esta regla corresponde a [CWE-502](https://cwe.mitre.org/data/definitions/502.html) y a la categoría A08:2025 Fallas de integridad de software o datos del OWASP Top 10:2025.

## Cómo verificarlo

Identifica de dónde vienen los datos que se deserializan. Si no son de confianza total, usa un formato de datos simple (JSON) con validación de esquema.

## Datos

| | |
|---|---|
| Severidad | ALTA |
| Confianza | MEDIA |
| Categoría | SAST |
| Stack | PHP y Laravel |
| Lenguajes | `php` |
| CWE | [CWE-502](https://cwe.mitre.org/data/definitions/502.html) |
| OWASP | A08:2025 Fallas de integridad de software o datos |

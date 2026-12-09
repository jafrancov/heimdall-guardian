# PHP-IDOR-001: Registro obtenido por un id de la petición sin comprobar al propietario (PHP)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Un id tomado de la petición se usa para obtener un registro y la función no menciona al usuario con sesión ni a un propietario. Si el registro es de otra persona, cambiar el id puede exponerlo (referencia directa insegura a objetos). Es un punto de revisión: la comprobación puede estar en quien llama, en un alcance global o en la consulta.

## Cómo corregirlo

Comprueba que el registro pertenece al usuario actual antes de devolverlo o cambiarlo: agrega al propietario a la consulta (WHERE id = ? AND user_id = ?) o cárgalo por la relación del propio usuario, y responde 404 o 403 en caso contrario.

## Por qué importa

Esta regla corresponde a [CWE-639](https://cwe.mitre.org/data/definitions/639.html) y a la categoría A01:2025 Control de acceso roto del OWASP Top 10:2025.

## Cómo verificarlo

Prueba con dos cuentas distintas en un entorno de pruebas: la cuenta A pide el identificador de un registro de B y debe recibir 403 o 404.

## Datos

| | |
|---|---|
| Severidad | BAJA |
| Confianza | BAJA |
| Categoría | CONTROL ACCESO |
| Stack | PHP y Laravel |
| Lenguajes | `php` |
| CWE | [CWE-639](https://cwe.mitre.org/data/definitions/639.html) |
| OWASP | A01:2025 Control de acceso roto |

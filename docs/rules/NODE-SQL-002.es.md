# NODE-SQL-002: Valor escapado concatenado en SQL en lugar de parámetros (Node.js)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Un valor escapado con escape() se concatena en el texto SQL. El escape solo funciona si el valor queda entre comillas y el juego de caracteres de la conexión coincide; un número o un fragmento sin comillas sigue siendo inyectable. Los parámetros enlazados no dependen del contexto.

## Cómo corregirlo

Usa parámetros enlazados: connection.query('... WHERE id = ?', [id]) o db.query('... WHERE id = $1', [id]). El escape depende de las comillas y del contexto; los parámetros no. Reserva escapeId solo para nombres de columnas o tablas.

## Por qué importa

Esta regla corresponde a [CWE-89](https://cwe.mitre.org/data/definitions/89.html) y a la categoría A05:2025 Inyección del OWASP Top 10:2025.

## Cómo verificarlo

Revisa si la consulta se arma uniendo texto con datos del usuario. Debe usar parámetros enlazados; comprueba que ningún dato llegue a la consulta como texto.

## Datos

| | |
|---|---|
| Severidad | BAJA |
| Confianza | MEDIA |
| Categoría | SAST |
| Stack | Node.js y TypeScript |
| Lenguajes | `javascript`, `typescript` |
| CWE | [CWE-89](https://cwe.mitre.org/data/definitions/89.html) |
| OWASP | A05:2025 Inyección |

# PHP-SQL-003: Valor escapado concatenado en SQL en lugar de enlazado (PHP)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

El resultado de una función de escape (mysqli_real_escape_string, addslashes, quote y similares) se pega en el texto de una consulta SQL. Escapar es una práctica más débil que enlazar parámetros: depende de las comillas y del juego de caracteres de la conexión.

## Cómo corregirlo

Enlaza los valores en lugar de pegarlos: $stmt = $db-&gt;prepare('SELECT * FROM t WHERE name = ? AND id = ?'); $stmt-&gt;bind_param('si', $name, $id); $stmt-&gt;execute(). El escape falla en contextos numéricos sin comillas, depende del juego de caracteres de la conexión y escapar dos veces guarda diagonales invertidas de más.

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
| Stack | PHP y Laravel |
| Lenguajes | `php` |
| CWE | [CWE-89](https://cwe.mitre.org/data/definitions/89.html) |
| OWASP | A05:2025 Inyección |

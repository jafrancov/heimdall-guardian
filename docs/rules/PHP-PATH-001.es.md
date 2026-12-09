# PHP-PATH-001: Datos de la petición en una ruta de archivo (PHP)

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Datos de la petición (parámetros, formulario, cookies, nombres de archivos subidos, cabeceras o cuerpo) se usan como ruta de archivo en una lectura, escritura, borrado, copia u operación de carpeta. El visitante puede salir de la carpeta prevista con ../ o elegir otro archivo.

## Cómo corregirlo

No armes rutas con datos de la petición. Relaciona un id o un nombre de una lista fija con el archivo, o conserva solo el nombre con basename() y únelo a una carpeta fija. Si la carpeta debe variar, comprueba con realpath() que el resultado queda dentro de la raíz permitida.

## Por qué importa

Esta regla corresponde a [CWE-22](https://cwe.mitre.org/data/definitions/22.html) y a la categoría A01:2025 Control de acceso roto del OWASP Top 10:2025.

## Cómo verificarlo

Sigue el parámetro hasta la función que abre el archivo y confirma que la ruta se normaliza y se limita a un directorio base. Prueba con `../` en un entorno de pruebas.

## Datos

| | |
|---|---|
| Severidad | ALTA |
| Confianza | MEDIA |
| Categoría | SAST |
| Stack | PHP y Laravel |
| Lenguajes | `php` |
| CWE | [CWE-22](https://cwe.mitre.org/data/definitions/22.html) |
| OWASP | A01:2025 Control de acceso roto |

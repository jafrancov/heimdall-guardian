# Caso de estudio: un sistema PHP heredado

Esta página sigue un sistema real, anonimizado: una aplicación web en PHP con doce años en
producción y un servicio en Python a su lado, entregada a un área de TI que revisa el
código con un escáner comercial de análisis de flujo antes de aceptar un sistema. El equipo de
desarrollo usó Heimdall Guardian entre esas revisiones. Aquí ves qué reportó cada herramienta,
qué corrigió el equipo y qué aprendió Heimdall de la comparación.

## Punto de partida

La primera revisión del escáner externo sobre el paquete entregado reportó **312 hallazgos**:
77 críticos, 90 altos, 109 medios y 36 bajos. Los grupos más grandes:

| Categoría (escáner externo) | Hallazgos |
|---|---|
| Inyección SQL, incluida la «validación pobre» (valores escapados pegados al texto SQL) | 113 |
| Control de acceso a la base de datos (un id de la petición que llega a una consulta) | 60 |
| Manipulación de rutas | 44 |
| Inyección de objetos (`unserialize` de datos del cliente) | 24 |
| Manipulación de cabeceras, seguridad de cookies, fijación de sesión | 25 |
| XSS reflejado y de DOM | 14 |
| Otros (fugas de información, contraseñas en el código, Dockerfile, cargas, hashes débiles) | 32 |

## Corrección

El equipo trabajó en fases cortas, cada una con sus pruebas:

- todas las consultas pasaron a un solo método con sentencias preparadas y se borraron las
  funciones de escape;
- los nombres de archivo y las carpetas se arman desde la sesión, la base de datos o
  literales, nunca desde la petición;
- los datos que van y vuelven del navegador pasaron de `serialize` a JSON;
- los filtros de los reportes se convierten a entero antes de llegar a las vistas;
- las cookies de sesión llevan `HttpOnly`, modo estricto e identificador nuevo al iniciar
  sesión;
- el contenedor web dejó de correr como root y los paquetes del sistema llevan versión fija;
- se borraron las copias de librerías de terceros que ninguna página cargaba.

La cuarta revisión reportó 30 hallazgos. Tras una ronda más, el resultado esperado era
**0 críticos, 0 altos y 0 medios**, con 18 bajos justificados (la propia función de carga de
archivos, los métodos con sentencias preparadas y las contraseñas heredadas envueltas en
bcrypt).

## Lo que vio Heimdall, antes y después

Las dos versiones de Heimdall analizaron **la misma versión del sistema** que revisó primero
el escáner externo, con el perfil `standard`:

| | Heimdall 1.1.0 | Heimdall 1.3.0 |
|---|---|---|
| Hallazgos | 81 (28 altos) | 121 (39 altos) |
| El mismo sistema ya corregido | — | 8 |

Los 40 hallazgos nuevos caen en las categorías que la 1.1.0 no cubría:

| Hueco | Regla nueva | Antes de corregir | Después |
|---|---|---|---|
| Valor escapado pegado al texto SQL | PHP-SQL-003 | 23 | 0 |
| Datos de la petición en rutas de archivo | PHP-PATH-001 | 9 | 1 |
| Datos de la petición en nombres de descarga | PHP-HDR-001 | 2 | 1 |
| Inicio de sesión sin identificador nuevo | PHP-AUTH-003 | 1 | 0 |
| `unserialize` dentro de una función auxiliar | PHP-DES-002 | 1 | 0 |
| Paquetes sin versión fija en Dockerfiles | DOCKER-CONF-001 | 2 | 0 |
| Copia sin minificar de una librería que ninguna página carga | VEND-001 | 1 | 0 |

La última fila fue la que más pesó en la cuarta revisión. Sus tres hallazgos críticos estaban
en una copia sin minificar de una librería de manejo de archivos. Las páginas cargaban la
copia minificada. Borrar el archivo que nadie usaba los cerró, y VEND-001 ahora señala esas
copias directamente.

## Lo que sigue siendo distinto, a propósito

- **Control de acceso a la base de datos.** El escáner externo reporta cada id de la petición
  que llega a una consulta, aunque vaya en una sentencia preparada. PHP-IDOR-001 de Heimdall
  solo mira dentro de funciones que nunca mencionan al usuario de la sesión, así que en este
  sistema no dice nada. La pregunta de acceso la responde el inventario de endpoints (AUTHZ).
- **Configuración que falta.** El escáner externo reporta cookies y sesiones sin endurecer
  aunque el código nunca las configure. Heimdall reporta valores inseguros escritos en el
  código (PHP-CONF-003, NET-CONF-004), no valores por omisión ausentes.
- **El conteo.** El escáner externo cuenta cada flujo de la fuente al sumidero. Heimdall cuenta
  un hallazgo por regla, archivo y fragmento de código, así que la misma corrección se ve con
  menos hallazgos.
- **El escape.** El escáner externo trata el SQL escapado como inyección. Heimdall lo reporta
  aparte, como bajo (PHP-SQL-003, NODE-SQL-002), y deja PHP-SQL-001/002 para los valores que
  llegan a la consulta sin ningún tratamiento.

## Lecciones para tu proyecto

- Corre Heimdall antes de cada entrega y compara las corridas: que un hallazgo desaparezca de
  la lista solo prueba algo junto con una prueba que ejercite la corrección.
- Acepta un riesgo solo con justificación y fecha de revisión (ve
  [Revisar hallazgos](reviewing.md)); ese mismo texto le responde al revisor externo.
- Borra lo que nada carga. Las copias sin uso cuestan poco quitarlas y mucho justificarlas.

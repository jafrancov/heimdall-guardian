# DOCKER-CONF-001: Paquete apt sin versión fija en un Dockerfile

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

apt-get install sin versión fija del paquete: la construcción no es reproducible y puede traer un paquete distinto al que se revisó.

## Cómo corregirlo

Fijar la versión de cada paquete (paquete=1.2.3) y renovarlas periódicamente; un script que lea la versión candidata de la imagen base (apt-cache policy) lo facilita. Fijar también la etiqueta de la imagen base.

## Por qué importa

Esta regla corresponde a [CWE-494](https://cwe.mitre.org/data/definitions/494.html) y a la categoría A03:2025 Fallas en la cadena de suministro de software del OWASP Top 10:2025.

## Cómo verificarlo

Revisa qué se descarga y cómo se verifica. El código o archivo debe comprobarse contra una suma de verificación o firma fijada antes de usarse.

## Datos

| | |
|---|---|
| Severidad | BAJA |
| Confianza | ALTA |
| Categoría | CONFIGURACION |
| Stack | Dockerfile |
| Lenguajes | `dockerfile` |
| CWE | [CWE-494](https://cwe.mitre.org/data/definitions/494.html) |
| OWASP | A03:2025 Fallas en la cadena de suministro de software |

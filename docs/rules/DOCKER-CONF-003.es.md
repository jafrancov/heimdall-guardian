# DOCKER-CONF-003: Paquete pip o npm global sin versión fija en un Dockerfile

[Volver al catálogo de reglas](index.es.md)

## Qué detecta

Paquete instalado sin versión fija (pip sin == o npm -g sin @versión): la construcción no es reproducible y puede traer un paquete distinto al que se revisó.

## Cómo corregirlo

Fijar la versión de cada paquete (pip install paquete==1.2.3, npm install -g paquete@1.2.3) o instalar desde un archivo de requisitos con hashes, y renovarlas periódicamente. Fijar también la etiqueta de la imagen base.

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

FROM debian:12.5

# Multi-line RUN with a && chain: one package lacks a pinned version.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        curl=7.88.1-10+deb12u5 \
        git \
    && rm -rf /var/lib/apt/lists/*

RUN apt install -y unzip

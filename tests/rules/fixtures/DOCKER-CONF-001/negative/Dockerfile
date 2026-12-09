FROM debian:12.5

# Every package is pinned.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        curl=7.88.1-10+deb12u5 \
        git=1:2.39.2-1.1 \
    && rm -rf /var/lib/apt/lists/*

RUN apt-get update && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install -j4 mysqli

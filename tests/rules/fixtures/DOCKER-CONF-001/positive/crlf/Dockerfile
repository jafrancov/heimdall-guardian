FROM debian:12.5

# Written on Windows (CRLF): the continuation is a backslash before \r\n.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        curl=7.88.1-10+deb12u5 \
        git \
    && rm -rf /var/lib/apt/lists/*

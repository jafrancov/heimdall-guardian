FROM python:3.12.2-slim

RUN pip install --no-cache-dir -r requirements.txt \
    && pip install --no-cache-dir flask==3.0.2 requests==2.31.0

COPY wheels/ /wheels/
RUN pip install /wheels/local_pkg-1.0-py3-none-any.whl
RUN pip install -e .
RUN pip install --require-hashes -r hashed.txt

RUN npm install -g typescript@5.3.3
RUN npm install -g @angular/cli@17.1.0
RUN npm install --omit=dev

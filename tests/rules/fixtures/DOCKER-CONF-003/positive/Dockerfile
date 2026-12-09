FROM python:3.12.2-slim

RUN pip install --no-cache-dir \
    flask==3.0.2 \
    requests

RUN python -m pip install gunicorn

RUN npm install -g typescript

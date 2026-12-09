import os
from urllib.parse import quote

from django.http import FileResponse, HttpResponse
from django.utils.text import get_valid_filename


def export(request):
    response = HttpResponse(b"data", content_type="text/csv")
    name = quote(request.GET.get("name", "export"))
    response["Content-Disposition"] = "attachment; filename*=UTF-8''" + name
    return response


def fixed(request):
    response = HttpResponse("ok")
    response["Content-Disposition"] = 'attachment; filename="report.csv"'
    response["Location"] = request.GET.get("next", "/")
    return response


def download(request):
    safe = get_valid_filename(request.GET["as"])
    return FileResponse(open("/srv/files/report.pdf", "rb"), filename=safe)


def download_fixed(request):
    return FileResponse(open("/srv/files/report.pdf", "rb"), filename="report.pdf")

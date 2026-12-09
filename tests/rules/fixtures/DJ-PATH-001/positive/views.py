import os
import shutil
from pathlib import Path

from django.core.files.storage import default_storage
from django.http import FileResponse, HttpResponse


def read_report(request):
    name = request.GET.get("name")
    with open("/srv/reports/" + name) as handle:
        return HttpResponse(handle.read())


def delete_upload(request):
    target = request.POST["file"]
    os.remove(os.path.join("/srv/uploads", target))
    return HttpResponse("ok")


def move_upload(request):
    shutil.move(request.GET["src"], "/srv/archive")
    return HttpResponse("ok")


def download(request):
    path = Path("/srv/files") / request.GET.get("f")
    return FileResponse(open(path, "rb"))


def stored(request):
    return default_storage.open(request.COOKIES.get("last"))

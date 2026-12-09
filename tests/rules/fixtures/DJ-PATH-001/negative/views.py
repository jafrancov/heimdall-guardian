import os
import uuid
from pathlib import Path

from django.core.files.storage import default_storage
from django.http import FileResponse, HttpResponse
from django.utils.text import get_valid_filename


def read_report(request):
    name = os.path.basename(request.GET.get("name", ""))
    with open(os.path.join("/srv/reports", name)) as handle:
        return HttpResponse(handle.read())


def read_fixed(request):
    with open("/srv/reports/summary.txt") as handle:
        return HttpResponse(handle.read())


def delete_upload(request):
    target = get_valid_filename(request.POST["file"])
    os.remove(os.path.join("/srv/uploads", target))
    return HttpResponse("ok")


def by_id(request):
    number = int(request.GET["id"])
    return FileResponse(open("/srv/files/%d.pdf" % number, "rb"))


def by_uuid(request):
    ident = uuid.UUID(request.GET["id"])
    return default_storage.open(f"docs/{ident}.pdf")


def config_path():
    return Path("/etc/app") / "settings.ini"

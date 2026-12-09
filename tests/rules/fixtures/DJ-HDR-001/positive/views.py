from django.http import FileResponse, HttpResponse


def export(request):
    response = HttpResponse(b"data", content_type="text/csv")
    response["Content-Disposition"] = "attachment; filename=" + request.GET.get("name")
    return response


def tagged(request):
    response = HttpResponse("ok")
    response.headers["X-Client"] = request.META.get("HTTP_X_CLIENT")
    return response


def download(request):
    return FileResponse(open("/srv/files/report.pdf", "rb"), filename=request.GET["as"])

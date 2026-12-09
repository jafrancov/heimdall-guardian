using System.IO;
using Microsoft.AspNetCore.Mvc;

namespace Demo.Controllers
{
    public class DownloadController : Controller
    {
        public IActionResult Export(string name)
        {
            Response.Headers["Content-Disposition"] = "attachment; filename=" + name;
            return Ok();
        }

        public IActionResult Tag()
        {
            Response.Headers.Add("X-Client", Request.Query["client"]);
            return Ok();
        }

        public IActionResult Report(string as_name)
        {
            var bytes = System.IO.File.ReadAllBytes("/srv/reports/latest.pdf");
            return File(bytes, "application/pdf", as_name);
        }

        public IActionResult Named()
        {
            var bytes = new byte[0];
            return File(bytes, "application/pdf", fileDownloadName: Request.Form["name"]);
        }
    }
}

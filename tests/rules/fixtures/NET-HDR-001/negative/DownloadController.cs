using System;
using System.IO;
using Microsoft.AspNetCore.Mvc;

namespace Demo.Controllers
{
    public class DownloadController : Controller
    {
        public IActionResult Export(string name)
        {
            var safe = Uri.EscapeDataString(name);
            Response.Headers["Content-Disposition"] = "attachment; filename*=UTF-8''" + safe;
            return Ok();
        }

        public IActionResult Fixed()
        {
            Response.Headers["Content-Disposition"] = "attachment; filename=\"report.csv\"";
            Response.Headers.Add("X-Frame-Options", "DENY");
            return Ok();
        }

        public IActionResult Go(string next)
        {
            Response.Headers["Location"] = next;
            return StatusCode(302);
        }

        public IActionResult Report(string name)
        {
            var bytes = new byte[0];
            return File(bytes, "application/pdf", Uri.EscapeDataString(name));
        }

        public IActionResult Report2()
        {
            var bytes = new byte[0];
            return File(bytes, "application/pdf", "report.pdf");
        }
    }
}

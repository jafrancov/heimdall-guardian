using System;
using System.IO;
using Microsoft.AspNetCore.Http;
using Microsoft.AspNetCore.Mvc;

namespace Demo.Controllers
{
    [ApiController]
    public class FilesController : ControllerBase
    {
        [HttpGet("read")]
        public IActionResult Read(string name)
        {
            var safe = Path.GetFileName(name);
            var text = System.IO.File.ReadAllText(Path.Combine("/srv/docs", safe));
            return Ok(text);
        }

        [HttpGet("report")]
        public IActionResult Report(int id)
        {
            var text = System.IO.File.ReadAllText("/srv/reports/" + id + ".txt");
            return Ok(text);
        }

        [HttpGet("by-guid")]
        public IActionResult ByGuid(string id)
        {
            var guid = Guid.Parse(id);
            return PhysicalFile("/srv/docs/" + guid + ".pdf", "application/pdf");
        }

        [HttpPost("upload")]
        public IActionResult Upload(IFormFile file)
        {
            var name = Path.GetFileName(file.FileName);
            using var stream = new FileStream(Path.Combine("/srv/uploads", name), FileMode.Create);
            file.CopyTo(stream);
            return Ok();
        }

        [HttpGet("config")]
        public IActionResult Config()
        {
            return Ok(System.IO.File.ReadAllText("/etc/app/settings.json"));
        }
    }
}

public class Helper
{
    public string Load(string name)
    {
        return System.IO.File.ReadAllText(name);
    }
}

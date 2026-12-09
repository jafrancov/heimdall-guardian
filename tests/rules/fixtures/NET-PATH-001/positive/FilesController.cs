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
            var text = System.IO.File.ReadAllText(Path.Combine("/srv/docs", name));
            return Ok(text);
        }

        [HttpGet("raw")]
        public IActionResult Raw()
        {
            var path = "/srv/docs/" + Request.Query["file"];
            return PhysicalFile(path, "application/octet-stream");
        }

        [HttpPost("upload")]
        public IActionResult Upload(IFormFile file)
        {
            using var stream = new FileStream(Path.Combine("/srv/uploads", file.FileName), FileMode.Create);
            file.CopyTo(stream);
            return Ok();
        }

        [HttpDelete("remove")]
        public IActionResult Remove(string name)
        {
            System.IO.File.Delete("/srv/docs/" + name);
            return NoContent();
        }
    }
}

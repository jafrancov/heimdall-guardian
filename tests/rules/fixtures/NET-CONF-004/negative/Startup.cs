using Microsoft.AspNetCore.Builder;
using Microsoft.AspNetCore.Http;
using Microsoft.Extensions.DependencyInjection;

namespace Demo
{
    public class Startup
    {
        public void ConfigureServices(IServiceCollection services)
        {
            services.AddSession(options =>
            {
                options.Cookie.HttpOnly = true;
                options.Cookie.SecurePolicy = CookieSecurePolicy.Always;
            });
        }

        public void Remember(HttpResponse response, string token)
        {
            response.Cookies.Append("remember", token, new CookieOptions { HttpOnly = true, Secure = true });
            response.Cookies.Append("cross", token, new CookieOptions { SameSite = SameSiteMode.None, Secure = true, HttpOnly = true });
            response.Cookies.Append("lax", token, new CookieOptions { SameSite = SameSiteMode.Lax, HttpOnly = true, Secure = true });
        }

        public void Legacy(System.Web.HttpResponse response)
        {
            var cookie = new System.Web.HttpCookie("legacy", "1");
            cookie.HttpOnly = true;
            cookie.Secure = true;
            response.Cookies.Add(cookie);
        }
    }
}

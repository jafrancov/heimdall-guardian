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
                options.Cookie.HttpOnly = false;
            });
            services.ConfigureApplicationCookie(options =>
            {
                options.Cookie.SecurePolicy = CookieSecurePolicy.None;
            });
        }

        public void Remember(HttpResponse response, string token)
        {
            response.Cookies.Append("remember", token, new CookieOptions { HttpOnly = false, Expires = null });
            response.Cookies.Append("pref", token, new CookieOptions { Secure = false });
            response.Cookies.Append("cross", token, new CookieOptions { SameSite = SameSiteMode.None });
        }

        public void Legacy(System.Web.HttpResponse response)
        {
            var cookie = new System.Web.HttpCookie("legacy", "1");
            cookie.HttpOnly = false;
            response.Cookies.Add(cookie);
        }
    }
}

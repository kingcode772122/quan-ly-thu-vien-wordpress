using apithuvien.Data;
using apithuvien.Models;
using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;

namespace apithuvien.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class SettingsController : ControllerBase
    {
        private readonly LibraryContext _context;
        public SettingsController(LibraryContext context)
        {
            _context = context;
        }

        // GET: api/settings/library
        [HttpGet("library")]
        public async Task<IActionResult> GetLibraryInfo()
        {
            var settings = await _context.Set<Setting>()
                .ToListAsync();

            var dict = settings.ToDictionary(s => s.SettingKey, s => s.SettingValue);

            return Ok(new
            {
                LibraryName = dict.GetValueOrDefault("library_name", "Thư Viện"),
                LibraryAddress = dict.GetValueOrDefault("library_address", ""),
                LibraryEmail = dict.GetValueOrDefault("library_email", ""),
                LibraryPhone = dict.GetValueOrDefault("library_phone", ""),
                LoanPeriodDays = dict.GetValueOrDefault("loan_period_days", "14"),
                FinePerDay = dict.GetValueOrDefault("fine_per_day", "2000"),
                MaxRenewals = dict.GetValueOrDefault("max_renewals", "2"),
                MaxBooksPublic = dict.GetValueOrDefault("max_books_public", "3"),
                MaxBooksStudent = dict.GetValueOrDefault("max_books_student", "5"),
                MaxBooksTeacher = dict.GetValueOrDefault("max_books_teacher", "7"),
            });
        }
    }
}
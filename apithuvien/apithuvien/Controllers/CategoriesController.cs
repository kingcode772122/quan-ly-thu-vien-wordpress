using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using apithuvien.Data;

namespace apithuvien.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class CategoriesController : ControllerBase
    {
        private readonly LibraryContext _context;
        public CategoriesController(LibraryContext context)
        {
            _context = context;
        }

        // GET: api/categories/with-count  ← GIỮ NGUYÊN CÁI CŨ
        [HttpGet("with-count")]
        public async Task<IActionResult> GetCategoriesWithCount()
        {
            var data = await _context.Categories
                .GroupJoin(
                    _context.Books.Where(b => b.Status == "active"),
                    c => c.Id,
                    b => b.CategoryId,
                    (c, books) => new
                    {
                        c.Id,
                        c.Name,
                        Count = books.Count()
                    }
                )
                .ToListAsync();
            return Ok(data);
        }

        // GET: api/categories  ← THÊM MỚI
        [HttpGet]
        public async Task<IActionResult> GetAll()
        {
            var categories = await _context.Categories
                .OrderBy(c => c.SortOrder)
                .Select(c => new { c.Id, c.Name, c.Slug })
                .ToListAsync();
            return Ok(categories);
        }
    }
}
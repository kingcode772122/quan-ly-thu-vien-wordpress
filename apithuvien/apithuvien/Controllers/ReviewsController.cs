using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using System.Security.Claims;
using apithuvien.Data;

namespace apithuvien.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class ReviewsController : ControllerBase
    {
        private readonly LibraryContext _context;

        public ReviewsController(LibraryContext context)
        {
            _context = context;
        }

        // GET: api/reviews/my
        [Authorize]
        [HttpGet("my")]
        public async Task<IActionResult> GetMyReviewCount()
        {
            var firebaseUid = User.FindFirst(ClaimTypes.NameIdentifier)?.Value;

            if (string.IsNullOrEmpty(firebaseUid))
            {
                return Unauthorized();
            }

            var member = await _context.Members
                .FirstOrDefaultAsync(m => m.FirebaseUid == firebaseUid);

            if (member == null)
            {
                return NotFound();
            }

            var reviewCount = await _context.Reviews
                .CountAsync(r => r.MemberId == member.Id);

            return Ok(new
            {
                reviewCount
            });
        }
    }
}
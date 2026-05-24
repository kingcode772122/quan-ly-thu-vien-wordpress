using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using System.Security.Claims;
using apithuvien.Data;

namespace apithuvien.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class NotificationsController : ControllerBase
    {
        private readonly LibraryContext _context;

        public NotificationsController(LibraryContext context)
        {
            _context = context;
        }

        // GET: api/notifications/my
        [Authorize]
        [HttpGet("my")]
        public async Task<IActionResult> GetMyNotifications()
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

            var notifications = await _context.Notifications
                .Where(n => n.MemberId == member.Id)
                .OrderByDescending(n => n.CreatedAt)
                .Select(n => new
                {
                    n.Id,
                    n.Type,
                    n.Subject,
                    n.Message,
                    n.IsRead,
                    n.CreatedAt
                })
                .ToListAsync();

            return Ok(notifications);
        }
    }
}
using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using apithuvien.Data;
using apithuvien.Models;
using FirebaseAdmin.Auth;

namespace apithuvien.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class MembersController : ControllerBase
    {
        private readonly LibraryContext _context;

        public MembersController(LibraryContext context)
        {
            _context = context;
        }

        // POST: api/members/register
        [HttpPost("register")]
        public async Task<IActionResult> Register([FromBody] RegisterRequest request)
        {
            try
            {
                // Kiểm tra đã tồn tại chưa
                var existing = await _context.Members
                    .FirstOrDefaultAsync(m => m.FirebaseUid == request.FirebaseUid);

                if (existing != null)
                    return BadRequest("Tài khoản đã tồn tại!");

                var member = new Member
                {
                    FirebaseUid = request.FirebaseUid,
                    FullName = request.Username,
                    Email = request.Email,
                    CardNumber = "TV" + DateTime.Now.Ticks.ToString().Substring(10),
                    MemberType = "public",
                    Status = "active",
                    CardIssued = DateTime.Now,
                    CardExpiry = DateTime.Now.AddYears(2),
                    CreatedAt = DateTime.Now
                };

                _context.Members.Add(member);
                await _context.SaveChangesAsync();

                return Ok(new
                {
                    member.Id,
                    member.FullName,
                    member.Email,
                    member.FirebaseUid,
                    member.CardNumber,
                    member.Status
                });
            }
            catch (Exception ex)
            {
                return BadRequest("Lỗi: " + ex.Message);
            }
        }

        public class RegisterRequest
        {
            public string FirebaseUid { get; set; } = "";
            public string Email { get; set; } = "";
            public string Username { get; set; } = "";
        }
        // POST: api/members/login
        [HttpPost("login")]
        public async Task<IActionResult> Login([FromBody] LoginRequest request)
        {
            try
            {
                var decodedToken = await FirebaseAuth.DefaultInstance.VerifyIdTokenAsync(request.Token);
                var firebaseUid = decodedToken.Uid;

                var member = await _context.Members
                    .FirstOrDefaultAsync(m => m.FirebaseUid == firebaseUid);

                if (member == null)
                    return NotFound("Không tìm thấy thành viên!");

                return Ok(new
                {
                    member.Id,
                    member.FullName,
                    member.Email,
                    member.FirebaseUid,
                    member.CardNumber,
                    member.MemberType,
                    member.CurrentBorrow,
                    member.MaxBorrow,
                    member.UnpaidFines,
                    member.Status
                });
            }
            catch (Exception ex)
            {
                return Unauthorized("Token không hợp lệ: " + ex.Message);
            }
        }

        // GET: api/members/profile
        [HttpGet("profile")]
        public async Task<IActionResult> GetProfile([FromHeader(Name = "Authorization")] string authorization)
        {
            try
            {
                var token = authorization.Replace("Bearer ", "");
                var decodedToken = await FirebaseAuth.DefaultInstance.VerifyIdTokenAsync(token);
                var firebaseUid = decodedToken.Uid;

                var member = await _context.Members
                    .FirstOrDefaultAsync(m => m.FirebaseUid == firebaseUid);

                if (member == null)
                    return NotFound("Không tìm thấy thành viên!");

                return Ok(member);
            }
            catch (Exception ex)
            {
                return Unauthorized("Token không hợp lệ: " + ex.Message);
            }
        }
        // PUT: api/members/update
        [HttpPut("update")]
        public async Task<IActionResult> UpdateProfile([FromBody] UpdateProfileRequest request)
        {
            try
            {
                var authorization = Request.Headers["Authorization"].ToString();
                if (string.IsNullOrEmpty(authorization))
                    return Unauthorized("Bạn cần đăng nhập!");

                var token = authorization.Replace("Bearer ", "");
                var decodedToken = await FirebaseAuth.DefaultInstance.VerifyIdTokenAsync(token);
                var firebaseUid = decodedToken.Uid;

                var member = await _context.Members
                    .FirstOrDefaultAsync(m => m.FirebaseUid == firebaseUid);

                if (member == null) return NotFound("Không tìm thấy thành viên!");

                member.FullName = request.FullName ?? member.FullName;
                member.Phone = request.Phone ?? member.Phone;
                member.Address = request.Address ?? member.Address;
                member.Gender = request.Gender ?? member.Gender;

                await _context.SaveChangesAsync();

                return Ok(new
                {
                    member.Id,
                    member.FullName,
                    member.Email,
                    member.Phone,
                    member.Address,
                    member.Gender,
                    member.CardNumber,
                    member.MemberType,
                    member.CardExpiry,
                    member.Status
                });
            }
            catch (Exception ex)
            {
                return Unauthorized("Token không hợp lệ: " + ex.Message);
            }
        }


    }

    // Chỉ cần token + email + username, KHÔNG lưu token vào database
    public class RegisterRequest
    {
        public string Token { get; set; } = "";
        public string Email { get; set; } = "";
        public string Username { get; set; } = "";
    }

    public class LoginRequest
    {
        public string Token { get; set; } = "";
    }


    public class UpdateProfileRequest
    {
        public string? FullName { get; set; }
        public string? Phone { get; set; }
        public string? Address { get; set; }
        public string? Gender { get; set; }
    }


}
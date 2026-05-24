using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using apithuvien.Data;
using apithuvien.Models;
using FirebaseAdmin.Auth;
using MailKit.Net.Smtp;
using MimeKit;
using Microsoft.Extensions.Configuration;

namespace apithuvien.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class VerifyController : ControllerBase
    {
        private readonly LibraryContext _context;
        private readonly IConfiguration _config;

        // Lưu tạm code xác thực trong memory
        // Key: firebaseUid, Value: (code, expire)
        private static Dictionary<string, (string Code, DateTime Expire)> _verifyStore = new();

        public VerifyController(LibraryContext context, IConfiguration config)
        {
            _context = context;
            _config = config;
        }

        // POST: api/verify/send - Gửi code xác thực qua email
        [HttpPost("send")]
        public async Task<IActionResult> SendCode()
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
                if (member.IsVerified) return BadRequest("Tài khoản đã được xác thực rồi!");
                if (string.IsNullOrEmpty(member.Email)) return BadRequest("Tài khoản chưa có email!");

                // Tạo code 6 số
                var code = new Random().Next(100000, 999999).ToString();
                var expire = DateTime.Now.AddMinutes(10);

                // Lưu vào memory
                _verifyStore[firebaseUid] = (code, expire);

                // Gửi email
                await SendEmail(member.Email, member.FullName, code);

                return Ok(new { message = $"Đã gửi code xác thực đến {member.Email}" });
            }
            catch (Exception ex)
            {
                return BadRequest("Lỗi: " + ex.Message);
            }
        }

        // POST: api/verify/confirm - Xác nhận code
        [HttpPost("confirm")]
        public async Task<IActionResult> ConfirmCode([FromBody] ConfirmRequest request)
        {
            try
            {
                var authorization = Request.Headers["Authorization"].ToString();
                if (string.IsNullOrEmpty(authorization))
                    return Unauthorized("Bạn cần đăng nhập!");

                var token = authorization.Replace("Bearer ", "");
                var decodedToken = await FirebaseAuth.DefaultInstance.VerifyIdTokenAsync(token);
                var firebaseUid = decodedToken.Uid;

                // Kiểm tra code trong memory
                if (!_verifyStore.ContainsKey(firebaseUid))
                    return BadRequest("Chưa gửi code xác thực hoặc code đã hết hạn!");

                var (savedCode, expire) = _verifyStore[firebaseUid];

                if (DateTime.Now > expire)
                {
                    _verifyStore.Remove(firebaseUid);
                    return BadRequest("Code đã hết hạn! Vui lòng gửi lại.");
                }

                if (request.Code != savedCode)
                    return BadRequest("Code không đúng! Vui lòng kiểm tra lại.");

                // Xác thực thành công → cập nhật DB
                var member = await _context.Members
                    .FirstOrDefaultAsync(m => m.FirebaseUid == firebaseUid);

                if (member == null) return NotFound("Không tìm thấy thành viên!");

                member.IsVerified = true;
                await _context.SaveChangesAsync();

                // Xóa code khỏi memory
                _verifyStore.Remove(firebaseUid);

                return Ok(new { message = "Xác thực tài khoản thành công!" });
            }
            catch (Exception ex)
            {
                return BadRequest("Lỗi: " + ex.Message);
            }
        }

        // GET: api/verify/status - Kiểm tra trạng thái xác thực
        [HttpGet("status")]
        public async Task<IActionResult> GetStatus()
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

                return Ok(new
                {
                    isVerified = member.IsVerified,
                    email = member.Email,
                    fullName = member.FullName
                });
            }
            catch (Exception ex)
            {
                return BadRequest("Lỗi: " + ex.Message);
            }
        }

        // Hàm gửi email
        private async Task SendEmail(string toEmail, string toName, string code)
        {
            var emailSettings = _config.GetSection("EmailSettings");

            var message = new MimeMessage();
            message.From.Add(new MailboxAddress("Thư Viện App", emailSettings["Email"]));
            message.To.Add(new MailboxAddress(toName, toEmail));
            message.Subject = "Mã xác thực tài khoản Thư Viện";

            message.Body = new TextPart("html")
            {
                Text = $@"
                <div style='font-family: Arial, sans-serif; max-width: 500px; margin: 0 auto;'>
                    <h2 style='color: #4A90D9;'>🔐 Xác thực tài khoản</h2>
                    <p>Xin chào <strong>{toName}</strong>,</p>
                    <p>Mã xác thực của bạn là:</p>
                    <div style='background: #f0f7ff; border-radius: 12px; padding: 20px; text-align: center; margin: 20px 0;'>
                        <h1 style='color: #4A90D9; letter-spacing: 8px; font-size: 36px; margin: 0;'>{code}</h1>
                    </div>
                    <p style='color: #999;'>Mã có hiệu lực trong <strong>10 phút</strong>.</p>
                    <p style='color: #999;'>Nếu bạn không yêu cầu xác thực, hãy bỏ qua email này.</p>
                    <hr style='border: none; border-top: 1px solid #eee;'>
                    <p style='color: #ccc; font-size: 12px;'>© 2026 Thư Viện App</p>
                </div>"
            };

            using var client = new SmtpClient();
            await client.ConnectAsync(emailSettings["Host"], int.Parse(emailSettings["Port"]!), false);
            await client.AuthenticateAsync(emailSettings["Email"], emailSettings["Password"]);
            await client.SendAsync(message);
            await client.DisconnectAsync(true);
        }
    }

    public class ConfirmRequest
    {
        public string Code { get; set; } = "";
    }
}
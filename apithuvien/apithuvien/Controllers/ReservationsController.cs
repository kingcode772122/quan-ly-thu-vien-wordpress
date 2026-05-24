using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using apithuvien.Data;
using apithuvien.Models;
using FirebaseAdmin.Auth;

namespace apithuvien.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class ReservationsController : ControllerBase
    {
        private readonly LibraryContext _context;

        public ReservationsController(LibraryContext context)
        {
            _context = context;
        }

        // POST: api/reservations - Đặt mượn sách
        [HttpPost]
        public async Task<IActionResult> CreateReservation([FromBody] CreateReservationRequest request)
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

                if (member == null)
                    return NotFound("Không tìm thấy thành viên!");

                // Kiểm tra xác thực
                if (!member.IsVerified)
                    return BadRequest("Tài khoản chưa xác thực! Vui lòng xác thực email trước.");

                // Kiểm tra trạng thái
                if (member.Status != "active")
                    return BadRequest("Tài khoản đang bị khóa!");

                // Kiểm tra tiền phạt
                if (member.UnpaidFines > 0)
                    return BadRequest($"Bạn còn {member.UnpaidFines.ToString("N0")}đ tiền phạt chưa thanh toán!");

                // Kiểm tra giới hạn mượn
                if (member.CurrentBorrow >= member.MaxBorrow)
                    return BadRequest($"Bạn đã đạt giới hạn {member.MaxBorrow} cuốn sách!");

                // Kiểm tra sách tồn tại
                var book = await _context.Books.FindAsync(request.BookId);
                if (book == null)
                    return NotFound("Không tìm thấy sách!");

                if (book.AvailableCopies <= 0)
                    return BadRequest("Sách hiện không có sẵn!");

                // Kiểm tra đã đặt chưa
                var existing = await _context.Reservations
                    .FirstOrDefaultAsync(r =>
                        r.MemberId == member.Id &&
                        r.BookId == request.BookId &&
                        r.Status == "pending");

                if (existing != null)
                    return BadRequest("Bạn đã đặt mượn sách này rồi!");

                // Tạo reservation
                var reservation = new Reservation
                {
                    MemberId = member.Id,
                    BookId = request.BookId,
                    ReservedAt = DateTime.Now,
                    ExpiresAt = DateTime.Now.AddDays(3),
                    Status = "pending",
                    Notes = request.Notes
                };

                _context.Reservations.Add(reservation);
                await _context.SaveChangesAsync();

                return Ok(new
                {
                    reservation.Id,
                    reservation.Status,
                    reservation.ReservedAt,
                    reservation.ExpiresAt,
                    BookTitle = book.Title,
                    message = "Đặt mượn sách thành công! Vui lòng chờ thư viện xét duyệt."
                });
            }
            catch (Exception ex)
            {
                return BadRequest("Lỗi: " + ex.Message);
            }
        }

        // GET: api/reservations/my - Lấy danh sách đặt mượn của tôi
        [HttpGet("my")]
        public async Task<IActionResult> GetMyReservations()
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

                var reservations = await _context.Reservations
                    .Where(r => r.MemberId == member.Id)
                    .OrderByDescending(r => r.ReservedAt)
                    .Select(r => new
                    {
                        r.Id,
                        r.Status,
                        r.ReservedAt,
                        r.ExpiresAt,
                        r.ApprovedAt,
                        r.RejectReason,
                        r.Notes,
                        Book = _context.Books
                            .Where(b => b.Id == r.BookId)
                            .Select(b => new
                            {
                                b.Id,
                                b.Title,
                                b.CoverImage,
                                b.AvailableCopies,
                            })
                            .FirstOrDefault(),
                    })
                    .ToListAsync();

                return Ok(reservations);
            }
            catch (Exception ex)
            {
                return BadRequest("Lỗi: " + ex.Message);
            }
        }

        // DELETE: api/reservations/{id} - Hủy đặt mượn
        [HttpDelete("{id}")]
        public async Task<IActionResult> CancelReservation(int id)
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

                var reservation = await _context.Reservations
                    .FirstOrDefaultAsync(r => r.Id == id && r.MemberId == member.Id);

                if (reservation == null) return NotFound("Không tìm thấy đơn đặt mượn!");

                if (reservation.Status != "pending")
                    return BadRequest("Chỉ có thể hủy đơn đang chờ duyệt!");

                reservation.Status = "cancelled";
                await _context.SaveChangesAsync();

                return Ok(new { message = "Hủy đặt mượn thành công!" });
            }
            catch (Exception ex)
            {
                return BadRequest("Lỗi: " + ex.Message);
            }
        }
    }

    public class CreateReservationRequest
    {
        public int BookId { get; set; }
        public string? Notes { get; set; }
    }
}
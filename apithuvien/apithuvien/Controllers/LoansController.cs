using apithuvien.Data;
using apithuvien.Models;
using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using System.Security.Claims;

namespace apithuvien.Controllers
{
    [Route("api/[controller]")]
    [ApiController]
    public class LoansController : ControllerBase
    {
        private readonly LibraryContext _context;

        public LoansController(LibraryContext context)
        {
            _context = context;
        }

        // =========================
        // LẤY TOÀN BỘ LOAN
        // GET: api/loans
        // =========================
        [HttpGet]
        public async Task<IActionResult> GetAll()
        {
            var loans = await _context.Loans
                .Include(x => x.Book)
                .Include(x => x.Member)
                .OrderByDescending(x => x.CreatedAt)
                .ToListAsync();

            return Ok(loans);
        }

        // =========================
        // LẤY LOAN CỦA USER HIỆN TẠI
        // GET: api/loans/my
        // =========================
        [Authorize]
        [HttpGet("my")]
        public async Task<IActionResult> GetMyLoans()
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
                return NotFound(new
                {
                    message = "Không tìm thấy member"
                });
            }

            var loans = await _context.Loans
                .Include(x => x.Book)
                .Where(x =>
                    x.MemberId == member.Id &&
                    x.Status == "active")
                .OrderByDescending(x => x.CreatedAt)
                .ToListAsync();

            return Ok(loans);
        }

        // =========================
        // LẤY CHI TIẾT 1 LOAN
        // GET: api/loans/5
        // =========================
        [HttpGet("{id}")]
        public async Task<IActionResult> GetById(int id)
        {
            var loan = await _context.Loans
                .Include(x => x.Book)
                .Include(x => x.Member)
                .FirstOrDefaultAsync(x => x.Id == id);

            if (loan == null)
            {
                return NotFound();
            }

            return Ok(loan);
        }

        // =========================
        // TẠO PHIẾU MƯỢN
        // POST: api/loans
        // =========================
        [HttpPost]
        public async Task<IActionResult> CreateLoan([FromBody] Loan model)
        {
            model.CreatedAt = DateTime.Now;
            model.UpdatedAt = DateTime.Now;

            _context.Loans.Add(model);

            await _context.SaveChangesAsync();

            return Ok(new
            {
                message = "Mượn sách thành công"
            });
        }

        // =========================
        // GIA HẠN
        // PUT: api/loans/renew/5
        // =========================
        [HttpPut("renew/{id}")]
        public async Task<IActionResult> RenewLoan(int id)
        {
            var loan = await _context.Loans
                .FirstOrDefaultAsync(x => x.Id == id);

            if (loan == null)
            {
                return NotFound();
            }

            if (loan.Status != "active")
            {
                return BadRequest(new
                {
                    message = "Loan không còn hoạt động"
                });
            }

            if (loan.Renewals >= loan.MaxRenewals)
            {
                return BadRequest(new
                {
                    message = "Đã hết lượt gia hạn"
                });
            }

            loan.Renewals += 1;

            loan.DueDate = loan.DueDate.AddDays(7);

            loan.UpdatedAt = DateTime.Now;

            await _context.SaveChangesAsync();

            return Ok(new
            {
                message = "Gia hạn thành công"
            });
        }

        // =========================
        // TRẢ SÁCH
        // PUT: api/loans/return/5
        // =========================
        [HttpPut("return/{id}")]
        public async Task<IActionResult> ReturnBook(int id)
        {
            var loan = await _context.Loans
                .FirstOrDefaultAsync(x => x.Id == id);

            if (loan == null)
            {
                return NotFound();
            }

            loan.Status = "returned";

            loan.ReturnDate = DateTime.Now;

            // tính quá hạn
            if (loan.ReturnDate > loan.DueDate)
            {
                var overdueDays =
                    (loan.ReturnDate.Value - loan.DueDate).Days;

                loan.OverdueDays = overdueDays;

                loan.FineAmount =
                    overdueDays * loan.FinePerDay;

                loan.FineStatus = "unpaid";
            }

            loan.UpdatedAt = DateTime.Now;

            await _context.SaveChangesAsync();

            return Ok(new
            {
                message = "Trả sách thành công"
            });
        }

        // =========================
        // XÓA LOAN
        // DELETE: api/loans/5
        // =========================
        [HttpDelete("{id}")]
        public async Task<IActionResult> Delete(int id)
        {
            var loan = await _context.Loans
                .FirstOrDefaultAsync(x => x.Id == id);

            if (loan == null)
            {
                return NotFound();
            }

            _context.Loans.Remove(loan);

            await _context.SaveChangesAsync();

            return Ok(new
            {
                message = "Xóa thành công"
            });
        }
    }
}
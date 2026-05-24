using apithuvien.Data;
using apithuvien.Models;
using apithuvien.Services;
using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using Nest;


namespace apithuvien.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class BooksController : ControllerBase
    {
        private readonly LibraryContext _context;
        private readonly ElasticService _elastic;

        public BooksController(LibraryContext context)
        {
            _context = context;
            _elastic = new ElasticService();
        }

        // GET: api/books
        [HttpGet]
        public async Task<IActionResult> GetAll()
        {
            var books = await _context.Books
                .Where(b => b.Status == "active")
                .Select(b => new
                {
                    b.Id,
                    b.Title,
                    b.Isbn,
                    b.CoverImage,
                    b.AvailableCopies,
                    b.TotalCopies,
                    b.Price,
                    b.LocationShelf,
                    b.BorrowCount,
                    b.AverageRating
                })
                .ToListAsync();

            return Ok(books);
        }

        // GET: api/books/1
        [HttpGet("{id}")]
        public async Task<IActionResult> GetById(int id)
        {
            var book = await _context.Books.FindAsync(id);
            if (book == null) return NotFound("Không tìm thấy sách!");
            return Ok(book);
        }

        // GET: api/books/search?keyword=harry// category
        [HttpGet("search")]
        public async Task<IActionResult> Search(
     [FromQuery] string? keyword,
     [FromQuery] int? categoryId)
        {
            var response = await _elastic.Client.SearchAsync<Book>(s => s
                .Query(q =>
                {
                    QueryContainer query = q.MatchAll();

                    // search keyword
                    if (!string.IsNullOrWhiteSpace(keyword))
                    {
                        query &= q.MultiMatch(m => m
                            .Fields(f => f
                                .Field(b => b.Title)
                                .Field(b => b.Description)
                                .Field(b => b.Isbn)
                            )
                            .Query(keyword)
                            .Fuzziness(Fuzziness.Auto)
                        );
                    }

                    // filter category
                    if (categoryId.HasValue)
                    {
                        query &= q.Term(t => t
                            .Field(b => b.CategoryId)
                            .Value(categoryId.Value)
                        );
                    }

                    return query;
                })
            );

            var books = response.Documents.Select(b => new
            {
                b.Id,
                b.Title,
                b.Isbn,
                b.CoverImage,
                b.CategoryId,
                b.AvailableCopies,
                b.Price
            });

            return Ok(books);
        }
        // GET: api/books/detail/1 - Chi tiết sách đầy đủ
        [HttpGet("detail/{id}")]
        public async Task<IActionResult> GetDetail(int id)
        {
            var book = await _context.Books
                .Where(b => b.Id == id)
                .Select(b => new
                {
                    b.Id,
                    b.Title,
                    b.Isbn,
                    b.CoverImage,
                    b.Description,
                    b.PublishedYear,
                    b.Pages,
                    b.Language,
                    b.Price,
                    b.TotalCopies,
                    b.AvailableCopies,
                    b.BorrowCount,
                    b.LocationShelf,
                    b.Status,
                    Category = _context.Categories
                        .Where(c => c.Id == b.CategoryId)
                        .Select(c => c.Name)
                        .FirstOrDefault(),
                    Publisher = _context.Publishers
                        .Where(p => p.Id == b.PublisherId)
                        .Select(p => p.Name)
                        .FirstOrDefault(),
                    Authors = _context.Set<BookAuthor>()
                        .Where(ba => ba.BookId == b.Id)
                        .Join(_context.Authors,
                            ba => ba.AuthorId,
                            a => a.Id,
                            (ba, a) => a.FullName)
                        .ToList(),
                })
                .FirstOrDefaultAsync();

            if (book == null) return NotFound("Không tìm thấy sách!");
            return Ok(book);
        }

        // GET: api/books/related/1 - Sách liên quan cùng thể loại
        [HttpGet("related/{id}")]
        public async Task<IActionResult> GetRelated(int id)
        {
            var book = await _context.Books.FindAsync(id);
            if (book == null) return NotFound();

            var related = await _context.Books
                .Where(b => b.CategoryId == book.CategoryId && b.Id != id && b.Status == "active")
                .Take(6)
                .Select(b => new
                {
                    b.Id,
                    b.Title,
                    b.CoverImage,
                    b.Price,
                    b.AvailableCopies,
                })
                .ToListAsync();

            return Ok(related);
        }

        // GET: api/books/reviews/1 - Lấy đánh giá sách
        [HttpGet("reviews/{id}")]
        public async Task<IActionResult> GetReviews(int id)
        {
            var reviews = await _context.Set<Review>()
                .Where(r => r.BookId == id && r.IsApproved)
                .OrderByDescending(r => r.CreatedAt)
                .Select(r => new
                {
                    r.Id,
                    r.Rating,
                    r.ReviewText,
                    r.CreatedAt,
                    MemberName = _context.Members
                        .Where(m => m.Id == r.MemberId)
                        .Select(m => m.FullName)
                        .FirstOrDefault() ?? "Ẩn danh",
                })
                .ToListAsync();

            var avgRating = reviews.Any() ? reviews.Average(r => r.Rating) : 0;

            return Ok(new
            {
                Reviews = reviews,
                AverageRating = Math.Round(avgRating, 1),
                TotalReviews = reviews.Count
            });
        }

        // POST: api/books/reviews - Thêm đánh giá
        [HttpPost("reviews")]
        public async Task<IActionResult> AddReview(
            [FromBody] AddReviewRequest request,
            [FromHeader(Name = "Authorization")] string authorization)
        {
            try
            {
                var token = authorization.Replace("Bearer ", "");
                var decodedToken = await FirebaseAdmin.Auth.FirebaseAuth.DefaultInstance.VerifyIdTokenAsync(token);
                var firebaseUid = decodedToken.Uid;

                var member = await _context.Members
                    .FirstOrDefaultAsync(m => m.FirebaseUid == firebaseUid);

                if (member == null) return Unauthorized("Bạn cần đăng nhập!");

                // Kiểm tra đã review chưa
                var existing = await _context.Set<Review>()
                    .FirstOrDefaultAsync(r => r.BookId == request.BookId && r.MemberId == member.Id);

                if (existing != null) return BadRequest("Bạn đã đánh giá sách này rồi!");

                var review = new Review
                {
                    BookId = request.BookId,
                    MemberId = member.Id,
                    Rating = request.Rating,
                    ReviewText = request.ReviewText,
                    IsApproved = true,
                    CreatedAt = DateTime.Now
                };

                _context.Set<Review>().Add(review);
                await _context.SaveChangesAsync();

                return Ok(new { message = "Đánh giá thành công!" });
            }
            catch (Exception ex)
            {
                return Unauthorized("Token không hợp lệ: " + ex.Message);
            }
        }

        public class AddReviewRequest
        {
            public int BookId { get; set; }
            public int Rating { get; set; }
            public string ReviewText { get; set; } = "";
        }



        [HttpPost("sync")]
        public async Task<IActionResult> SyncBooks()
        {
            var books = await _context.Books.ToListAsync();

            await _elastic.Client.IndexManyAsync(books);
            await _elastic.Client.Indices.RefreshAsync("books");

            return Ok(new
            {
                message = "Sync thành công!",
                total = books.Count
            });
        }

    }

}
using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_books")]
    public class Book
    {
        [Key]
        public int Id { get; set; }

        [Column("isbn")]
        public string? Isbn { get; set; }

        [Column("title")]
        public string Title { get; set; } = "";

        [Column("publisher_id")]
        public int? PublisherId { get; set; }

        [Column("category_id")]
        public int? CategoryId { get; set; }

        [Column("language")]
        public string Language { get; set; } = "vi";

        [Column("published_year")]
        public int? PublishedYear { get; set; }

        [Column("pages")]
        public int? Pages { get; set; }

        [Column("description")]
        public string? Description { get; set; }

        [Column("cover_image")]
        public string? CoverImage { get; set; }

        [Column("location_shelf")]
        public string? LocationShelf { get; set; }

        [Column("price")]
        public decimal Price { get; set; } = 0;

        [Column("total_copies")]
        public int TotalCopies { get; set; } = 1;

        [Column("available_copies")]
        public int AvailableCopies { get; set; } = 1;

        [Column("status")]
        public string Status { get; set; } = "active";

        [Column("borrow_count")]
        public int BorrowCount { get; set; } = 0;
        // ⭐ Điểm trung bình
        [Column("average_rating")]
        public decimal AverageRating { get; set; } = 0;

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;
    }
}
using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_reviews")]
    public class Review
    {
        [Key]
        public int Id { get; set; }

        [Column("book_id")]
        public int BookId { get; set; }

        [Column("member_id")]
        public int MemberId { get; set; }

        [Column("rating")]
        public int Rating { get; set; }

        [Column("review_text")]
        public string? ReviewText { get; set; }

        [Column("is_approved")]
        public bool IsApproved { get; set; } = false;

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;
    }
}
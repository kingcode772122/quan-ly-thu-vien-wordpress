using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_book_copies")]
    public class BookCopy
    {
        [Key]
        public int Id { get; set; }

        [Column("book_id")]
        public int BookId { get; set; }

        [Column("barcode")]
        public string Barcode { get; set; } = "";

        [Column("book_condition")]
        public string BookCondition { get; set; } = "good";

        [Column("acquired_date")]
        public DateTime? AcquiredDate { get; set; }

        [Column("acquired_price")]
        public decimal AcquiredPrice { get; set; } = 0;

        [Column("source")]
        public string Source { get; set; } = "purchase";

        [Column("notes")]
        public string? Notes { get; set; }

        [Column("status")]
        public string Status { get; set; } = "available";

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;

        // Navigation
        [ForeignKey("BookId")]
        public Book? Book { get; set; }
    }
}
using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_loans")]
    public class Loan
    {
        [Key]
        public int Id { get; set; }

        [Column("loan_code")]
        public string LoanCode { get; set; } = "";

        [Column("member_id")]
        public int MemberId { get; set; }

        [Column("book_id")]
        public int BookId { get; set; }

        [Column("copy_id")]
        public int CopyId { get; set; }

        [Column("loan_date")]
        public DateTime LoanDate { get; set; }

        [Column("due_date")]
        public DateTime DueDate { get; set; }

        [Column("return_date")]
        public DateTime? ReturnDate { get; set; }

        [Column("renewals")]
        public int Renewals { get; set; } = 0;

        [Column("max_renewals")]
        public int MaxRenewals { get; set; } = 2;

        [Column("fine_per_day")]
        public decimal FinePerDay { get; set; } = 2000;

        [Column("overdue_days")]
        public int OverdueDays { get; set; } = 0;

        [Column("fine_amount")]
        public decimal FineAmount { get; set; } = 0;

        [Column("fine_status")]
        public string FineStatus { get; set; } = "none";

        [Column("status")]
        public string Status { get; set; } = "active";

        [Column("notes")]
        public string? Notes { get; set; }

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;

        [Column("updated_at")]
        public DateTime UpdatedAt { get; set; } = DateTime.Now;

        // Navigation properties
        [ForeignKey("MemberId")]
        public Member? Member { get; set; }

        [ForeignKey("BookId")]
        public Book? Book { get; set; }
    }
}
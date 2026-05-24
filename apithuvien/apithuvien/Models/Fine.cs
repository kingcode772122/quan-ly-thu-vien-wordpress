using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_fines")]
    public class Fine
    {
        [Key]
        public int Id { get; set; }

        [Column("loan_id")]
        public int LoanId { get; set; }

        [Column("member_id")]
        public int MemberId { get; set; }

        [Column("fine_type")]
        public string FineType { get; set; } = "overdue";

        [Column("amount")]
        public decimal Amount { get; set; } = 0;

        [Column("description")]
        public string? Description { get; set; }

        [Column("status")]
        public string Status { get; set; } = "pending";

        [Column("paid_amount")]
        public decimal PaidAmount { get; set; } = 0;

        [Column("paid_at")]
        public DateTime? PaidAt { get; set; }

        [Column("payment_method")]
        public string PaymentMethod { get; set; } = "cash";

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;

        // Navigation
        [ForeignKey("LoanId")]
        public Loan? Loan { get; set; }

        [ForeignKey("MemberId")]
        public Member? Member { get; set; }
    }
}
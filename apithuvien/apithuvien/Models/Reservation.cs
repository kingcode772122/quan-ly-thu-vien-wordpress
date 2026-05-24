using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_reservations")]
    public class Reservation
    {
        [Key]
        public int Id { get; set; }

        [Column("member_id")]
        public int MemberId { get; set; }

        [Column("book_id")]
        public int BookId { get; set; }

        [Column("reserved_at")]
        public DateTime ReservedAt { get; set; } = DateTime.Now;

        [Column("expires_at")]
        public DateTime? ExpiresAt { get; set; }

        [Column("notified_at")]
        public DateTime? NotifiedAt { get; set; }

        [Column("fulfilled_at")]
        public DateTime? FulfilledAt { get; set; }

        [Column("loan_id")]
        public int? LoanId { get; set; }

        [Column("status")]
        public string Status { get; set; } = "pending";

        [Column("approved_at")]
        public DateTime? ApprovedAt { get; set; }

        [Column("reject_reason")]
        public string? RejectReason { get; set; }

        [Column("notes")]
        public string? Notes { get; set; }
    }
}
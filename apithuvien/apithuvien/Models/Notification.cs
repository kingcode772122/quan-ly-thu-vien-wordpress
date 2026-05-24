using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_notifications")]
    public class Notification
    {
        [Key]
        public int Id { get; set; }

        [Column("member_id")]
        public int MemberId { get; set; }

        [Column("type")]
        public string Type { get; set; } = "";

        [Column("subject")]
        public string Subject { get; set; } = "";

        [Column("message")]
        public string Message { get; set; } = "";

        [Column("channel")]
        public string Channel { get; set; } = "email";

        [Column("is_read")]
        public bool IsRead { get; set; } = false;

        [Column("sent_at")]
        public DateTime? SentAt { get; set; }

        [Column("read_at")]
        public DateTime? ReadAt { get; set; }

        [Column("loan_id")]
        public int? LoanId { get; set; }

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;

        // Navigation
        [ForeignKey("MemberId")]
        public Member? Member { get; set; }
    }
}
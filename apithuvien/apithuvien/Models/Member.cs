using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_members")]
    public class Member
    {
        [Key]
        public int Id { get; set; }

        [Column("wp_user_id")]
        public long? WpUserId { get; set; }

        [Column("firebase_uid")]
        public string? FirebaseUid { get; set; }

        [Column("card_number")]
        public string CardNumber { get; set; } = "";

        [Column("full_name")]
        public string FullName { get; set; } = "";

        [Column("gender")]
        public string? Gender { get; set; }

        [Column("birth_date")]
        public DateTime? BirthDate { get; set; }

        [Column("id_card")]
        public string? IdCard { get; set; }

        [Column("member_type")]
        public string MemberType { get; set; } = "public";

        [Column("email")]
        public string? Email { get; set; }

        [Column("phone")]
        public string? Phone { get; set; }

        [Column("address")]
        public string? Address { get; set; }

        [Column("avatar_url")]
        public string? AvatarUrl { get; set; }

        [Column("department")]
        public string? Department { get; set; }

        [Column("student_id")]
        public string? StudentId { get; set; }

        [Column("max_borrow")]
        public int MaxBorrow { get; set; } = 5;

        [Column("current_borrow")]
        public int CurrentBorrow { get; set; } = 0;

        [Column("total_borrowed")]
        public int TotalBorrowed { get; set; } = 0;

        [Column("total_fines")]
        public decimal TotalFines { get; set; } = 0;

        [Column("unpaid_fines")]
        public decimal UnpaidFines { get; set; } = 0;

        [Column("card_issued")]
        public DateTime? CardIssued { get; set; }

        [Column("card_expiry")]
        public DateTime? CardExpiry { get; set; }

        [Column("status")]
        public string Status { get; set; } = "active";

        [Column("notes")]
        public string? Notes { get; set; }

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;

        [Column("updated_at")]
        public DateTime UpdatedAt { get; set; } = DateTime.Now;

        [Column("is_verified")]
        public bool IsVerified { get; set; } = false;
    }
}
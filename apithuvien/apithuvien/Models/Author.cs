using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_authors")]
    public class Author
    {
        [Key]
        public int Id { get; set; }

        [Column("full_name")]
        public string FullName { get; set; } = "";

        [Column("pen_name")]
        public string? PenName { get; set; }

        [Column("country_id")]
        public int? CountryId { get; set; }

        [Column("birth_date")]
        public DateTime? BirthDate { get; set; }

        [Column("death_date")]
        public DateTime? DeathDate { get; set; }

        [Column("biography")]
        public string? Biography { get; set; }

        [Column("email")]
        public string? Email { get; set; }

        [Column("website")]
        public string? Website { get; set; }

        [Column("avatar_url")]
        public string? AvatarUrl { get; set; }

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;
    }
}
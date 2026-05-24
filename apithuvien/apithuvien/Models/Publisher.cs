using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_publishers")]
    public class Publisher
    {
        [Key]
        public int Id { get; set; }

        [Column("name")]
        public string Name { get; set; } = "";

        [Column("short_name")]
        public string? ShortName { get; set; }

        [Column("country_id")]
        public int? CountryId { get; set; }

        [Column("address")]
        public string? Address { get; set; }

        [Column("phone")]
        public string? Phone { get; set; }

        [Column("email")]
        public string? Email { get; set; }

        [Column("website")]
        public string? Website { get; set; }

        [Column("logo_url")]
        public string? LogoUrl { get; set; }

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;
    }
}
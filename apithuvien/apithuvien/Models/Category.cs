using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_categories")]
    public class Category
    {
        [Key]
        public int Id { get; set; }

        [Column("name")]
        public string Name { get; set; } = "";

        [Column("slug")]
        public string Slug { get; set; } = "";

        [Column("description")]
        public string? Description { get; set; }

        [Column("parent_id")]
        public int? ParentId { get; set; }

        [Column("image_url")]
        public string? ImageUrl { get; set; }

        [Column("sort_order")]
        public int SortOrder { get; set; } = 0;

        [Column("created_at")]
        public DateTime CreatedAt { get; set; } = DateTime.Now;
    }
}
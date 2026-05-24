using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_book_authors")]
    public class BookAuthor
    {
        [Column("book_id")]
        public int BookId { get; set; }

        [Column("author_id")]
        public int AuthorId { get; set; }

        [Column("role")]
        public string Role { get; set; } = "author";
    }
}
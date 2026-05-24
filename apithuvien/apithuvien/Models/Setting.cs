using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace apithuvien.Models
{
    [Table("wp_lib_settings")]
    public class Setting
    {
        [Key]
        [Column("setting_key")]
        public string SettingKey { get; set; } = "";

        [Column("setting_value")]
        public string? SettingValue { get; set; }

        [Column("setting_type")]
        public string? SettingType { get; set; }

        [Column("description")]
        public string? Description { get; set; }
    }
}
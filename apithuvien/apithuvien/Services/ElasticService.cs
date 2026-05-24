using Nest;

namespace apithuvien.Services
{
    public class ElasticService
    {
        public ElasticClient Client { get; }

        public ElasticService()
        {
            var settings = new ConnectionSettings(
                new Uri("http://localhost:9200"))
                .DefaultIndex("books");

            Client = new ElasticClient(settings);
        }
    }
}
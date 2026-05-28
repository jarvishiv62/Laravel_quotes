import axios from "axios";
import { load } from "cheerio";

async function scrapeQuotes() {
    try {
        const res = await axios.get("http://quotes.toscrape.com/");
        const $ = load(res.data);
        const data = [];

        $(".quote").each((_, el) => {
            const quote = $(el).find(".text").text();
            const author = $(el).find(".author").text();
            data.push({ quote, author });
        });

        const quotes = data.slice(0, 10);
        console.log("Scraped Quotes: ", quotes);

        // laravel sending
            try {
                const response = await axios.get("http://localhost:8000/api/quotes", {
                    params: { quotes: JSON.stringify(quotes) },
                });
                console.log("API Response : ", response.data);
            } catch (error) {
                console.error("Error sending data to API: ", error.message);
            }
    } catch (error) {
        console.error("Error scraping site:", error.message);
    }
}

scrapeQuotes();

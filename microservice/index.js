const express = require("express");
const playwright = require("playwright");

const app = express();

app.get("/scrape", async (req, res) => {
    const url = req.query.url;
    if (!url) return res.json({ error: "URL missing" });

    try {
        const browser = await playwright.chromium.launch({
            headless: true,
            args: [
                "--no-sandbox",
                "--disable-setuid-sandbox",
                "--disable-blink-features=AutomationControlled"
            ]
        });

        const page = await browser.newPage({
            userAgent: "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome Safari"
        });

        await page.goto(url, { waitUntil: "domcontentloaded", timeout: 60000 });

        const html = await page.content();
        await browser.close();

        res.send(html);

    } catch (e) {
        console.error(e);
        res.status(500).json({ error: "Scraping failed", details: e.message });
    }
});

app.listen(3001, () => console.log("Microserviço rodando na porta 3001"));

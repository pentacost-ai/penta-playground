# Scraping

HTTP fetching and scraping for Pentecost AI (church sites, sitemaps, site analysis).

## HTTP requests: use the fetch helper

All project HTTP requests (sitemap fetching, page scraping, site scanning) should go through the central fetch helper so behavior is consistent (timeouts, User-Agent, retries, error handling).

```python
from scraping.fetch import fetch

# Basic usage
resp = fetch("https://example.com/sitemap.xml")
if resp is not None:
    print(resp.text)
else:
    # Request failed after retries
    pass

# Optional: custom timeout, no User-Agent, or pass-through to requests
resp = fetch("https://example.com/page", timeout=15, user_agent=None)
resp = fetch("https://example.com/api", headers={"Accept": "application/json"})
```

The helper provides:

- **Timeout**: 30s default (connect + read); override with `timeout=...`.
- **User-Agent**: `PentecostAI-Scraper/1.0` by default; set `user_agent=None` to omit.
- **Retries**: 2 retries with backoff on failure; returns `None` if all attempts fail.

Do not use `curl` in committed automation; use this module. Use curl only for ad-hoc checks in the terminal.

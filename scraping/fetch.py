"""
Central HTTP fetch helper for scraping and site analysis.

Use this module for all project HTTP requests (sitemap fetching, page scraping,
site scanning). It provides consistent timeouts, User-Agent, retries, and
error handling so scripts behave the same way.

Example:
    from scraping.fetch import fetch

    resp = fetch("https://example.com/sitemap.xml")
    if resp is not None:
        print(resp.text)
"""

from __future__ import annotations

import time
from typing import Any

import requests


DEFAULT_TIMEOUT = 30
DEFAULT_USER_AGENT = "PentecostAI-Scraper/1.0 (+https://pentecost.ai)"
MAX_RETRIES = 2
RETRY_BACKOFF = 1.0


def fetch(
    url: str,
    *,
    timeout: int | float = DEFAULT_TIMEOUT,
    user_agent: str | None = DEFAULT_USER_AGENT,
    retries: int = MAX_RETRIES,
    **kwargs: Any,
) -> requests.Response | None:
    """
    Fetch a URL with timeout, optional User-Agent, and retries.

    Args:
        url: URL to fetch.
        timeout: Request timeout in seconds (connect + read). Default 30.
        user_agent: User-Agent header. None to omit.
        retries: Number of retries on failure (default 2).
        **kwargs: Passed through to requests.get (e.g. headers, params).

    Returns:
        Response object on success (status is not checked; call resp.raise_for_status()
        if needed). None on repeated failure after retries.
    """
    headers = dict(kwargs.pop("headers", {}))
    if user_agent:
        headers.setdefault("User-Agent", user_agent)

    last_error: BaseException | None = None
    for attempt in range(retries + 1):
        try:
            resp = requests.get(
                url,
                timeout=timeout,
                headers=headers or None,
                **kwargs,
            )
            return resp
        except (requests.RequestException, OSError) as e:
            last_error = e
            if attempt < retries:
                time.sleep(RETRY_BACKOFF * (attempt + 1))
            continue

    # Exhausted retries: return None so callers can skip or log (or re-raise last_error if preferred).
    return None

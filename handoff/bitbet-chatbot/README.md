# BitBet AI Assistant — Integration Package

Plain-PHP / vanilla-JS port of the chatbot already running on INSPIN and
Sportshandicapper. No framework dependency — drop these two files into
your stack and wire them together.

## Files

- `chat.php` — backend endpoint. Receives `{ message, history }` as JSON,
  calls Anthropic's Claude API, returns `{ reply }` as JSON.
- `chat-widget.html` — the chat bubble + panel UI (Tailwind classes) and
  the vanilla JS that drives it (open/close, send message, restore
  session, etc.). Paste this block before `</body>` on every page.

## Setup steps

1. Upload `chat.php` to your server (anywhere reachable over HTTPS, e.g.
   `/chat.php`).
2. Get an Anthropic API key at https://console.anthropic.com — **use a
   new key for BitBet, not INSPIN's**, so usage/billing is tracked
   separately per site.
3. Set that key as the `BITBET_ANTHROPIC_API_KEY` environment variable on
   the server, or paste it directly into `chat.php` (`$apiKey = '...'`)
   if env vars aren't convenient for this stack.
4. Edit the `$systemPrompt` block in `chat.php` — fill in BitBet's actual
   packages, features, and join/login flow (currently has `TODO` markers).
5. Paste `chat-widget.html`'s contents before `</body>` in your shared
   layout/footer.
6. In that file, update `CHAT_ENDPOINT` to wherever `chat.php` ended up
   (e.g. `https://bitbet.cr/chat.php`), and swap `/images/chat-bot.png`
   for BitBet's own bot avatar image.
7. Load on a page and test — click the bubble, send a message, confirm a
   reply comes back.

## Note on "Chat with an Agent"

This package is only the **AI chatbot**. The separate "Chat with an
Agent" live-chat widget (per the VRB brief) is being provided by Andy,
not part of this handoff.

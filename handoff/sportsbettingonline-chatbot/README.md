# SportsBettingOnline Assistant — Integration Package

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
2. Set the Anthropic API key as the `SBO_ANTHROPIC_API_KEY` environment
   variable on the server, or paste it directly into `chat.php`
   (`$apiKey = '...'`) if env vars aren't convenient for this stack.
3. Edit the `$systemPrompt` block in `chat.php` — fill in
   SportsBettingOnline's actual packages, features, and join/login flow
   (currently has `TODO` markers).
4. Paste `chat-widget.html`'s contents before `</body>` in your shared
   layout/footer.
5. In that file, update `CHAT_ENDPOINT` to wherever `chat.php` ended up
   (e.g. `https://sportsbettingonline.bg/chat.php`), and swap
   `/images/chat-bot.png` for SportsBettingOnline's own bot avatar image.
6. Load on a page and test — click the bubble, send a message, confirm a
   reply comes back.

## About the API key

Jay's INSPIN production Anthropic key is not being shared directly —
see the separate note on this. A dedicated key for this site will be
provided once set up.

## Note on "Chat with an Agent"

This package is only the **AI chatbot**. The separate "Chat with an
Agent" live-chat widget (per the VRB brief) is being provided by Andy,
not part of this handoff.

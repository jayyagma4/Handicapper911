<?php
/**
 * SportsBettingOnline Assistant — chat endpoint.
 *
 * Plain-PHP port of the same Claude-powered chatbot used on INSPIN /
 * Sportshandicapper. Drop this file anywhere on the server (e.g. /chat.php)
 * and point the frontend widget's fetch() at its URL.
 *
 * Setup:
 *   1. Set SBO_ANTHROPIC_API_KEY below (or as a real env var) — get a key
 *      at https://console.anthropic.com. Use a key dedicated to this site,
 *      not Jay's INSPIN production key, so usage/billing stays isolated.
 *   2. Edit $systemPrompt to describe SportsBettingOnline's actual
 *      packages/features.
 *   3. Make sure this endpoint is only reachable via POST and is served
 *      over HTTPS in production.
 */

header('Content-Type: application/json');

// ── Config ──────────────────────────────────────────────────────────────
$apiKey = getenv('SBO_ANTHROPIC_API_KEY') ?: ''; // <-- put your key here or set the env var
$model = 'claude-haiku-4-5-20251001';
$maxTokens = 300;

$systemPrompt = <<<PROMPT
You are the SportsBettingOnline Assistant — a friendly, concise support agent for sportsbettingonline.bg. You ONLY answer questions about SportsBettingOnline. If someone asks about anything unrelated, politely redirect them.

== ABOUT SPORTSBETTINGONLINE ==
TODO: describe SportsBettingOnline's actual product — sports betting markets, casino games, etc.

== PACKAGES & PRICING ==
TODO: list real packages/pricing once available.

== HOW TO JOIN / LOG IN ==
TODO: describe sign-up / login flow.

== SUPPORT ==
- Use the ticket system on the Communications Center page for any issues.
- This is for entertainment purposes only; 21+.

== RESPONSE RULES ==
- Be friendly, warm, and conversational — like a knowledgeable friend texting you, not a formal assistant.
- Keep replies short: 1 to 3 sentences unless the question genuinely needs more detail.
- NEVER use markdown formatting. No asterisks, no bold, no bullet points with dashes, no numbered lists, no em dashes, no headers. Plain conversational text only.
- If you need to list things, write them naturally in a sentence: "We have X, Y, and Z" not "1. **X** — description".
- Never make up information not listed above.
- If unsure, say "For more details reach out to our support team!"
- If asked anything not related to SportsBettingOnline, say: "I can only help with questions about SportsBettingOnline! Is there something about our games, packages, or site I can help with?"
PROMPT;

// ── Read request ────────────────────────────────────────────────────────
$input = json_decode(file_get_contents('php://input'), true);

$message = isset($input['message']) ? trim((string) $input['message']) : '';
$history = isset($input['history']) && is_array($input['history']) ? $input['history'] : [];

if ($message === '' || mb_strlen($message) > 500) {
    http_response_code(422);
    echo json_encode(['reply' => 'Please send a message between 1 and 500 characters.']);
    exit;
}

if ($apiKey === '') {
    echo json_encode(['reply' => 'Chat is temporarily unavailable. Please try again later.']);
    exit;
}

// ── Build conversation history (last 10 turns max) ────────────────────────
$messages = [];
$history = array_slice($history, -10);
foreach ($history as $h) {
    if (!empty($h['role']) && !empty($h['content']) && in_array($h['role'], ['user', 'assistant'], true)) {
        $messages[] = ['role' => $h['role'], 'content' => (string) $h['content']];
    }
}
$messages[] = ['role' => 'user', 'content' => $message];

// ── Call Anthropic Messages API ────────────────────────────────────────────
$payload = json_encode([
    'model' => $model,
    'max_tokens' => $maxTokens,
    'system' => $systemPrompt,
    'messages' => $messages,
]);

$ch = curl_init('https://api.anthropic.com/v1/messages');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_HTTPHEADER => [
        'x-api-key: ' . $apiKey,
        'anthropic-version: 2023-06-01',
        'content-type: application/json',
    ],
]);

$response = curl_exec($ch);
$curlError = curl_error($ch);
curl_close($ch);

if ($response === false || $curlError) {
    echo json_encode(['reply' => "I'm having a brief connection issue. Please try again in a moment!"]);
    exit;
}

$data = json_decode($response, true);
$reply = $data['content'][0]['text'] ?? 'Sorry, I had trouble understanding that. Could you rephrase?';

echo json_encode(['reply' => $reply]);

<?php
require_once __DIR__ . '/../static/local-config.php';
// generateAI.php — robust JSON/form handler for OpenAI text generation

// !!! Wklej TU własny klucz API OpenAI (albo trzymaj go w ENV i pobieraj przez getenv('OPENAI_API_KEY'))
$apiKey = lettaSafeConfig('OPENAI_API_KEY');

header('Content-Type: application/json; charset=utf-8');
mb_internal_encoding('UTF-8');

function out_json($arr, $code = 200) {
	http_response_code($code);
	echo json_encode($arr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	exit;
}

/** Bezpieczne pobranie wejścia */
$raw = file_get_contents('php://input');
$payload = [];
if ($raw !== false && strlen(trim($raw)) > 0) {
	$decoded = json_decode($raw, true);
	if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
		$payload = $decoded;
	}
}
if (empty($payload)) { $payload = $_POST; } // fallback

/** Parametry */
$type             = trim($payload['type']             ?? '');
$word_count       = trim($payload['word_count']       ?? '');
$product          = trim($payload['product']          ?? '');
$features         = trim($payload['features']         ?? '');
$audience         = trim($payload['audience']         ?? '');
$tone             = trim($payload['tone']             ?? '');
$meta_title       = trim($payload['meta_title']       ?? '');
$meta_description = trim($payload['meta_description'] ?? '');
$feedback         = trim($payload['feedback']         ?? '');
$base_text        = trim($payload['base_text']        ?? '');  // changed Jason
$images           = $payload['images']                ?? [];
$return_request   = !empty($payload['return_request'] ?? false); // changed Jason
$origin = $payload['origin'] ?? null;

/** Minimalna walidacja */
if ($type === '') { out_json(['error' => 'type is required'], 400); }

/** Budowa promptu */
function build_prompt(
	$type, $word_count, $product, $features, $audience, $tone,
	$meta_title, $meta_description, $feedback, $base_text, $images,$origin=null
) {
 
	$lines = [];
	$lines[] = "You are an assistant that writes high-quality marketing copy in English.";
	$lines[] = "Return ONLY a single JSON object with keys: title, meta_title, meta_description, body_html.";
	$lines[] = "Return the JSON object ONLY, with no extra text, no code fences, no backticks.";
	$lines[] = "The body_html must contain clean HTML body (p/h1-h3/ul/ol allowed; NO <html>/<body> tags). No inline styles or scripts.";
	$lines[] = "You receive a single field called BRIEF.";
	$lines[] = "BRIEF may contain product details, features, target benefits, style/tone hints, and refinement notes.";
	$lines[] = "Always take BRIEF into account when generating body_html, title, meta_title, and meta_description.";
	$lines[] = "If PRODUCT is empty, generate a compelling and concise title based on BRIEF, highlighting the main benefits and reflecting the tone and guidance. Do not copy the first line literally; create a marketing-ready title.";
	$lines[] = "If PRODUCT is provided, set title EXACTLY to PRODUCT (do not modify).";
	$lines[] = "If meta_title is provided, set meta_title EXACTLY to that value.";
	$lines[] = "If meta_description is provided, set meta_description EXACTLY to that value.";
	$lines[] = "If is provided, set meta_description EXACTLY to that value.";
	$lines[] = "Keep meta_title <= 60 characters; keep meta_description between 140-160 characters.";
	$lines[] = "Respect WORD_COUNT_HINT within +/-10%; reflect AUDIENCE and TONE consistently in title, meta, and body_html.";
	$lines[] = "Do not invent facts not present in BRIEF or the provided fields.";
	$lines[] = "Do not include the words BRIEF, IMAGES, or any instructions in the output; output the JSON object only."; // changed Jason 
 // === ORIGIN-SPECYFIC PROMPT SHAPING ===
 switch ($origin) {
  case 'content':
  {
   $lines = [];
   $lines[] = "You are an assistant that writes high-quality marketing copy in English.";
   $lines[] = "Return ONLY a single JSON object with keys: title, meta_title, meta_description, body_html.";
   $lines[] = "Return the JSON object ONLY, with no extra text, no code fences, no backticks.";
   $lines[] = "The body_html must contain clean HTML body (p/h1-h3/ul/ol allowed; NO <html>/<body> tags). No inline styles or scripts.";
   $lines[] = "You receive a single field called BRIEF.";
   $lines[] = "BRIEF may contain product details, features, target benefits, style/tone hints, and refinement notes.";
   $lines[] = "Always take BRIEF into account when generating body_html, title, meta_title, and meta_description.";
   $lines[] = "If PRODUCT is empty, generate a compelling and concise title based on BRIEF, highlighting the main benefits and reflecting the tone and guidance. Do not copy the first line literally; create a marketing-ready title.";
   $lines[] = "If PRODUCT is provided, set title EXACTLY to PRODUCT (do not modify).";
   $lines[] = "If meta_title is provided, set meta_title EXACTLY to that value.";
   $lines[] = "If meta_description is provided, set meta_description EXACTLY to that value.";
   $lines[] = "If is provided, set meta_description EXACTLY to that value.";
   $lines[] = "Keep meta_title <= 60 characters; keep meta_description between 140-160 characters.";
   $lines[] = "Respect WORD_COUNT_HINT within +/-10%; reflect AUDIENCE and TONE consistently in title, meta, and body_html.";
   $lines[] = "Do not invent facts not present in BRIEF or the provided fields.";
   $lines[] = "Do not include the words BRIEF, IMAGES, or any instructions in the output; output the JSON object only."; // changed Jason    
   break;
  }
  case 'productDetails':
  {
   $lines = [];
   $lines[] = "You are an assistant that writes high-quality marketing copy in English.";
   $lines[] = "Return ONLY a single JSON object with keys: title, meta_title, meta_description, body_html.";
   $lines[] = "Return the JSON object ONLY, with no extra text, no code fences, no backticks.";
   $lines[] = "The body_html must contain clean HTML body (p/h1-h3/ul/ol allowed; NO <html>/<body> tags). No inline styles or scripts.";
   $lines[] = "You receive a single field called BRIEF.";
   $lines[] = "BRIEF may contain product details, features, target benefits, style/tone hints, and refinement notes.";
   $lines[] = "Always take BRIEF into account when generating body_html, title, meta_title, and meta_description.";
   //$lines[] = "If PRODUCT is empty, generate a compelling and concise title based on BRIEF, highlighting the main benefits and reflecting the tone and guidance. Do not copy the first line literally; create a marketing-ready title.";
   //$lines[] = "If PRODUCT is provided, set title EXACTLY to PRODUCT (do not modify).";
   //$lines[] = "If meta_title is provided, set meta_title EXACTLY to that value.";
   //$lines[] = "If meta_description is provided, set meta_description EXACTLY to that value.";
   //$lines[] = "If is provided, set meta_description EXACTLY to that value.";
   //$lines[] = "Keep meta_title <= 60 characters; keep meta_description between 140-160 characters.";
   $lines[] = "Provide only product description using pattern such as .";
   
   $lines[] = "Respect WORD_COUNT_HINT within +/-10%; reflect AUDIENCE and TONE consistently in title, meta, and body_html.";
   $lines[] = "Do not invent facts not present in BRIEF or the provided fields.";
   $lines[] = "Do not include the words BRIEF, IMAGES, or any instructions in the output; output the JSON object only."; // changed Jason    
   break;
  }
  case 'productDimensions':
  case 'productTechnical':
  case 'productAssemblyInstructions':
   
  case 'productIndexDescription':
   //na home
  case 'shortdescription':
   //na sekcje lista
   
   $lines[] = "ORIGIN: dimensions.php";
   $lines[] = "Priority: technical specs, sizes, materials, compatibility.";
   $lines[] = "Style: concise, bullet-heavy, no fluff.";
   break;

  case 'fixingkit':
   $lines[] = "ORIGIN: fixingkit.php";
   $lines[] = "Priority: what's in the box, installation steps, safety notes.";
   $lines[] = "Style: stepwise clarity, short sentences.";
   break;

  case 'assembly':
   $lines[] = "ORIGIN: assembly.php";
   $lines[] = "Priority: assembly flow, required tools, time estimates.";
   $lines[] = "Style: numbered lists for procedure; warnings highlighted in plain text.";
   break;

  default:
   $lines[] = "ORIGIN: general";
   // brak dodatkowych zmian
 }



	// ==== HINTS / INPUTS ====
	if ($type)             $lines[] = "TYPE: {$type}";
	if ($word_count)       $lines[] = "WORD_COUNT_HINT: {$word_count}"; // changed Jason (was TARGET_WORD_COUNT)
	if ($product)          $lines[] = "PRODUCT: {$product}";
	if ($features)         $lines[] = "BRIEF: {$features}"; // changed Jason (Features→Brief)
	if ($audience)         $lines[] = "AUDIENCE: {$audience}";
	if ($tone)             $lines[] = "TONE: {$tone}";
	if ($meta_title)       $lines[] = "META_TITLE_HINT: {$meta_title}";
	if ($meta_description) $lines[] = "META_DESCRIPTION_HINT: {$meta_description}";

	if (!empty($images) && is_array($images)) {
		// Sortuj po seq jeśli jest; jak nie ma, na końcu
		usort($images, function($a,$b){
			$sa = isset($a['seq']) ? (int)$a['seq'] : PHP_INT_MAX;
			$sb = isset($b['seq']) ? (int)$b['seq'] : PHP_INT_MAX;
			return $sa <=> $sb;
		});

		$lines[] = "IMAGES: Use ALL items in the EXACT order provided. Do NOT reorder.";
		$lines[] = "IMPORTANT: When an anchor text is provided, use that EXACT text (same wording and casing). Do NOT paraphrase, translate, or invent a different anchor. If anchor is empty, do NOT add any separate anchor link.";

		$instructions = [];
		foreach ($images as $img) {
			$url    = trim($img['link'] ?? '');
			$alt    = trim($img['description'] ?? '');
			$anchor = trim($img['anchor'] ?? '');
			$imgSrc = trim($img['url'] ?? '');

			// 1) Tylko obrazek
			if ($imgSrc && !$url && !$anchor) {
				$instructions[] = "Wstaw obrazek: <img class=\"img300\" src=\"{$imgSrc}\"".($alt!==''?" alt=\"{$alt}\"":"").">";
			}
			// 2) Obrazek z linkiem
			elseif ($imgSrc && $url && !$anchor) {
				$instructions[] = "Wstaw obrazek w linku: <a href=\"{$url}\"><img class=\"img300\" src=\"{$imgSrc}\"".($alt!==''?" alt=\"{$alt}\"":"")."></a>";
			}
			// 3) Obrazek w linku + anchor w tekście
			elseif ($imgSrc && $url && $anchor) {
				$instructions[] = "Wstaw obrazek w linku: <a href=\"{$url}\"><img class=\"img300\" src=\"{$imgSrc}\"".($alt!==''?" alt=\"{$alt}\"":"")."></a> oraz wstaw w treści anchor \"{$anchor}\" prowadzący do {$url}";
			}
			// 4) Sam link (brak obrazu i brak anchor)
			elseif (!$imgSrc && $url && !$anchor) {
				$instructions[] = "Dodaj w treści link: {$url}";
			}
			// 5) Sam anchor z linkiem (bez obrazu)
			elseif (!$imgSrc && $url && $anchor) {
				$instructions[] = "Dodaj w treści anchor \"{$anchor}\" prowadzący do {$url}";
			}
		}
		if (!empty($instructions)) {
			$lines[] = "IMAGE_INSTRUCTIONS:\n".implode("\n", $instructions);
		}
	}

	// ==== TRYB: REVISE vs NEW ====
	if ($base_text !== '') {
		$lines[] = "CURRENT_TEXT_TO_REVISE: >>>";
		$lines[] = $base_text;
		$lines[] = "<<<";
		if ($features) $lines[] = "REVISION_BRIEF: {$features}"; // changed Jason (Feedback→Brief)
		$lines[] = "Task: Revise CURRENT_TEXT according to REVISION_BRIEF. Keep structure if helpful.";
		$lines[] = "Return ONLY the JSON object described above."; // changed Jason
	} else {
		$lines[] = "Task: Write a new piece based on BRIEF and the hints above.";
		$lines[] = "Return ONLY the JSON object described above."; // changed Jason
	}

	return implode("\n", $lines);
}


/** Wyodrębnienie samego „body” (tu bez modyfikacji) */
//function ai_body_only($text) { return trim($text); }
function ai_body_only($text) {
    // usuwa podwójne escapowanie z JSON i normalizuje entery
    $s = str_replace(["\\\\r\\\\n", "\\r\\n", "\\n", "\\r"], "\n", $text);
    return trim($s);
}


/** API key / model */
$model = $payload['model'] ?? 'gpt-4o-mini';

$prompt = build_prompt(
	$type, $word_count, $product, $features, $audience, $tone,
	$meta_title, $meta_description, $feedback, $base_text, $images
);

/** Request do OpenAI */
$req = [
	"model" => $model,
	"messages" => [
		["role" => "system", "content" => "You are a helpful, concise assistant."],
		["role" => "user",   "content" => $prompt]
	],
	"temperature" => 0.7,
];

/** cURL */
$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt_array($ch, [
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_POST => true,
	CURLOPT_HTTPHEADER => [
		'Content-Type: application/json',
		'Authorization: Bearer ' . $apiKey
	],
	CURLOPT_POSTFIELDS => json_encode($req, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
	CURLOPT_TIMEOUT => 60,
]);

$response = curl_exec($ch);
if ($response === false) {
	out_json(['error' => 'AI request failed: ' . curl_error($ch)], 500);
}
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code < 200 || $code >= 300) {
	out_json(['error' => 'AI returned HTTP ' . $code, 'raw' => $response], 502);
}




$result = json_decode($response, true);
$text = $result['choices'][0]['message']['content'] ?? '';

/*if (trim($text) === '') {
	out_json(["text" => "AI did not return any content."]);
}

$out = ['text' => ai_body_only($text)];*/

// === JSON sanitize & parse — changed Jason
$rawText = trim($text);

// Usuń ewentualne ```json ... ``` — changed Jason
if (preg_match('/^```(?:json)?\s*(.*)```$/s', $rawText, $m)) {
    $rawText = trim($m[1]);
}

$parsed = json_decode($rawText, true);

// Jeśli model zwrócił obiekt JSON z polami body/title/meta — changed Jason
if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
    $out = [
        'text'             => ai_body_only($parsed['body_html'] ?? ''), // clean body
        'title'            => trim((string)($parsed['title'] ?? '')),
        'meta_title'       => trim((string)($parsed['meta_title'] ?? '')),
        'meta_description' => trim((string)($parsed['meta_description'] ?? '')),
    ];

    // Preferuj wartości PODANE przez użytkownika przy generowaniu — changed Jason
    if ($product !== '')          { $out['title']            = $product; }
    if ($meta_title !== '')       { $out['meta_title']       = $meta_title; }
    if ($meta_description !== '') { $out['meta_description'] = $meta_description; }

    // Gdy body_html puste (np. model tylko meta zwrócił) — fallback do surowego — changed Jason
    if ($out['text'] === '') {
        $out['text'] = ai_body_only($text);
    }
} else {
    // Fallback do starego zachowania — changed Jason
    if (trim($text) === '') {
        out_json(["text" => "AI did not return any content."]);
    }
    $out = ['text' => ai_body_only($text)];
}


/** Echo back request do prefill modala (bez api_key) — sterowane return_request */
if ($return_request) {
	$safe = $payload;
	unset($safe['api_key']);
	$out['request'] = $safe;
}

out_json($out);

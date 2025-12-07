<?php

namespace App\Services;

use GuzzleHttp\Client;

class GeminiService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
        $this->client = new Client();
    }

    public function ask($question)
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$this->apiKey}";

        $prompt = $this->buildPrompt($question);

        $response = $this->client->post($url, [
            'json' => [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 1000,
                ]
            ]
        ]);

        $result = json_decode($response->getBody(), true);
        return $result['candidates'][0]['content']['parts'][0]['text'] ?? '';
    }

    private function buildPrompt($question)
    {
        return "
You are an expert Laravel + MySQL analyst for a POS system (UltimatePOS / Grow CRM style).

Database tables:
- transactions (type: 'sell', 'purchase', 'expense'; final_total, transaction_date, status='final')
- transaction_sell_lines (quantity, unit_price_inc_tax, transaction_id, product_id)
- products (name, category_id)
- categories (name)
- business_locations (name)

Always filter by business_id = " . auth()->user()->business_id . "

User asked: \"$question\"

Return ONLY a JSON with these keys:
{
  \"title\": \"Short report title\",
  \"summary\": \"One sentence summary\",
  \"total\": number or null,
  \"chart_type\": \"pie\" or \"bar\" or \"line\" or null,
  \"chart_labels\": [\"Jan\", \"Feb\", ...] or category names,
  \"chart_data\": [1000, 2500, ...],
  \"table\": [[\"Product\", \"Sales\"], [\"Rice\", 5000], ...] or null
}

If you don't understand → return { \"error\": \"Sorry, I couldn't understand your question.\" }

Answer now in JSON only:
";
    }
}
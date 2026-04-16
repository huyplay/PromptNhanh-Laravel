<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use Illuminate\Http\Response;

class OgImageController extends Controller
{
    public function combo(string $slug): Response
    {
        $combo = Combo::with('category')
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        $title = $this->escape($combo->title);
        $category = $this->escape($combo->category->name);
        $difficulty = strtoupper($this->escape((string) $combo->difficulty));

        $svg = <<<SVG
<svg width="1200" height="630" viewBox="0 0 1200 630" fill="none" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1200" y2="630" gradientUnits="userSpaceOnUse">
      <stop stop-color="#0F172A"/>
      <stop offset="1" stop-color="#0A0A0F"/>
    </linearGradient>
    <linearGradient id="accent" x1="80" y1="80" x2="1120" y2="550" gradientUnits="userSpaceOnUse">
      <stop stop-color="#22D3EE"/>
      <stop offset="1" stop-color="#3B82F6"/>
    </linearGradient>
  </defs>
  <rect width="1200" height="630" fill="url(#bg)"/>
  <circle cx="1080" cy="140" r="220" fill="#06B6D4" fill-opacity="0.15"/>
  <circle cx="120" cy="560" r="160" fill="#3B82F6" fill-opacity="0.14"/>
  <rect x="70" y="70" width="1060" height="490" rx="28" fill="#0F172A" stroke="url(#accent)" stroke-opacity="0.6"/>

  <text x="120" y="170" fill="#22D3EE" font-size="30" font-family="Arial, sans-serif" font-weight="700">PROMPTNHANH COMBO</text>
  <text x="120" y="235" fill="#F8FAFC" font-size="54" font-family="Arial, sans-serif" font-weight="700">{$title}</text>
  <text x="120" y="315" fill="#CBD5E1" font-size="30" font-family="Arial, sans-serif">Category: {$category}</text>
  <text x="120" y="365" fill="#CBD5E1" font-size="30" font-family="Arial, sans-serif">Difficulty: {$difficulty}</text>

  <text x="120" y="520" fill="#94A3B8" font-size="26" font-family="Arial, sans-serif">promptnhanh.com</text>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}

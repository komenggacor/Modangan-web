<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KarcisController extends Controller
{
    public function edit()
    {
        return view('admin.karcis');
    }

    private function normalizeYoutubeEmbedUrl(string $input): string
    {
        $input = trim($input);
        if ($input === '') {
            return $input;
        }

        $url = parse_url($input);
        if (!is_array($url) || empty($url['host'])) {
            return $input;
        }

        $host = strtolower($url['host']);
        $path = $url['path'] ?? '';

        // Already an embed URL.
        if (str_contains($host, 'youtube.com') && str_starts_with($path, '/embed/')) {
            // Prefer storing base embed URL without query params.
            $videoId = trim(substr($path, strlen('/embed/')), '/');
            return $videoId !== '' ? "https://www.youtube.com/embed/{$videoId}" : $input;
        }

        // https://youtu.be/<id>
        if ($host === 'youtu.be') {
            $videoId = trim($path, '/');
            return $videoId !== '' ? "https://www.youtube.com/embed/{$videoId}" : $input;
        }

        // https://www.youtube.com/watch?v=<id>
        if (str_contains($host, 'youtube.com') && $path === '/watch') {
            $query = [];
            if (!empty($url['query'])) {
                parse_str($url['query'], $query);
            }
            $videoId = isset($query['v']) ? trim((string) $query['v']) : '';
            return $videoId !== '' ? "https://www.youtube.com/embed/{$videoId}" : $input;
        }

        return $input;
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ticket_entry_price' => ['required', 'integer', 'min:0'],
            'ticket_parking_motor_price' => ['required', 'integer', 'min:0'],
            'ticket_parking_car_price' => ['required', 'integer', 'min:0'],
            'promo_youtube_embed_url' => ['required', 'string', 'max:500'],
        ]);

        $normalizedYoutube = $this->normalizeYoutubeEmbedUrl((string) $validated['promo_youtube_embed_url']);

        SiteSetting::setMany([
            'ticket.entry_price' => (string) $validated['ticket_entry_price'],
            'ticket.parking_motor_price' => (string) $validated['ticket_parking_motor_price'],
            'ticket.parking_car_price' => (string) $validated['ticket_parking_car_price'],
            'promo.youtube_embed_url' => $normalizedYoutube,
        ]);

        return back();
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MapsFooterController extends Controller
{
    private function normalizeMapsEmbedSrc(?string $input): ?string
    {
        $input = $input === null ? null : trim($input);

        if ($input === null || $input === '') {
            return null;
        }

        // Allow either a raw iframe HTML snippet or a direct src URL.
        if (str_contains($input, '<iframe') || str_contains($input, 'src=')) {
            if (preg_match('/src\s*=\s*"([^"]+)"/i', $input, $matches) === 1) {
                return trim($matches[1]);
            }
            if (preg_match("/src\s*=\s*'([^']+)'/i", $input, $matches) === 1) {
                return trim($matches[1]);
            }
        }

        return $input;
    }

    private function isValidGoogleMapsEmbedSrc(?string $src): bool
    {
        $src = $src === null ? null : trim($src);
        if ($src === null || $src === '') {
            return true;
        }

        $url = parse_url($src);
        if (!is_array($url) || empty($url['host'])) {
            return false;
        }

        $host = strtolower((string) $url['host']);
        $path = (string) ($url['path'] ?? '');

        // Short/share links cannot be embedded in an iframe (will redirect and be blocked).
        if ($host === 'maps.app.goo.gl' || $host === 'goo.gl' || str_ends_with($host, '.goo.gl')) {
            return false;
        }

        // Only allow official Google Maps embed URLs.
        // Example: https://www.google.com/maps/embed?pb=...
        // Example: https://www.google.com/maps/d/embed?mid=...
        if (!str_contains($host, 'google.')) {
            return false;
        }

        return str_starts_with($path, '/maps/embed') || str_starts_with($path, '/maps/d/embed');
    }

    public function edit()
    {
        return view('admin.maps-footer');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_address' => ['nullable', 'string', 'max:2000'],
            'contact_phone' => ['nullable', 'string', 'max:100'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'social_instagram_url' => ['nullable', 'string', 'max:255'],
            'social_facebook_url' => ['nullable', 'string', 'max:255'],
            'social_youtube_url' => ['nullable', 'string', 'max:255'],
            'maps_embed_src' => ['nullable', 'string', 'max:2000'],
        ]);

        $normalizedMaps = $this->normalizeMapsEmbedSrc($validated['maps_embed_src'] ?? null);
        if (!$this->isValidGoogleMapsEmbedSrc($normalizedMaps)) {
            return back()
                ->withErrors([
                    'maps_embed_src' => 'Link yang Anda masukkan tidak bisa di-embed. Gunakan "Embed a map" dari Google Maps dan paste URL yang diawali https://www.google.com/maps/embed ... (bukan link share seperti maps.app.goo.gl).',
                ])
                ->withInput();
        }

        SiteSetting::setMany([
            'contact.address' => $validated['contact_address'] ?? null,
            'contact.phone' => $validated['contact_phone'] ?? null,
            'contact.email' => $validated['contact_email'] ?? null,
            'social.instagram_url' => $validated['social_instagram_url'] ?? null,
            'social.facebook_url' => $validated['social_facebook_url'] ?? null,
            'social.youtube_url' => $validated['social_youtube_url'] ?? null,
            'maps.embed_src' => $normalizedMaps,
        ]);

        return back();
    }
}

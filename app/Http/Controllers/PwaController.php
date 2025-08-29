<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class PwaController extends Controller
{
    public function manifest()
    {
        $s = Setting::firstOrFail();
        $icons = [];
        if ($s->icon_192) {
            $icons[] = [
                'src' => asset('storage/icons/' . $s->icon_192),
                'sizes' => '192x192',
                'type' => 'image/png'
            ];
        }
        if ($s->icon_512) {
            $icons[] = [
                'src' => asset('storage/icons/' . $s->icon_512),
                'sizes' => '512x512',
                'type' => 'image/png'
            ];
        }


        $payload = [
            'app_name' => $s->app_name,
            'short_name' => $s->short_name,
            'start_url' => $s->start_url,
            'display' => $s->display,
            'background_color' => $s->background_color,
            'theme_color' => $s->theme_color,
            'orientation' => $s->orientation,
            'icons' => $icons,
        ];


        return response()->json($payload);
    }
    public function serviceWorker()
    {
        $s = Setting::firstOrFail();
        $cacheName = 'app-cache-v' . ($s->pwa_version ?? '1');


        $script = <<<JS
            const CACHE_NAME = '$cacheName';
            const OFFLINE_URLS = [
                '/',
            ];


        self.addEventListener('install', (event) => {
            event.waitUntil(
                caches.open(CACHE_NAME).then((cache) => cache.addAll(OFFLINE_URLS))
                );
            self.skipWaiting();
        });


        self.addEventListener('activate', (event) => {
            event.waitUntil(
                caches.keys().then((keys) => Promise.all(
                    keys.map((k) => k !== CACHE_NAME ? caches.delete(k) : null)
                ))
            );
            self.clients.claim();
        });


        self.addEventListener('fetch', (event) => {
            const req = event.request;
            // Network-first for HTML, cache-first for others
            if (req.headers.get('accept')?.includes('text/html')) {
                event.respondWith(
                    fetch(req).then((res) => {
                        const copy = res.clone();
                        caches.open(CACHE_NAME).then((c) => c.put(req, copy));
                        return res;
                    }).catch(() => caches.match(req))
                );
            }else{
                    event.respondWith(
                        caches.match(req).then((cached) => cached || fetch(req).then((res) => {
                            const copy = res.clone();
                            caches.open(CACHE_NAME).then((c) => c.put(req, copy));
                            return res;
                        }))
                    );
                }
        });
        JS;
        return response($script, 200)->header('Content-Type', 'application/javascript');
    }
}

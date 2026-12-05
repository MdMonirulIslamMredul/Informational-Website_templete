<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /**
     * Generate dynamic XML sitemap with 24-hour caching.
     */
    public function index(): Response
    {
        $xml = Cache::remember('sitemap_xml', now()->addDay(), function () {
            $urls = [];

            // Static high-priority pages
            $staticPages = [
                ['route' => 'home', 'priority' => '1.0', 'changefreq' => 'daily'],
                ['route' => 'about', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['route' => 'services.index', 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['route' => 'products.index', 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['route' => 'team.index', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['route' => 'partners.index', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['route' => 'blogs.index', 'priority' => '0.9', 'changefreq' => 'daily'],
                ['route' => 'gallery.photos', 'priority' => '0.6', 'changefreq' => 'weekly'],
                ['route' => 'gallery.videos', 'priority' => '0.6', 'changefreq' => 'weekly'],
                ['route' => 'contact.index', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ];

            foreach ($staticPages as $page) {
                if (\Illuminate\Support\Facades\Route::has($page['route'])) {
                    $urls[] = [
                        'loc' => route($page['route']),
                        'lastmod' => now()->tz('UTC')->toAtomString(),
                        'changefreq' => $page['changefreq'],
                        'priority' => $page['priority'],
                    ];
                }
            }

            // Dynamic Active Products
            $products = Product::where('status', true)
                ->select('slug', 'updated_at')
                ->latest('updated_at')
                ->get();

            foreach ($products as $product) {
                $urls[] = [
                    'loc' => route('products.show', $product->slug),
                    'lastmod' => ($product->updated_at ?? now())->tz('UTC')->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            // Dynamic Active Services
            $services = Service::where('status', true)
                ->select('slug', 'updated_at')
                ->latest('updated_at')
                ->get();

            foreach ($services as $service) {
                $urls[] = [
                    'loc' => route('services.show', $service->slug),
                    'lastmod' => ($service->updated_at ?? now())->tz('UTC')->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            // Dynamic Published Blogs
            $blogs = Blog::where('is_published', true)
                ->where('published_at', '<=', now())
                ->select('slug', 'updated_at', 'published_at')
                ->latest('published_at')
                ->get();

            foreach ($blogs as $blog) {
                $urls[] = [
                    'loc' => route('blogs.show', $blog->slug),
                    'lastmod' => ($blog->updated_at ?? $blog->published_at ?? now())->tz('UTC')->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            return view('frontend.sitemap', compact('urls'))->render();
        });

        return response($xml, 200, [
            'Content-Type' => 'text/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex, follow', // Do not index the sitemap itself as a webpage, but follow its URLs
        ]);
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Attendance;
use App\Models\Mentor;
use App\Models\Product;
use App\Models\School;
use App\Models\Student;
use App\Models\Testimonial;
use App\Support\SecurityHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class LandingController extends Controller
{
    private const APK_REPO = 'fanajalh/absensimobile';

    private function getApkData(): array
    {
        $apkUrl = 'https://github.com/'.self::APK_REPO.'/releases/latest/download/griyasoft-pkl.apk';
        $apkMeta = Cache::remember('griyasoft_apk_meta', now()->addMinutes(10), function () {
            try {
                $res = Http::timeout(2)
                    ->acceptJson()
                    ->get('https://github.com/'.self::APK_REPO.'/releases/latest/download/version.json');

                if ($res->successful() && is_array($res->json())) {
                    return $res->json();
                }
            } catch (\Throwable) {
                // Fallback gracefully when GitHub is unreachable
            }

            return null;
        });

        return [$apkUrl, $apkMeta];
    }

    public function index(): View
    {
        $cached = Cache::remember(SecurityHelper::LANDING_HOME_CACHE, now()->addMinutes(2), function () {
            $studentCounts = Student::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            return [
                'stats' => [
                    'students' => (int) $studentCounts->sum(),
                    'alumni' => (int) ($studentCounts['COMPLETED'] ?? 0),
                    'mentors' => Mentor::query()->where('is_active', true)->count(),
                    'schools' => School::query()->count(),
                    'present_today' => Attendance::query()
                        ->whereDate('date', today())
                        ->whereIn('status', ['HADIR', 'TERLAMBAT'])
                        ->count(),
                    'projects' => 12,
                ],
                'dbProducts' => Product::query()->where('is_active', true)->latest()->take(4)->get(),
                'dbArticles' => Article::query()->where('is_published', true)->latest('published_at')->latest()->take(3)->get(),
                'dbTestimonials' => Testimonial::query()->where('is_featured', true)->latest()->take(6)->get(),
            ];
        });

        [$apkUrl, $apkMeta] = $this->getApkData();

        return view('landing.index', [
            'stats' => $cached['stats'],
            'apkUrl' => $apkUrl,
            'apkMeta' => $apkMeta,
            'dbProducts' => $cached['dbProducts'],
            'dbArticles' => $cached['dbArticles'],
            'dbTestimonials' => $cached['dbTestimonials'],
        ]);
    }

    public function products(Request $request): View
    {
        $category = $request->string('category')->trim()->toString();
        $search = $request->string('search')->trim()->toString();
        [$apkUrl, $apkMeta] = $this->getApkData();

        $categories = Product::query()
            ->where('is_active', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        $products = Product::query()
            ->where('is_active', true)
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('landing.products.index', compact('products', 'categories', 'category', 'search', 'apkUrl', 'apkMeta'));
    }

    public function showProduct(Product $product): View
    {
        abort_unless($product->is_active, 404);
        [$apkUrl, $apkMeta] = $this->getApkData();

        $related = Product::query()
            ->where('is_active', true)
            ->whereKeyNot($product->id)
            ->latest()
            ->take(3)
            ->get();

        return view('landing.products.show', compact('product', 'related', 'apkUrl', 'apkMeta'));
    }

    public function articles(Request $request): View
    {
        $category = $request->string('category')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        $categories = Article::query()
            ->where('is_published', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        $articles = Article::query()
            ->where('is_published', true)
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('title', 'like', "%{$search}%")->orWhere('excerpt', 'like', "%{$search}%")))
            ->latest('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('landing.articles.index', compact('articles', 'categories', 'category', 'search'));
    }

    public function showArticle(string $slug): View
    {
        $article = Article::query()
            ->where('is_published', true)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('id', (int) $slug);
                }
            })
            ->firstOrFail();

        $related = Article::query()
            ->where('is_published', true)
            ->whereKeyNot($article->id)
            ->latest('published_at')
            ->latest()
            ->take(3)
            ->get();

        return view('landing.articles.show', compact('article', 'related'));
    }
}

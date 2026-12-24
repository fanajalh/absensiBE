<?php

namespace App\Http\Controllers;

use App\Models\ApkRelease;
use App\Models\Article;
use App\Models\Attendance;
use App\Models\Mentor;
use App\Models\Product;
use App\Models\School;
use App\Models\Student;
use App\Models\Testimonial;
use App\Support\SecurityHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LandingController extends Controller
{
    private function getApkData(): array
    {
        $release = ApkRelease::query()->orderByDesc('build_number')->orderByDesc('id')->first();
        if (! $release) {
            return [null, null];
        }

        $apkUrl = route('apk.download');
        $apkMeta = [
            'version' => $release->version,
            'build_number' => $release->build_number,
            'apk_size_bytes' => $release->file_size,
            'apk_size_mb' => number_format($release->file_size / 1048576, 1, '.', ''),
            'sha256' => $release->sha256,
            'release_notes' => $release->release_notes,
            'updated_at' => $release->released_at?->toIso8601String(),
        ];

        return [$apkUrl, $apkMeta];
    }

    public function downloadApk(): StreamedResponse
    {
        $release = ApkRelease::query()->orderByDesc('build_number')->orderByDesc('id')->firstOrFail();
        abort_unless(Storage::disk('local')->exists($release->file_path), 404);

        return Storage::disk('local')->download($release->file_path, 'griyasoft-pkl.apk', [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function apkVersion(): JsonResponse
    {
        $release = ApkRelease::query()->orderByDesc('build_number')->orderByDesc('id')->first();
        if (! $release) {
            return response()->json([
                'message' => 'Belum ada rilis APK yang ditemukan di server.',
            ], 404)->header('Cache-Control', 'no-store');
        }

        return response()->json([
            'app_name' => 'Griyasoft PKL',
            'application_id' => 'id.griyasoft.griyasoft_absensi',
            'version' => $release->version,
            'build_number' => $release->build_number,
            'download_url' => route('apk.download'),
            'apk_filename' => 'griyasoft-pkl.apk',
            'apk_size_bytes' => $release->file_size,
            'apk_size_mb' => number_format($release->file_size / 1048576, 1, '.', ''),
            'sha256' => $release->sha256,
            'release_notes' => $release->release_notes,
            'updated_at' => $release->released_at?->toIso8601String(),
        ])->header('Cache-Control', 'no-store');
    }

    public function index(): View
    {
        // Cache plain scalar stats only so Laravel 13 serializable_classes=false never corrupts Eloquent models.
        $stats = Cache::remember(SecurityHelper::LANDING_HOME_CACHE, now()->addMinutes(2), function (): array {
            $studentCounts = Student::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            return [
                'students' => (int) $studentCounts->sum(),
                'alumni' => (int) ($studentCounts['COMPLETED'] ?? 0),
                'mentors' => Mentor::query()->where('is_active', true)->count(),
                'schools' => School::query()->count(),
                'present_today' => Attendance::query()
                    ->whereDate('date', today())
                    ->whereIn('status', ['HADIR', 'TERLAMBAT'])
                    ->count(),
                'projects' => 12,
            ];
        });

        $dbProducts = Product::query()->where('is_active', true)->latest()->take(4)->get();
        $dbArticles = Article::query()->where('is_published', true)->latest('published_at')->latest()->take(3)->get();
        $dbTestimonials = Testimonial::query()->where('is_featured', true)->latest()->take(6)->get();

        [$apkUrl, $apkMeta] = $this->getApkData();

        return view('landing.index', [
            'stats' => $stats,
            'apkUrl' => $apkUrl,
            'apkMeta' => $apkMeta,
            'dbProducts' => $dbProducts,
            'dbArticles' => $dbArticles,
            'dbTestimonials' => $dbTestimonials,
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
        [$apkUrl] = $this->getApkData();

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

        return view('landing.articles.index', compact('articles', 'categories', 'category', 'search', 'apkUrl'));
    }

    public function showArticle(string $slug): View
    {
        [$apkUrl] = $this->getApkData();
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

        return view('landing.articles.show', compact('article', 'related', 'apkUrl'));
    }

    public function storeContact(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        \App\Models\ContactMessage::query()->create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'subject' => trim((string) ($validated['subject'] ?? '')) ?: 'Pertanyaan Program PKL',
            'message' => trim($validated['message']),
            'is_read' => false,
        ]);

        return redirect()->to(route('landing').'#kontak')->with('contact_success', 'Pesan Anda berhasil dikirim! Tim Griyasoft akan segera menghubungi Anda.');
    }
}

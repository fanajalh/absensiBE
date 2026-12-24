<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApkRelease;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Testimonial;
use App\Support\SecurityHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CmsController extends Controller
{
    public function apk(): View
    {
        $apkReleases = ApkRelease::query()
            ->orderByDesc('build_number')
            ->orderByDesc('id')
            ->get();
        $apkRelease = $apkReleases->first();

        return view('admin.cms.apk', compact('apkRelease', 'apkReleases'));
    }

    public function updateApk(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'version' => ['required', 'string', 'max:32', 'regex:/^\d+\.\d+\.\d+(?:[-+][0-9A-Za-z.-]+)?$/'],
            'build_number' => ['required', 'integer', 'min:1', 'max:4294967295', Rule::unique('apk_releases', 'build_number')],
            'release_notes' => ['nullable', 'string', 'max:5000'],
            'apk' => ['required', 'file', 'extensions:apk', 'max:512000'],
        ], [
            'build_number.unique' => 'Nomor build ini sudah dipakai oleh rilis lain. Gunakan nomor build yang berbeda.',
        ]);

        $file = $request->file('apk');
        $filePath = $file->storeAs('apk/releases', Str::uuid().'.apk', 'local');

        if (! $filePath) {
            throw new \RuntimeException('File APK gagal disimpan.');
        }

        $sha256 = hash_file('sha256', $file->getPathname());
        if ($sha256 === false) {
            Storage::disk('local')->delete($filePath);
            throw new \RuntimeException('Checksum APK gagal dihitung.');
        }

        try {
            ApkRelease::query()->create([
                'version' => trim($validated['version']),
                'build_number' => (int) $validated['build_number'],
                'release_notes' => $validated['release_notes'] ?? null,
                'file_path' => $filePath,
                'file_size' => (int) $file->getSize(),
                'sha256' => $sha256,
                'released_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($filePath);
            throw $exception;
        }

        $message = 'Rilis APK baru berhasil diterbitkan.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);

            return response()->json([
                'message' => $message,
                'redirect' => route('admin.apk.index'),
            ]);
        }

        return redirect()->route('admin.apk.index')->with('success', $message);
    }

    public function updateApkMeta(Request $request, ApkRelease $apkRelease): RedirectResponse
    {
        $validated = $request->validate([
            'version' => ['required', 'string', 'max:32', 'regex:/^\d+\.\d+\.\d+(?:[-+][0-9A-Za-z.-]+)?$/'],
            'build_number' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
                Rule::unique('apk_releases', 'build_number')->ignore($apkRelease->id),
            ],
            'release_notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'build_number.unique' => 'Nomor build ini sudah dipakai oleh rilis lain.',
        ]);

        $apkRelease->update([
            'version' => trim($validated['version']),
            'build_number' => (int) $validated['build_number'],
            'release_notes' => $validated['release_notes'] ?? null,
        ]);

        return redirect()->route('admin.apk.index')->with('success', 'Info rilis APK v'.$apkRelease->version.' ('.$apkRelease->build_number.') berhasil diperbarui.');
    }

    public function destroyApk(ApkRelease $apkRelease): RedirectResponse
    {
        $label = 'v'.$apkRelease->version.' ('.$apkRelease->build_number.')';
        $filePath = $apkRelease->file_path;
        $apkRelease->delete();

        if ($filePath && Storage::disk('local')->exists($filePath)) {
            Storage::disk('local')->delete($filePath);
        }

        return redirect()->route('admin.apk.index')->with('success', 'Rilis APK '.$label.' berhasil dihapus.');
    }

    public function downloadApkRelease(ApkRelease $apkRelease): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($apkRelease->file_path), 404);
        $filename = 'griyasoft-pkl-v'.$apkRelease->version.'-b'.$apkRelease->build_number.'.apk';

        return Storage::disk('local')->download($apkRelease->file_path, $filename, [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'private, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function isValidUploadId(string $uploadId): bool
    {
        return (bool) preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uploadId);
    }

    private function chunkDir(string $uploadId): string
    {
        return 'apk/chunks/'.strtolower($uploadId);
    }

    public function uploadApkChunk(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'string'],
            'chunk_index' => ['required', 'integer', 'min:0', 'max:600'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:600'],
            'chunk' => ['required', 'file', 'max:3072'],
        ]);

        if (! $this->isValidUploadId($validated['upload_id'])) {
            return response()->json(['message' => 'ID unggahan tidak valid.'], 422);
        }

        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        if ($chunkIndex >= $totalChunks) {
            return response()->json(['message' => 'Indeks chunk di luar batas.'], 422);
        }

        $dir = $this->chunkDir($validated['upload_id']);
        $request->file('chunk')->storeAs($dir, $chunkIndex.'.part', 'local');

        return response()->json([
            'ok' => true,
            'chunk_index' => $chunkIndex,
        ]);
    }

    public function apkUploadStatus(string $uploadId): \Illuminate\Http\JsonResponse
    {
        if (! $this->isValidUploadId($uploadId)) {
            return response()->json(['message' => 'ID unggahan tidak valid.'], 422);
        }

        $dir = $this->chunkDir($uploadId);
        $files = Storage::disk('local')->exists($dir)
            ? Storage::disk('local')->files($dir)
            : [];

        $uploadedIndices = [];
        $uploadedBytes = 0;
        foreach ($files as $path) {
            $base = basename($path);
            if (preg_match('/^(\d+)\.part$/', $base, $m)) {
                $uploadedIndices[] = (int) $m[1];
                $uploadedBytes += (int) Storage::disk('local')->size($path);
            }
        }
        sort($uploadedIndices);

        return response()->json([
            'upload_id' => strtolower($uploadId),
            'uploaded_indices' => $uploadedIndices,
            'uploaded_bytes' => $uploadedBytes,
        ]);
    }

    public function completeApkUpload(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'string'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:600'],
            'file_name' => ['required', 'string', 'max:255'],
            'file_size' => ['required', 'integer', 'min:1', 'max:524288000'],
            'version' => ['required', 'string', 'max:32', 'regex:/^\d+\.\d+\.\d+(?:[-+][0-9A-Za-z.-]+)?$/'],
            'build_number' => ['required', 'integer', 'min:1', 'max:4294967295', Rule::unique('apk_releases', 'build_number')],
            'release_notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'build_number.unique' => 'Nomor build ini sudah dipakai oleh rilis lain. Gunakan nomor build yang berbeda.',
        ]);

        if (! $this->isValidUploadId($validated['upload_id'])) {
            return response()->json(['message' => 'ID unggahan tidak valid.'], 422);
        }

        if (! str_ends_with(strtolower($validated['file_name']), '.apk')) {
            return response()->json(['message' => 'File harus berekstensi .apk.'], 422);
        }

        $disk = Storage::disk('local');
        $dir = $this->chunkDir($validated['upload_id']);
        $totalChunks = (int) $validated['total_chunks'];

        for ($i = 0; $i < $totalChunks; $i++) {
            if (! $disk->exists($dir.'/'.$i.'.part')) {
                return response()->json([
                    'message' => 'Bagian file ke-'.($i + 1).' belum lengkap. Silakan lanjutkan unggahan.',
                ], 422);
            }
        }

        $targetRelPath = 'apk/releases/'.Str::uuid().'.apk';
        $targetAbsPath = $disk->path($targetRelPath);
        $targetDir = dirname($targetAbsPath);
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $out = fopen($targetAbsPath, 'wb');
        if ($out === false) {
            return response()->json(['message' => 'Gagal menyiapkan file APK di server.'], 500);
        }

        try {
            for ($i = 0; $i < $totalChunks; $i++) {
                $partPath = $disk->path($dir.'/'.$i.'.part');
                $in = fopen($partPath, 'rb');
                if ($in === false) {
                    throw new \RuntimeException('Gagal membaca potongan file APK ke-'.($i + 1));
                }
                stream_copy_to_stream($in, $out);
                fclose($in);
            }
        } catch (\Throwable $e) {
            fclose($out);
            $disk->delete($targetRelPath);
            throw $e;
        }
        fclose($out);

        $actualSize = (int) filesize($targetAbsPath);
        if ($actualSize !== (int) $validated['file_size']) {
            $disk->delete($targetRelPath);

            return response()->json([
                'message' => 'Ukuran file gabungan tidak sesuai. Silakan ulangi unggahan.',
            ], 422);
        }

        $sha256 = hash_file('sha256', $targetAbsPath);
        if ($sha256 === false) {
            $disk->delete($targetRelPath);

            return response()->json(['message' => 'Checksum APK gagal dihitung.'], 500);
        }

        try {
            ApkRelease::query()->create([
                'version' => trim($validated['version']),
                'build_number' => (int) $validated['build_number'],
                'release_notes' => $validated['release_notes'] ?? null,
                'file_path' => $targetRelPath,
                'file_size' => $actualSize,
                'sha256' => $sha256,
                'released_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            $disk->delete($targetRelPath);
            throw $exception;
        }

        $disk->deleteDirectory($dir);

        $message = 'Rilis APK baru berhasil diterbitkan di website.';
        $request->session()->flash('success', $message);

        return response()->json([
            'message' => $message,
            'redirect' => route('admin.apk.index'),
        ]);
    }

    public function cancelApkUpload(string $uploadId): \Illuminate\Http\JsonResponse
    {
        if (! $this->isValidUploadId($uploadId)) {
            return response()->json(['message' => 'ID unggahan tidak valid.'], 422);
        }

        Storage::disk('local')->deleteDirectory($this->chunkDir($uploadId));

        return response()->json(['ok' => true]);
    }

    public function articles(): View
    {
        $articles = Article::query()->latest()->paginate(15);

        return view('admin.cms.articles', compact('articles'));
    }

    public function createArticle(): View
    {
        return view('admin.cms.articles-create');
    }

    public function storeArticle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('articles', 'public')
            : null;

        Article::query()->create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(4)),
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'] ?? null,
            'image' => $imagePath,
            'is_published' => true,
            'published_at' => now(),
        ]);

        SecurityHelper::forgetLandingHome();

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil dipublikasikan.');
    }

    public function editArticle(Article $article): View
    {
        return view('admin.cms.articles-edit', compact('article'));
    }

    public function updateArticle(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $article->image;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        $article->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'] ?? null,
            'image' => $imagePath,
        ]);

        SecurityHelper::forgetLandingHome();

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroyArticle(Article $article): RedirectResponse
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $article->delete();

        SecurityHelper::forgetLandingHome();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    public function products(): View
    {
        $products = Product::query()->latest()->paginate(15);

        return view('admin.cms.products', compact('products'));
    }

    public function createProduct(): View
    {
        return view('admin.cms.products-create');
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('products', 'public')
            : null;

        Product::query()->create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? 0,
            'image' => $imagePath,
            'is_active' => true,
        ]);

        SecurityHelper::forgetLandingHome();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProduct(Product $product): View
    {
        return view('admin.cms.products-edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? 0,
            'image' => $imagePath,
        ]);

        SecurityHelper::forgetLandingHome();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        SecurityHelper::forgetLandingHome();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function messages(): View
    {
        $messages = ContactMessage::query()->latest()->paginate(20);

        return view('admin.cms.messages', compact('messages'));
    }

    public function markMessageRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('success', 'Pesan berhasil dihapus.');
    }

    public function galleries(): View
    {
        $galleries = Gallery::query()->latest()->paginate(16);

        return view('admin.cms.galleries', compact('galleries'));
    }

    public function createGallery(): View
    {
        return view('admin.cms.galleries-create');
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('galleries', 'public')
            : null;

        Gallery::query()->create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function editGallery(Gallery $gallery): View
    {
        return view('admin.cms.galleries-edit', compact('gallery'));
    }

    public function updateGallery(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $gallery->image;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroyGallery(Gallery $gallery): RedirectResponse
    {
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }
        $gallery->delete();

        return back()->with('success', 'Item galeri berhasil dihapus.');
    }

    public function testimonials(): View
    {
        $testimonials = Testimonial::query()->latest()->paginate(15);

        return view('admin.cms.testimonials', compact('testimonials'));
    }

    public function createTestimonial(): View
    {
        return view('admin.cms.testimonials-create');
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'school' => ['nullable', 'string', 'max:120'],
            'major' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:800'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('testimonials/'.now()->format('Y-m'), 'public')
            : null;

        Testimonial::query()->create([
            'name' => $validated['name'],
            'school' => $validated['school'] ?? null,
            'major' => $validated['major'] ?? null,
            'quote' => $validated['quote'],
            'rating' => $validated['rating'],
            'photo' => $photoPath,
            'is_featured' => true,
        ]);

        SecurityHelper::forgetLandingHome();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function editTestimonial(Testimonial $testimonial): View
    {
        return view('admin.cms.testimonials-edit', compact('testimonial'));
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'school' => ['nullable', 'string', 'max:120'],
            'major' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:800'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photoPath = $testimonial->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('testimonials/'.now()->format('Y-m'), 'public');
        }

        $testimonial->update([
            'name' => $validated['name'],
            'school' => $validated['school'] ?? null,
            'major' => $validated['major'] ?? null,
            'quote' => $validated['quote'],
            'rating' => $validated['rating'],
            'photo' => $photoPath,
        ]);

        SecurityHelper::forgetLandingHome();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        if ($testimonial->photo) {
            Storage::disk('public')->delete($testimonial->photo);
        }
        $testimonial->delete();

        SecurityHelper::forgetLandingHome();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}

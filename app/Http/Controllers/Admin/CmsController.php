<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
use Illuminate\View\View;

class CmsController extends Controller
{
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

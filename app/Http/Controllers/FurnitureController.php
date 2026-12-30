<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Furniture;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class FurnitureController extends Controller
{
    private function isAdmin(): bool
    {
        $user = Auth::user();
        return $user && ((int) $user->id === 1 || !empty($user->is_admin));
    }

    private function isSuperAdmin(): bool
    {
        return (int) Auth::id() === 1;
    }

    private function ensureAdmin(): void
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized admin access.');
        }
    }

    private function ensureSuperAdmin(): void
    {
        if (!$this->isSuperAdmin()) {
            abort(403, 'Unauthorized Super Admin access.');
        }
    }

    private function deleteUploadSafely(string $directory, ?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $safeName = basename($filename);
        $basePath = realpath(public_path($directory));
        $fullPath = realpath(public_path($directory . '/' . $safeName));

        if ($basePath && $fullPath && str_starts_with($fullPath, $basePath . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * 1. PUBLIC GALLERY - The Website Homepage
     */
    public function publicGallery(Request $request)
    {
        $query = Furniture::with('comments')->where('stock', '>', 0);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . trim($request->search) . '%');
        }

        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->get();

        $suggestions = Furniture::where('stock', '>', 0)
            ->inRandomOrder()
            ->take(4)
            ->get();

        $posts = Post::latest()->take(3)->get();
        $testimonials = Testimonial::where('is_approved', true)->latest()->get();

        return view('welcome', compact('products', 'suggestions', 'posts', 'testimonials'));
    }

    /**
     * 2. ADMIN DASHBOARD - The restricted admin area
     */
    public function index()
    {
        $this->ensureAdmin();

        $items = Furniture::with('comments')->latest()->get();
        $posts = Post::latest()->get();
        $testimonials = Testimonial::orderBy('is_approved', 'asc')->latest()->get();

        $totalItems = Furniture::count();
        $totalComments = Comment::count();
        $pendingTestimonials = Testimonial::where('is_approved', false)->count();

        return view('dashboard', compact(
            'items',
            'posts',
            'testimonials',
            'totalItems',
            'totalComments',
            'pendingTestimonials'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | USER PERMISSIONS
    |--------------------------------------------------------------------------
    */

    public function manageUsers()
    {
        $this->ensureSuperAdmin();

        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function toggleAdmin($id)
    {
        $this->ensureSuperAdmin();

        $user = User::findOrFail($id);
        if ((int) $user->id === 1) {
            return redirect()->back()->with('error', 'The Super Admin cannot be demoted.');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        return redirect()->back()->with('success', 'User role updated for ' . $user->name);
    }

    /*
    |--------------------------------------------------------------------------
    | TESTIMONIAL MANAGEMENT
    |--------------------------------------------------------------------------
    */

    public function storeTestimonial(Request $request)
    {
        $request->merge([
            'customer_name' => $request->input('customer_name', $request->input('name')),
            'content' => $request->input('content', $request->input('message')),
        ]);

        $request->validate([
            'customer_name' => Auth::check() ? 'nullable|string|max:100' : 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:1500',
        ]);

        Testimonial::create([
            'name' => Auth::check() ? Auth::user()->name : trim($request->customer_name),
            'rating' => (int) $request->rating,
            'message' => trim($request->content),
            'is_approved' => false,
        ]);

        return redirect()->back()->with('success', 'Thank you! Your review is pending approval.');
    }

    public function approveTestimonial($id)
    {
        $this->ensureAdmin();

        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update(['is_approved' => true]);

        return redirect()->back()->with('success', 'Review is now live!');
    }

    public function destroyTestimonial($id)
    {
        $this->ensureAdmin();

        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();

        return redirect()->back()->with('success', 'Testimonial removed.');
    }

    /*
    |--------------------------------------------------------------------------
    | FURNITURE CRUD
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data = $request->only(['name', 'category', 'price', 'stock']);
        $data['name'] = trim($data['name']);

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/images');
            File::ensureDirectoryExists($dir);

            $ext = strtolower($request->image->getClientOriginalExtension() ?: 'jpg');
            $imageName = time() . '_' . uniqid() . '_img.' . $ext;
            $request->image->move($dir, $imageName);
            $data['image'] = $imageName;
        }

        Furniture::create($data);
        return redirect()->route('dashboard')->with('success', 'Item added to inventory!');
    }

    public function edit($id)
    {
        $this->ensureAdmin();

        $item = Furniture::findOrFail($id);
        return view('furniture.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdmin();

        $item = Furniture::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data = $request->only(['name', 'category', 'price', 'stock']);
        $data['name'] = trim($data['name']);

        if ($request->hasFile('image')) {
            $this->deleteUploadSafely('uploads/images', $item->image);

            $dir = public_path('uploads/images');
            File::ensureDirectoryExists($dir);

            $ext = strtolower($request->image->getClientOriginalExtension() ?: 'jpg');
            $imageName = time() . '_' . uniqid() . '_upd.' . $ext;
            $request->image->move($dir, $imageName);
            $data['image'] = $imageName;
        }

        $item->update($data);
        return redirect()->route('dashboard')->with('success', 'Inventory updated!');
    }

    public function updateStock(Request $request, $id)
    {
        $this->ensureAdmin();

        $item = Furniture::findOrFail($id);

        $request->validate([
            'delta' => 'nullable|integer|min:-100|max:100',
            'stock' => 'nullable|integer|min:0',
        ]);

        if ($request->filled('delta')) {
            $item->stock = max(0, (int) $item->stock + (int) $request->delta);
        } elseif ($request->filled('stock')) {
            $item->stock = max(0, (int) $request->stock);
        }

        $item->save();

        return redirect()->back()->with('success', "Stock updated for {$item->name} ({$item->stock} in stock).");
    }

    public function destroy($id)
    {
        $this->ensureAdmin();

        $item = Furniture::findOrFail($id);
        $this->deleteUploadSafely('uploads/images', $item->image);
        $item->delete();

        return redirect()->back()->with('success', 'Item removed permanently.');
    }

    /*
    |--------------------------------------------------------------------------
    | BLOG / POST METHODS
    |--------------------------------------------------------------------------
    */

    public function storePost(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $data = [
            'title' => trim($request->title),
            'content' => trim($request->content),
        ];

        if ($request->hasFile('image')) {
            $dir = public_path('uploads/posts');
            File::ensureDirectoryExists($dir);

            $ext = strtolower($request->image->getClientOriginalExtension() ?: 'jpg');
            $imageName = time() . '_' . uniqid() . '_post.' . $ext;
            $request->image->move($dir, $imageName);
            $data['image'] = $imageName;
        }

        Post::create($data);
        return redirect()->back()->with('success', 'Update posted to homepage!');
    }

    public function updatePost(Request $request, $id)
    {
        $this->ensureAdmin();

        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $data = [
            'title' => trim($request->title),
            'content' => trim($request->content),
        ];

        if ($request->hasFile('image')) {
            $this->deleteUploadSafely('uploads/posts', $post->image);

            $dir = public_path('uploads/posts');
            File::ensureDirectoryExists($dir);

            $ext = strtolower($request->image->getClientOriginalExtension() ?: 'jpg');
            $imageName = time() . '_' . uniqid() . '_post_upd.' . $ext;
            $request->image->move($dir, $imageName);
            $data['image'] = $imageName;
        }

        $post->update($data);
        return redirect()->back()->with('success', 'Workshop update saved!');
    }

    public function destroyPost($id)
    {
        $this->ensureAdmin();

        $post = Post::findOrFail($id);
        $this->deleteUploadSafely('uploads/posts', $post->image);
        $post->delete();

        return redirect()->back()->with('success', 'Update removed.');
    }
}

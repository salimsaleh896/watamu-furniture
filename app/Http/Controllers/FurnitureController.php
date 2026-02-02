<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Furniture;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class FurnitureController extends Controller
{
    /**
     * 1. PUBLIC GALLERY - The Website Homepage
     */
    public function publicGallery(Request $request)
    {
        $query = Furniture::with('comments')->where('stock', '>', 0);

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != 'All') {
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
        // Loaded without .replies to match your database structure
        $items = Furniture::with('comments')->latest()->get();
        $posts = Post::latest()->get();
        $testimonials = Testimonial::latest()->get();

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

    /* |--------------------------------------------------------------------------
    | USER PERMISSIONS
    |-------------------------------------------------------------------------- */

    public function manageUsers()
    {
        if (Auth::id() !== 1) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function toggleAdmin($id)
    {
        if (Auth::id() !== 1) {
            return redirect()->back()->with('error', 'Only the Super Admin can change roles.');
        }

        $user = User::findOrFail($id);
        if ($user->id === 1) {
            return redirect()->back()->with('error', 'The Super Admin cannot be demoted.');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        return redirect()->back()->with('success', 'User role updated for ' . $user->name);
    }

    /* |--------------------------------------------------------------------------
    | TESTIMONIAL MANAGEMENT
    |-------------------------------------------------------------------------- */

    public function storeTestimonial(Request $request)
    {
        $request->validate([
            'customer_name' => Auth::check() ? 'nullable' : 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string',
        ]);

        Testimonial::create([
            'name' => Auth::check() ? Auth::user()->name : $request->customer_name,
            'rating' => $request->rating,
            'message' => $request->content,
            'is_approved' => false,
        ]);

        return redirect()->back()->with('success', 'Thank you! Your review is pending approval.');
    }

    public function approveTestimonial($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update(['is_approved' => true]);

        return redirect()->back()->with('success', 'Review is now live!');
    }

    public function destroyTestimonial($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();

        return redirect()->back()->with('success', 'Testimonial removed.');
    }

    /* |--------------------------------------------------------------------------
    | FURNITURE CRUD
    |-------------------------------------------------------------------------- */

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:5000',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time() . '_img.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('uploads/images'), $imageName);
            $data['image'] = $imageName;
        }

        Furniture::create($data);
        return redirect()->route('dashboard')->with('success', 'Item added to inventory!');
    }

    public function update(Request $request, $id)
    {
        $item = Furniture::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $data = $request->only(['name', 'category', 'price', 'stock']);

        if ($request->hasFile('image')) {
            if ($item->image && file_exists(public_path('uploads/images/' . $item->image))) {
                @unlink(public_path('uploads/images/' . $item->image));
            }
            $imageName = time() . '_upd.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('uploads/images'), $imageName);
            $data['image'] = $imageName;
        }

        $item->update($data);
        return redirect()->route('dashboard')->with('success', 'Inventory updated!');
    }

    public function destroy($id)
    {
        $item = Furniture::findOrFail($id);
        if ($item->image) @unlink(public_path('uploads/images/' . $item->image));
        $item->delete();
        return redirect()->back()->with('success', 'Item removed permanently.');
    }

    /* |--------------------------------------------------------------------------
    | BLOG / POST METHODS
    |-------------------------------------------------------------------------- */

    public function storePost(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|max:3000',
        ]);

        $data = $request->only(['title', 'content']);

        if ($request->hasFile('image')) {
            $imageName = time() . '_post.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('uploads/posts'), $imageName);
            $data['image'] = $imageName;
        }

        Post::create($data);
        return redirect()->back()->with('success', 'Update posted to homepage!');
    }

    public function destroyPost($id)
    {
        $post = Post::findOrFail($id);
        if ($post->image) @unlink(public_path('uploads/posts/' . $post->image));
        $post->delete();
        return redirect()->back()->with('success', 'Update removed.');
    }
}

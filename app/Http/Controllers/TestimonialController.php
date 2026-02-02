<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    /**
     * Show all testimonials in the Admin Dashboard
     */
    public function index()
    {
        // Get all testimonials, latest first, so you can manage them
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Store a new testimonial from the public website
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string',
        ]);

        Testimonial::create([
            'name'        => $request->customer_name,
            'rating'      => $request->rating,
            'message'     => $request->content,
            'is_approved' => false, // Default to 0 (pending)
        ]);

        return redirect()->back()->with('success', 'Thank you! Your review has been submitted for approval.');
    }

    /**
     * Approve a testimonial (Change is_approved from 0 to 1)
     */
    public function approve(Testimonial $testimonial)
    {
        $testimonial->update(['is_approved' => true]);

        return redirect()->back()->with('success', 'Review approved! It is now live on the homepage.');
    }

    /**
     * Delete a testimonial
     */
    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->back()->with('success', 'Review has been deleted.');
    }
}

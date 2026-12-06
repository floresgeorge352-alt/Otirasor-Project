<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function publicIndex(Request $request)
    {
        // Kunin lahat ng unique categories na may images
        $categories = Gallery::select('category')->whereNotNull('category')->distinct()->pluck('category');

        // Kapag walang napiling category sa URL, gagamitin ang unang category (e.g. Rooms)
        $selectedCategory = $request->query('category', $categories->first());

        $query = Gallery::latest();

        if ($selectedCategory) {
            $query->where('category', $selectedCategory);
        }

        $galleries = $query->get();

        return view('gallery', compact('galleries', 'categories', 'selectedCategory'));
    }
}
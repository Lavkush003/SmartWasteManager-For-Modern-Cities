<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WasteCategory;

/**
 * HomeController
 * 
 * Handles the public-facing landing page with waste management info.
 */
class HomeController extends Controller
{
    /** Display the landing page */
    public function index()
    {
        $categories = WasteCategory::where('is_active', true)->get();
        return view('home', compact('categories'));
    }
}

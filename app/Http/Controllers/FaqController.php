<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = \App\Models\Faq::where('is_published', true)
            ->with('category')
            ->orderBy('sort_order')
            ->get();

        return view('faq', compact('faqs'));
    }
}

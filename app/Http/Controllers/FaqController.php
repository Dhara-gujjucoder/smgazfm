<?php

namespace App\Http\Controllers;

use App\Models\Faq;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::where('status', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('auth.faqs', compact('faqs'));
    }
}

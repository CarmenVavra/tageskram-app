<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    public function imprint(): View
    {
        $legal = config('legal');

        return view('legal.impressum', compact('legal'));
    }

    public function privacy(): View
    {
        $legal = config('legal');

        return view('legal.datenschutz', compact('legal'));
    }
}

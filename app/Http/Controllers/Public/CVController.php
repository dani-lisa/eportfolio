<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CVItem;

class CVController extends Controller
{
    public function index()
    {
        $personalInfo = CVItem::where('section', 'personal')->first();
        $objective    = CVItem::where('section', 'objective')->get();
        $education    = CVItem::where('section', 'education')->get();
        $experience   = CVItem::where('section', 'experience')->get();
        $awards       = CVItem::where('section', 'awards')->get();
        $skills       = CVItem::where('section', 'skills')->get();
        $references   = CVItem::where('section', 'references')->get();

        return view('public.cv', compact(
            'personalInfo','objective','education','experience','awards','skills','references'
        ));
    }
}

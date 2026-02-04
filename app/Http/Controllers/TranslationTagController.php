<?php

namespace App\Http\Controllers;

use App\Enums\TranslationTag;
use Illuminate\Http\Request;

class TranslationTagController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return TranslationTag::list();
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\TranslationExportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function export(Request $request, TranslationExportService $translationExportService): JsonResponse
    {
        // We pass the locale string (e.g., 'en') directly to the service
        $locale = $request->string('locale', '');
        $tag = $request->string('tag', null);

        $data = $translationExportService->getExportForLocale($locale, $tag);

        return response()->json($data);
    }
}

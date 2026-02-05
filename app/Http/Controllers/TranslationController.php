<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTranslationRequest;
use Illuminate\Http\Request;
use App\Http\Resources\TranslationResource;
use App\Models\TranslationKey;
use App\Services\TranslationService;

class TranslationController extends Controller
{
    public function __construct(
        private TranslationService $translationService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'tag' => 'nullable|string|max:50',
            'key' => 'nullable|string|max:100',
            'content' => 'nullable|string|max:100',
        ]);

        $results = $this->translationService->search(
            $request->only(['tag', 'key', 'content'])
        );

        return TranslationResource::collection($results);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function save(StoreTranslationRequest $request)
    {
        $translationKey = $this->translationService->createOrUpdate(
            $request->validated()
        );

        return response()->json([
            'message' => 'Translation saved successfully.',
            'data' => $translationKey->load(['translations.locale', 'tags']),
        ], 201);
    }

    public function getByTranslationKey(TranslationKey $translationKey)
    {
        return $this->translationService->getByTranslationKey($translationKey->id);
    }
}

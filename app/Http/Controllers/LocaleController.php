<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocaleRequest;
use App\Http\Requests\UpdateLocaleRequest;
use App\Http\Resources\LocaleResource;
use App\Models\Locale;
use App\Services\LocaleService;
use Illuminate\Http\Response;

class LocaleController extends Controller
{
    private LocaleService $localeService;

    public function __construct(LocaleService $localeService)
    {
        $this->localeService = $localeService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return LocaleResource::collection($this->localeService->getAll());
    }

    // /**
    //  * Show the form for creating a new resource.
    //  */
    // public function create()
    // {

    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLocaleRequest $request)
    {
        $code = $request->string('code')->trim();
        $name = $request->string('name')->trim();
        return new LocaleResource($this->localeService->create($code, $name))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Locale $locale)
    {
        return new LocaleResource($this->localeService->show($locale->id));
    }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(Locale $locale)
    // {

    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLocaleRequest $request, Locale $locale)
    {
        $code = $request->string('code')->trim();
        $name = $request->string('name')->trim();

        $this->localeService->update($locale->id, $code, $name);
        return response(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Locale $locale)
    {
        $this->localeService->delete($locale->id);
        return response(null, Response::HTTP_NO_CONTENT);
    }
}

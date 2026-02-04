<?php

namespace App\Services;

use App\Models\Locale;

class LocaleService
{
    public function __construct()
    {

    }

    public function getAll()
    {
        return Locale::paginate();
    }

    public function show($id)
    {
        // dd(123213);
        return Locale::findOrFail($id);
    }

    public function create(string $code, string $name)
    {
        return Locale::create([
            'code' => $code,
            'name' => $name,
        ]);
    }


    public function update(int $id, string $code, string $name)
    {
        return Locale::where('id', $id)->update([
            'code' => $code,
            'name' => $name,
        ]);

    }

    public function delete($id): int
    {
        return Locale::destroy($id);
    }
}

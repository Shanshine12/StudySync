<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PreferenceController extends Controller
{
    /** Simpan bahasa dan/atau ukuran teks. Tamu disimpan di session, user login di database. */
    public function update(Request $request): RedirectResponse
    {
        $data = array_filter($request->validate([
            'locale' => ['nullable', Rule::in(['id', 'en'])],
        ]));

        foreach ($data as $key => $value) {
            $request->session()->put($key, $value);
        }

        if ($data && $request->user()) {
            $request->user()->forceFill($data)->save();
        }

        return back();
    }
}
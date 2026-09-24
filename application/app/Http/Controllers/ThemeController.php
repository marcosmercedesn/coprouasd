<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate(['theme' => ['required', 'in:light,dark,system']]);
        $request->user()->update($data);

        return response()->json(['saved' => true]);
    }
}

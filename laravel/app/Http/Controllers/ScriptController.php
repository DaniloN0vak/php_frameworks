<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Script;
use Illuminate\Http\Request;

class ScriptController extends Controller
{
    // 1. GET
    public function index()
    {
        return response()->json(Script::all(), 200);
    }

    // 2. POST
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'language' => 'required|string|max:50',
        ]);

        $script = Script::create($validated);

        return response()->json($script, 201);
    }

    // 3. GET
    public function show(Script $script)
    {
        return response()->json($script, 200);
    }

    // 4. PATCH/PUT
    public function update(Request $request, Script $script)
    {
        $script->update($request->all());

        return response()->json($script, 200);
    }

    // 5. DELETE
    public function destroy(Script $script)
    {
        $script->delete();

        return response()->json(null, 204);
    }
}

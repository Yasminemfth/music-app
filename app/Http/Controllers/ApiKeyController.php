<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        $apiKeys = $request->user()->apiKeys()->orderBy('created_at', 'DESC')->get();

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        //key en claire
         $plainKey = Str::random(64);

        // key stocke que son hash dans la base
        $request->user()->apiKeys()->create([
            'uuid' => 'key-' . Str::uuid(),
            'name' => $request->name,
            'key'  => hash('sha256', $plainKey),
        ]);

        // renvoie la clé en clair une fois puis hop disparait
        return redirect()->back()->with('plainKey', $plainKey);
    }

    public function edit(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    public function update(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->name = $request->name;
        $apiKey->save();

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->back();
    }
}
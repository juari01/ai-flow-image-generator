<?php

namespace App\Http\Controllers;

use App\Services\FlowImageGenerator;
use Illuminate\Http\Request;
use Illuminate\View\View;
class FlowController extends Controller
{
    public function index()
    {
        return view('flow.index');
    }

public function generate(Request $request, FlowImageGenerator $generatordkjfkdjsf): View
{
    $validated = $request->validate([
        'prompt' => ['required', 'string', 'max:2000'],
        'images' => ['nullable', 'array'],
        'images.*' => ['image', 'max:5120'],
    ]);

    $referenceImages = [];

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('reference-images', 'public');

            $referenceImages[] = asset('storage/' . $path);
        }
    }

    return view('flow.index', [
        'prompt' => $validated['prompt'],
        'referenceImages' => $referenceImages,
        'generatedImages' => $generatordkjfkdjsf->generate(
                $validated['prompt'],
                $referenceImages
            ),

        ]);
}

}

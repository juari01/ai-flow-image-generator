<?php

namespace App\Http\Controllers;

use App\Services\FlowImageGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;
class FlowController extends Controller
{
    public function index()
    {
        return view('flow.index');
    }

public function generate(Request $request, FlowImageGenerator $generator): View|RedirectResponse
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

    try {
    $generatedImages = $generator->generate(
                $validated['prompt'],
                $referenceImages
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'generation' => 'Image generation failed. Please check the Flow API configuration and try again.',
                ]);
        }

        return view('flow.index', [
            'prompt' => $validated['prompt'],
            'referenceImages' => $referenceImages,
            'generatedImages' => $generatedImages,
        ]);

    }

}

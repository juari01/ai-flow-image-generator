<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FlowController extends Controller
{
    public function index()
    {
        return view('flow.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
            'images.*' => ['nullable', 'image', 'max:5120'],
        ]);

        return view('flow.index', [
            'prompt' => $request->input('prompt'),
            'generatedImages' => [
                'https://picsum.photos/seed/flow-1/512/512',
                'https://picsum.photos/seed/flow-2/512/512',
            ],
        ]);
    }
}

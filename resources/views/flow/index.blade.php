<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Flow Image Generator</title>
</head>
<body>
    <main>
        <h1>AI Flow Image Generator</h1>

        <form action="{{ route('flow.generate') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label for="prompt">Prompt</label>
                <textarea
                    id="prompt"
                    name="prompt"
                    rows="6"
                    required
                    placeholder="Describe the image you want to generate..."
                >{{ old('prompt', $prompt ?? '') }}</textarea>

                @error('prompt')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="images">Reference Images</label>
                <input
                    id="images"
                    name="images[]"
                    type="file"
                    accept="image/*"
                    multiple
                >

                @error('images.*')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Generate Image</button>
        </form>

        @isset($generatedImages)
            <section>
                <h2>Generated Images</h2>

                @foreach ($generatedImages as $image)
                    <img src="{{ $image }}" alt="Generated image" width="300">
                @endforeach
            </section>
        @endisset
    </main>
</body>
</html>

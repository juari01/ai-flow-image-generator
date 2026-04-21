<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Flow Image Generator</title>

    <style>

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background: #f4efe7;
            color: #1f1a17;
        }

        main {
            max-width: 960px;
            margin: 0 auto;
            padding: 48px 20px;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            margin: 0 0 8px;
            font-size: 42px;
        }

        .page-header p {
            margin: 0;
            color: #6f6258;
            font-size: 18px;
        }

        .panel {
            background: #fffaf2;
            border: 1px solid #ddcdbb;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(70, 45, 20, 0.08);
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        textarea,
        input[type="file"] {
            width: 100%;
            box-sizing: border-box;
        }

        textarea {
            min-height: 160px;
            padding: 14px;
            border: 1px solid #c9b9a8;
            border-radius: 12px;
            font-size: 16px;
            resize: vertical;
            background: #fff;
        }

        input[type="file"] {
            padding: 12px;
            border: 1px dashed #bda58f;
            border-radius: 12px;
            background: #fff;
        }

        button {
            border: 0;
            border-radius: 999px;
            padding: 13px 22px;
            background: #1f1a17;
            color: #fffaf2;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #4b3326;
        }

        .error {
            margin: 8px 0 0;
            color: #b42318;
            font-size: 14px;
        }

        .results {
            margin-top: 32px;
        }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .image-grid img {
            width: 100%;
            border-radius: 16px;
            border: 1px solid #ddcdbb;
        }
        
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 14px;
        }

        .preview-grid img {
            width: 100%;
            max-width: 240px;
            max-height: 180px;
            object-fit: contain;
            border-radius: 12px;
            border: 1px solid #ddcdbb;
            background: #fff;
        }

        .form-actions {
            margin-top: 20px;
        }
        
    </style>
</head>
<body>
    <main>
        <header class="page-header">
            <h1>AI Flow Image Generator</h1>
            <p>Generate images from a prompt and optional reference images.</p>
        </header>

        <section class="panel">
            <form action="{{ route('flow.generate') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="field">
                    <label for="prompt">Prompt</label>
                    <textarea
                        id="prompt"
                        name="prompt"
                        required
                        placeholder="Describe the image you want to generate..."
                    >{{ old('prompt', $prompt ?? '') }}</textarea>

                    @error('prompt')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="images">Reference Images</label>
                    <input
                        id="images"
                        name="images[]"
                        type="file"
                        accept="image/*"
                        multiple
                    >

                    <div id="image-preview" class="preview-grid"></div>

                    @error('images.*')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                @error('generation')
                    <p class="error">{{ $message }}</p>
                @enderror
                
                <div class="form-actions">
                    <button type="submit">Generate Image</button>
                </div>

            </form>
        </section>

        @isset($referenceImages)
            @if (count($referenceImages) > 0)
                <section class="results">
                    <h2>Reference Images Used</h2>

                    <div class="image-grid">
                        @foreach ($referenceImages as $image)
                            <img src="{{ $image }}" alt="Uploaded reference image">
                        @endforeach
                    </div>
                </section>
            @endif
        @endisset

        @isset($generatedImages)
            <section class="results">
                <h2>Generated Images</h2>

                <div class="image-grid">
                    @foreach ($generatedImages as $image)
                        <img src="{{ $image }}" alt="Generated image">
                    @endforeach
                </div>
            </section>
        @endisset
    </main>

    <script>
        const imageInput = document.getElementById('images');
        const imagePreview = document.getElementById('image-preview');

        imageInput.addEventListener('change', () => {
            imagePreview.innerHTML = '';

            Array.from(imageInput.files).forEach((file) => {
                if (!file.type.startsWith('image/')) {
                    return;
                }

                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                image.alt = file.name;

                image.onload = () => {
                    URL.revokeObjectURL(image.src);
                };

                imagePreview.appendChild(image);
            });
        });
    </script>

</body>
</html>

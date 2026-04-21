# AI Flow Image Generator

A simple Laravel web app for generating images from a prompt and optional reference images.

The app currently supports:

- Prompt input
- Multiple reference image uploads
- Uploaded image preview
- Uploaded reference image display after submit
- Mock generated image results
- Configurable Google Flow backend request placeholders

## Requirements

- PHP 8.2+
- Composer
- Laravel

## Setup

Clone the repository:

```bash
git clone https://github.com/juari01/ai-flow-image-generator.git
cd ai-flow-image-generator
```

Install PHP dependencies:

```bash
composer install
```

Copy the environment file:

```bash
cp .env.example .env
```

Generate the app key:

```bash
php artisan key:generate
```

Create the public storage link:

```bash
php artisan storage:link
```

Start the local server:

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## Google Flow Configuration

Google Flow does not provide a normal public API for this use case, so the backend request must be captured from a logged-in browser session and configured locally.

The app reads these values from `.env`:

```env
GOOGLE_FLOW_ENDPOINT=
GOOGLE_FLOW_AUTHORIZATION=
GOOGLE_FLOW_COOKIE=
GOOGLE_FLOW_CLIENT_DATA=
GOOGLE_FLOW_RECAPTCHA_TOKEN=
GOOGLE_FLOW_PROJECT_ID=
GOOGLE_FLOW_TOOL=PINHOLE
GOOGLE_FLOW_IMAGE_MODEL=IMAGEN_3_5
GOOGLE_FLOW_ASPECT_RATIO=IMAGE_ASPECT_RATIO_LANDSCAPE
```

`GOOGLE_FLOW_ENDPOINT` should follow this pattern: `https://aisandbox-pa.googleapis.com/v1/projects/{projectId}/flowMedia:batchGenerateImages`.

These values should stay in your local `.env` file and must not be committed to GitHub.

If `GOOGLE_FLOW_ENDPOINT` is empty, the app returns mock generated images so the UI can still be tested.

## How The App Works

The Laravel route `/` displays the image generation form.

When the user submits the form, `/generate` validates the prompt and uploaded images. Uploaded reference images are stored in Laravel public storage.

The controller then calls `FlowImageGenerator`, which is responsible for image generation. If Google Flow configuration is missing, it returns mock image URLs. If configuration exists, it sends an HTTP request to the configured Google Flow backend endpoint.

## Reverse Engineering Notes

To connect the real Google Flow backend request, I would use browser DevTools:

1. Log in to Google Flow in Chrome.
2. Open DevTools and go to the Network tab.
3. Generate an image normally in Google Flow.
4. Filter requests by `fetch` or `xhr`.
5. Identify the request responsible for image generation.
6. Copy the request endpoint, method, headers, cookies, and payload.
7. Recreate that request in Laravel using `Http::withHeaders()->post()`.
8. Inspect the response and update `extractImageUrls()` to return the generated image URLs.

Tools used:

- Chrome DevTools Network tab
- Laravel HTTP client
- Laravel validation
- Laravel storage
- Git

## Architecture & Workflow Answers

Part 2 answers are available in [`docs/architecture-workflow-answers.md`](docs/architecture-workflow-answers.md).

## Limitations

The Google Flow request depends on an authenticated Google session. Cookies or authorization headers can expire and may need to be captured again.

The current implementation includes a mock fallback so the app can still be demonstrated without exposing private Google account credentials.

The final request payload and response parser may need adjustment after inspecting the current Google Flow network request.

During testing, the Laravel backend successfully reached the captured Google Flow endpoint, but Google returned `403 PERMISSION_DENIED` with `reCAPTCHA evaluation failed`.

This suggests the captured request cannot be reliably replayed from a server-side Laravel app using a copied reCAPTCHA token. The token appears to be short-lived and tied to the original browser session, page context, or client fingerprint.

A production-quality integration would need either an official API, a supported OAuth/API-token flow, or a browser automation/session approach that can generate fresh reCAPTCHA context at request time. For this trial implementation, the app keeps a mock fallback so the UI and request pipeline remain demonstrable without exposing private session credentials.

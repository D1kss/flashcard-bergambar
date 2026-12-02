<?php

namespace App\Http\Controllers;

use App\Models\Flashcard;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;

class QrController extends Controller
{
    public function show(Flashcard $flashcard)
    {
        $url = $flashcard->publicUrl();
        $host = parse_url($url, PHP_URL_HOST);

        return view('admin.qr', [
            'flashcard' => $flashcard,
            'url' => $url,
            'isLocal' => in_array($host, ['localhost', '127.0.0.1', '0.0.0.0'], true),
        ]);
    }

    // QR dibuat langsung dari URL, sehingga selalu sesuai pengaturan terbaru.
    public function image(Request $request, Flashcard $flashcard, string $format)
    {
        $qr = new QrCode(
            data: $flashcard->publicUrl(),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 800,
            margin: 40,
        );
        $writer = $format === 'svg' ? new SvgWriter : new PngWriter;
        $result = $writer->write($qr);

        $headers = ['Content-Type' => $result->getMimeType(), 'Cache-Control' => 'no-store'];

        if ($request->boolean('download')) {
            $headers['Content-Disposition'] = "attachment; filename=\"qr-{$flashcard->slug}.{$format}\"";
        }

        return response($result->getString(), 200, $headers);
    }
}

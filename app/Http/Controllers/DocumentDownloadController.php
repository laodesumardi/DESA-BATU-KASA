<?php

// app/Http/Controllers/DocumentDownloadController.php

namespace App\Http\Controllers;

use App\Models\Document;

class DocumentDownloadController extends Controller
{
    public function download($id)
    {
        $document = Document::findOrFail($id);

        $path = storage_path('app/public/' . $document->file_path);

        if (! file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // increment download
        $document->increment('download_count');

        return response()->download(
            $path,
            basename($path)
        );
    }
}

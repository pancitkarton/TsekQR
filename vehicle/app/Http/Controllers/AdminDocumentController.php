<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class AdminDocumentController extends Controller
{
    public function view(Document $document): Response
    {
        abort_unless(
            auth()->user()?->isAdmin() || auth()->user()?->isSecurityOfficer(),
            403
        );

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return response(Storage::disk('local')->get($document->file_path), 200, [
            'Content-Type' => $document->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.addslashes($document->file_name).'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}

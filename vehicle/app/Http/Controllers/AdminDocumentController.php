<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleRenewalApplication;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class AdminDocumentController extends Controller
{
    public function viewRenewal(Document $document): Response
    {
        $user = auth()->user();
        $renewal = $document->documentable_type === VehicleRenewalApplication::class
            ? VehicleRenewalApplication::find($document->documentable_id)
            : null;

        $isOwner = $renewal && (int) $renewal->user_id === (int) $user?->id;
        abort_unless($user?->isAdmin() || $isOwner, 403);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return response(Storage::disk('local')->get($document->file_path), 200, [
            'Content-Type' => $document->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.addslashes($document->file_name).'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function view(Document $document): Response
    {
        $user = auth()->user();
        $isStaffViewer = $user?->isAdmin() || $user?->isSecurityOfficer();
        $isOwnerViewer = ($document->documentable_type === User::class
                && (int) $document->documentable_id === (int) $user?->id)
            || ($document->documentable_type === Vehicle::class
                && Vehicle::query()
                    ->whereKey($document->documentable_id)
                    ->where('driver_user_id', $user?->id)
                    ->exists())
            || (int) $document->uploaded_by_user_id === (int) $user?->id;

        abort_unless($isStaffViewer || $isOwnerViewer, 403);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return response(Storage::disk('local')->get($document->file_path), 200, [
            'Content-Type' => $document->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.addslashes($document->file_name).'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}

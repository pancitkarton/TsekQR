<?php

namespace App\Http\Controllers;

use App\Models\TemporaryVisitor;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Response;

class TemporaryVisitorController extends Controller
{
    public function qr(TemporaryVisitor $temporaryVisitor): Response
    {
        abort_unless(auth()->user()?->isSecurityOfficer() || (int) $temporaryVisitor->issued_by_user_id === (int) auth()->id(), 403);

        $result = new Builder(
            writer: new PngWriter(),
            data: $temporaryVisitor->qr_token,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 360,
            margin: 12,
        );

        $result = $result->build();

        return response($result->getString(), 200, [
            'Content-Type' => $result->getMimeType(),
            'Content-Disposition' => 'inline; filename="temporary-visitor-'.$temporaryVisitor->vehicle_plate.'.png"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function receipt(TemporaryVisitor $temporaryVisitor)
    {
        abort_unless(auth()->user()?->isSecurityOfficer() || (int) $temporaryVisitor->issued_by_user_id === (int) auth()->id(), 403);

        return view('security-dashboard.temporary-visitor-receipt', compact('temporaryVisitor'));
    }
}

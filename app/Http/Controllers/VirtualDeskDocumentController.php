<?php

namespace App\Http\Controllers;

use App\Models\VirtualDeskRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VirtualDeskDocumentController extends Controller
{
    public function download(VirtualDeskRequest $deskRequest): StreamedResponse
    {
        Gate::authorize('view', $deskRequest);

        return Storage::disk('local')->download(
            $deskRequest->document_path,
            'expediente-'.$deskRequest->code.'.pdf',
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ],
        );
    }
}

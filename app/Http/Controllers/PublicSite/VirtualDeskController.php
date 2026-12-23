<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVirtualDeskRequest;
use App\Mail\VirtualDeskSubmissionReceipt;
use App\Models\VirtualDeskRequest as DeskRequest;
use App\VirtualDeskStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class VirtualDeskController extends Controller
{
    public function create(): View
    {
        return view('public.virtual-desk.create');
    }

    public function store(StoreVirtualDeskRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $document = $request->file('document');
        $documentPath = $document->store('virtual-desk', 'local');

        if ($documentPath === false) {
            throw new RuntimeException('No se pudo guardar el documento de mesa de partes.');
        }

        $code = $this->newCode();

        try {
            $deskRequest = DB::transaction(function () use ($validated, $documentPath, $code): DeskRequest {
                $deskRequest = DeskRequest::query()->create([
                    'code' => $code,
                    'full_name' => $validated['full_name'],
                    'email' => Str::lower($validated['email']),
                    'phone' => $validated['phone'] ?? null,
                    'subject' => $validated['subject'],
                    'description' => $validated['description'],
                    'document_path' => $documentPath,
                    'status' => VirtualDeskStatus::Received,
                    'received_at' => now(),
                ]);

                $deskRequest->activities()->create([
                    'action' => 'submitted',
                    'to_status' => VirtualDeskStatus::Received->value,
                ]);

                return $deskRequest;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($documentPath);

            throw $exception;
        }

        $mailDeliveryFailed = false;

        try {
            Mail::to($deskRequest->email)->send(new VirtualDeskSubmissionReceipt($deskRequest));
        } catch (Throwable $exception) {
            report($exception);
            $mailDeliveryFailed = true;
        }

        return redirect()
            ->route('public.virtual-desk.track')
            ->with('submittedTicketCode', $deskRequest->code)
            ->with('mailDeliveryFailed', $mailDeliveryFailed);
    }

    public function track(): View
    {
        $deskRequestId = session('trackingRequestId');
        $deskRequest = $deskRequestId
            ? DeskRequest::query()->with('activities')->find($deskRequestId)
            : null;

        return view('public.virtual-desk.track', [
            'deskRequest' => $deskRequest,
        ]);
    }

    public function lookup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32'],
            'email' => ['required', 'email', 'max:191'],
        ], [
            'code.required' => 'Ingresa el código de expediente.',
            'email.required' => 'Ingresa el correo electrónico registrado.',
            'email.email' => 'Ingresa un correo electrónico válido.',
        ]);

        $deskRequest = DeskRequest::query()
            ->where('code', Str::upper(trim($validated['code'])))
            ->where('email', Str::lower($validated['email']))
            ->first();

        if (! $deskRequest) {
            return back()
                ->withInput()
                ->withErrors(['code' => 'No encontramos un expediente con esos datos.']);
        }

        return redirect()
            ->route('public.virtual-desk.track')
            ->with('trackingRequestId', $deskRequest->id);
    }

    private function newCode(): string
    {
        do {
            $code = 'MP-'.now()->format('Y').'-'.Str::upper(Str::random(10));
        } while (DeskRequest::query()->where('code', $code)->exists());

        return $code;
    }
}

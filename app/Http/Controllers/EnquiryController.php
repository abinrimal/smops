<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\CustomerEnquiryMail;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    public function create()
    {
        return view('enquiries.create');
    }

    public function store(StoreEnquiryRequest $request)
    {
        $validated = $request->validated();
        $documentPaths = collect($request->file('documents', []))
            ->map(fn ($document) => $document->getRealPath())
            ->filter()
            ->values()
            ->all();

        try {
            Mail::to(config('mail.to.address'))
                ->send(new CustomerEnquiryMail($validated, $documentPaths));
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'We could not send your request. Please try again.');
        }

        return redirect()
            ->route('enquiries.create')
            ->with('success', 'Request sent. Thanks for getting in touch. We will contact you shortly.');
    }
}

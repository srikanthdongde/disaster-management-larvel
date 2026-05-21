<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Http\Requests\ContactRequest;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

/**
 * ContactController
 * Unit IV — Request Data Retrieval, Uploaded Files, Sending Emails
 */
class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    /**
     * POST /contact
     * Unit IV — Request Data, Uploaded Files, Sending Emails
     * Unit V  — ContactRequest Form Validation
     */
    public function send(ContactRequest $request)
    {
        $data = $request->validated();

        // Unit IV — Handling Uploaded Files
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('contact-attachments', 'public');
            $data['attachment_path'] = $path;
        }

        // Unit IV — Sending Emails (log driver works without SMTP)
        try {
            Mail::to(config('mail.from.address'))
                ->send(new ContactMail($data));
        } catch (\Throwable $e) {
            report($e);
        }

        // Unit II — Redirect with flash (Redirecting to Named Routes)
        return redirect()->route('contact.index')
            ->with('success', 'Your message has been sent successfully! We\'ll respond within 24 hours.');
    }
}

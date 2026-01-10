<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactFormMail;
use App\Mail\ContactConfirmationMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Display the contact form.
     */
    public function show(): View
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission.
     */
    public function submit(ContactRequest $request): RedirectResponse
    {
        // Get validated data
        $validated = $request->validated();

        try {
            // Save to database
            ContactMessage::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'ip_address' => $request->ip(),
            ]);

            // Send notification email to admin
            Mail::to('simova.dev@gmail.com')
                ->send(new ContactFormMail($validated));

            // Send confirmation email to client
            Mail::to($validated['email'])
                ->send(new ContactConfirmationMail($validated));

            // Log successful submission
            Log::info('Contact form submitted', [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject']
            ]);

            // Redirect back with success message
            return back()->with('success', 'Message envoyé avec succès ! Je vous répondrai dans les 24 heures. Vérifiez votre boîte mail pour la confirmation.');

        } catch (\Exception $e) {
            // Log error
            Log::error('Contact form error', [
                'error' => $e->getMessage(),
                'email' => $validated['email'] ?? 'unknown'
            ]);

            // Redirect back with error message
            return back()
                ->withInput()
                ->withErrors(['email' => 'Une erreur est survenue lors de l\'envoi. Veuillez réessayer ou me contacter directement sur WhatsApp au +33 7 83 82 01 67.']);
        }
    }
}


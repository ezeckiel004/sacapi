<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = \App\Models\Contact::create($validated);

        return response()->json([
            'message' => 'Message envoyé avec succès.',
            'contact' => $contact
        ], 201);
    }

    public function index()
    {
        $contacts = \App\Models\Contact::orderBy('created_at', 'desc')->get();
        return response()->json($contacts);
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string'
        ]);

        $contact = \App\Models\Contact::findOrFail($id);
        $contact->reply = $request->reply;
        $contact->status = 'replied';
        $contact->save();

        try {
            \Illuminate\Support\Facades\Mail::to($contact->email)->send(new \App\Mail\ContactReply($contact));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Erreur lors de l\'envoi de la réponse: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Réponse envoyée avec succès.',
            'contact' => $contact
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('layouts.contact');
    }

    public function destroy($id)
{
    $message = Contact::findOrFail($id);
    $message->delete();

    return redirect()->back()->with('success', 'Message deleted successfully.');
}


    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Message envoyé avec succès !');
    }
}

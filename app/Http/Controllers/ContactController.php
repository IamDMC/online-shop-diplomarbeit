<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contact;



class ContactController extends Controller
{
    public function index()
    {
        //show view blade
        return view('contact.index');
    }

    public function store(Request $request)
    {
        //validation of user input, if user enters worng information will be returned back with error message
        $request->validate([
            'name' => 'alpha_spaces|required|min:5',
            'phone' => 'numeric',
            'email' => 'required|email',
            'question' => 'required|min:4|max:2000'
        ]);

        //wenn validierung Erfolgreich war, werden die Daten in der Tabelle Question gespeichert(ORM- Schreibweise)
        $contact = new Contact;
        $contact->name = request('name');
        $contact->email = request('email');
        $contact->phone = request('phone');
        $contact->question = request('question');
        //status_id(1 == new) for backend
        //$contact->status_id = 1;
        $contact->save();

        return redirect()->route('contact.index')->with('status', 'Ihre Anfrage wurde gesendet!');
    }
}

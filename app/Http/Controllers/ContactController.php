<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function store(Request $loRequest)
    {
        $laData = $loRequest->validate([
            'sName'    => ['required', 'string', 'max:120'],
            'sEmail'   => ['required', 'email', 'max:190'],
            'sPhone'   => ['nullable', 'string', 'max:20'],
            'sSubject' => ['nullable', 'string', 'max:190'],
            'sMessage' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($laData);

        return back()->with('status', 'Thanks — we have received your message and will get back to you.');
    }
}

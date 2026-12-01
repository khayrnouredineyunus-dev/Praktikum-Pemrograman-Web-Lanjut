<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'max:100'],
            'email'   => ['required', 'email', 'max:100'],
            'subject' => ['nullable', 'max:200'],
            'message' => ['required', 'min:10'],
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'name.max'         => 'Nama maksimal 100 karakter.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.max'        => 'Email maksimal 100 karakter.',
            'subject.max'      => 'Subjek maksimal 200 karakter.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min'      => 'Pesan minimal 10 karakter.',
        ]);

        Contact::create($data);

        return back()->with('success', 'Pesan berhasil dikirim. Terima kasih!');
    }
}

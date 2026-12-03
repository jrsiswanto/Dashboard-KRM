<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.hubungi-kami');
    }

    public function store(StoreContactRequest $request)
    {
        Contact::create($request->validated());

        return redirect()
            ->route('hubungi-kami')
            ->with('success', 'Terima kasih, pesan Anda telah terkirim. Kami akan segera merespons.');
    }

    public function adminIndex()
    {
        $contacts = Contact::latest()->paginate(15);
        $totalPesan = Contact::count();
        $pesanBaru = Contact::where('status', 'baru')->count();
        $pesanDibaca = Contact::where('status', 'dibaca')->count();

        return view('pages.admin.contact', compact(
            'contacts',
            'totalPesan',
            'pesanBaru',
            'pesanDibaca'
        ));
    }

    public function markAsRead(Contact $contact)
    {
        $contact->update(['status' => 'dibaca']);

        return redirect()
            ->route('admin.contact')
            ->with('success', 'Pesan berhasil ditandai sebagai dibaca.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()
            ->route('admin.contact')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}

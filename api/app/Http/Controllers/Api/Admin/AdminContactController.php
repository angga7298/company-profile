<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Traits\ApiResponse;

class AdminContactController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Contact::latest()->get());
    }

    public function show(int $id)
    {
        $contact = Contact::find($id);
        if (!$contact) return $this->error('Contact not found', 404);

        $contact->update(['is_read' => true]);
        return $this->success($contact);
    }

    public function destroy(int $id)
    {
        $contact = Contact::find($id);
        if (!$contact) return $this->error('Contact not found', 404);

        $contact->delete();
        return $this->success(null, 'Pesan berhasil dihapus');
    }
}
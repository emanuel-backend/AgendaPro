<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');

        $query = Auth::user()->contacts();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $contacts = $query->latest()->get();

        return view('contacts.index', compact('contacts', 'search'));
    }

    public function create(): View
    {
        return view('contacts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'type' => 'required|in:Pessoal,Trabalho,Outros',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('contacts', 'public');

            if ($photoPath === false) {
                throw new RuntimeException('Unable to store contact photo.');
            }

            $data['photo'] = $photoPath;
        }

        Auth::user()->contacts()->create($data);

        return redirect()->route('contacts.index')->with('success', 'Contato cadastrado com sucesso!');
    }

    public function edit(Contact $contact): View
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403, 'Acesso negado.');
        }

        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'type' => 'required|in:Pessoal,Trabalho,Outros',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        $previousPhotoPath = $contact->photo;
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('contacts', 'public');

            if ($newPhotoPath === false) {
                throw new RuntimeException('Unable to store contact photo.');
            }

            $data['photo'] = $newPhotoPath;
        } else {
            unset($data['photo']);
        }

        $contact->update($data);

        if ($newPhotoPath !== null && $previousPhotoPath !== null) {
            $disk = Storage::disk('public');

            if ($disk->exists($previousPhotoPath) && ! $disk->delete($previousPhotoPath)) {
                throw new RuntimeException('Unable to remove previous contact photo.');
            }
        }

        return redirect()->route('contacts.index')->with('update', 'Contato atualizado com sucesso!');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403);
        }

        if ($contact->photo !== null) {
            Storage::disk('public')->delete($contact->photo);
        }

        $contact->delete();

        return redirect()->route('contacts.index')->with('delete', 'Contato removido com sucesso!');
    }
}

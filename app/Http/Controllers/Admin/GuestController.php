<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\GuestDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $guests = Guest::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('id_number', 'like', $term));
            })
            ->when($request->filled('blacklisted'), fn ($q) => $q->where('blacklisted', $request->boolean('blacklisted')))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.guests.index', [
            'guests' => $guests,
            'filters' => $request->only('q', 'blacklisted'),
        ]);
    }

    public function create(): View
    {
        return view('admin.guests.form', [
            'guest' => new Guest,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['marketing_consent'] = $request->boolean('marketing_consent');
        $data['blacklisted'] = $request->boolean('blacklisted');

        $guest = Guest::create($data);

        audit_log('guest.created', $guest, 'Created guest '.$guest->name);

        return redirect()->route('admin.guests.show', $guest)
            ->with('success', 'Guest '.$guest->name.' created.');
    }

    public function show(Guest $guest): View
    {
        $guest->load([
            'reservations' => fn ($q) => $q->latest(),
            'documents',
            'feedback',
        ]);

        return view('admin.guests.show', [
            'guest' => $guest,
        ]);
    }

    public function edit(Guest $guest): View
    {
        return view('admin.guests.form', [
            'guest' => $guest,
        ]);
    }

    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $data = $this->validated($request);
        $data['marketing_consent'] = $request->boolean('marketing_consent');
        $data['blacklisted'] = $request->boolean('blacklisted');

        $guest->fill($data);
        $guest->save();

        audit_log('guest.updated', $guest, 'Updated guest '.$guest->name);

        return redirect()->route('admin.guests.show', $guest)
            ->with('success', 'Guest updated.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $name = $guest->name;
        audit_log('guest.deleted', $guest, 'Deleted guest '.$name);
        $guest->delete();

        return redirect()->route('admin.guests.index')
            ->with('success', 'Guest '.$name.' deleted.');
    }

    public function storeDocument(Request $request, Guest $guest): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['passport', 'national_id', 'visa', 'other'])],
            'number' => ['nullable', 'string', 'max:120'],
            'expires_at' => ['nullable', 'date'],
            'file' => ['nullable', 'file', 'max:5120'],
        ]);

        $path = $request->hasFile('file')
            ? $request->file('file')->store('guest-documents', 'public')
            : null;

        $document = GuestDocument::create([
            'guest_id' => $guest->id,
            'type' => $data['type'],
            'number' => $data['number'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'file_path' => $path,
        ]);

        audit_log('guest.document.stored', $guest, 'Uploaded '.$document->typeLabel().' for '.$guest->name);

        return back()->with('success', 'Document uploaded.');
    }

    public function destroyDocument(Request $request, Guest $guest, GuestDocument $document): RedirectResponse
    {
        abort_if($document->guest_id !== $guest->id, 404);

        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        audit_log('guest.document.deleted', $guest, 'Removed a document for '.$guest->name);

        return back()->with('success', 'Document removed.');
    }

    /**
     * @return array<string,mixed>
     */
    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'country' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'id_type' => ['nullable', Rule::in(['passport', 'national_id', 'visa', 'other'])],
            'id_number' => ['nullable', 'string', 'max:120'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:1000'],
            'preferences' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'marketing_consent' => ['nullable', 'boolean'],
            'blacklisted' => ['nullable', 'boolean'],
            'caution_note' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    public function index(Request $request)
    {
        $clients = Client::withCount('projects')
            ->when($request->search, fn ($q, $s) => $q->where('company_name', 'like', "%{$s}%")
                ->orWhere('client_code', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['client_code'] = $this->codeGenerator->clientCode();

        Client::create($data);

        return redirect()->route('clients.index')->with('success', 'Client berhasil ditambahkan.');
    }

    public function show(Client $client)
    {
        $client->load(['projects' => fn ($q) => $q->latest()]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $client->update($this->validated($request));

        return redirect()->route('clients.index')->with('success', 'Data client berhasil diperbarui.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'industry' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:prospect,active,inactive'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}

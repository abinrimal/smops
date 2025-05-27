<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Client::class); 
        
        $query = Client::where('user_id', Auth::id());

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('company', 'like', "%{$search}%")
                ->orWhere('abn', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('website', 'like', "%{$search}%");
            });
        }

        $clients = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('client-logos', 'public');
        }
    
        $data['user_id'] = Auth::id();
        Client::create($data);
    
        return redirect()->route('clients.index')->with('success', 'Client added successfully!');
     }

    public function ajaxStore(StoreClientRequest $request)
    {
        $this->authorize('create', Client::class);
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('client-logos', 'public');
        }

        $data['user_id'] = Auth::id();
        $client = Client::create($data);

        return response()->json($client);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        $this->authorize('update', $client);
        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('client-logos', 'public');
        }

        $data['user_id'] = Auth::id();
        $client->update($data);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        $this->authorize('delete', $client);
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully!');
    }

    public function getClientDetails($id)
    {
        
        // Fetch the client using the ID
        $client = Client::find($id);
    
        // Check if the client is found
        if (!$client) {
            // Return a JSON response indicating no client found
            return response()->json(['error' => 'Client not found'], 404);
        }
    
        // Return the client details as JSON
        return response()->json($client);
    }

    public function search(Request $request)
    {
        $term = $request->get('term');

        $clients = Client::where('company', 'LIKE', "%{$term}%")
            ->orWhere('abn', 'LIKE', "%{$term}%")
            ->limit(10)
            ->get();

        // Format data for autocomplete
        $results = [];

        foreach ($clients as $client) {
            $results[] = [
                'id' => $client->id,
                'label' => $client->company, // shown in suggestions
                'value' => $client->company, // put in input when selected
                'abn' => $client->abn,
                'address' => $client->address,
                'phone' => $client->phone,
                'email' => $client->email,
            ];
        }

        return response()->json($results);
    }

}

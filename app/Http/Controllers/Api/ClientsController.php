<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientsRequest;
use App\Http\Requests\UpdateClientsRequest;
use App\Http\Resources\ClientsResource;
use App\Models\Client;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        return ClientsResource::collection($clients);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientsRequest $request)
    {
        $client = Client::create($request->validated());
        return new ClientsResource($client);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Se añade 'orders.product' para traer las órdenes y la información de sus productos
        $client = Client::with('orders.product')->findOrFail($id);
        return new ClientsResource($client);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientsRequest $request, string $id)
    {
        $client = Client::findOrFail($id);
        $client->update($request->validated());
        return new ClientsResource($client);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
        return response()->json(null, 204);
    }
}

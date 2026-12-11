<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BancadaResource;
use App\Http\Resources\ItemCatalogoResource;
use App\Http\Resources\PetResource;
use App\Models\Bancada;
use App\Models\ItemCatalogo;
use App\Models\Pet;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ConsultaController extends Controller
{
    public function pets(): AnonymousResourceCollection
    {
        return PetResource::collection(Pet::with('tutor')->orderBy('id')->paginate(15));
    }

    public function pet(int $id): PetResource
    {
        return new PetResource(Pet::with('tutor')->findOrFail($id));
    }

    public function catalogo(): AnonymousResourceCollection
    {
        return ItemCatalogoResource::collection(
            ItemCatalogo::where('status', 'ativo')->orderBy('id')->paginate(15)
        );
    }

    public function item(int $id): ItemCatalogoResource
    {
        return new ItemCatalogoResource(ItemCatalogo::where('status', 'ativo')->findOrFail($id));
    }

    public function bancadas(): AnonymousResourceCollection
    {
        return BancadaResource::collection(Bancada::orderBy('id')->get());
    }
}

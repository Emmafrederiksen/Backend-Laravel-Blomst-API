<?php

namespace App\Http\Controllers;

// Det her er en controller for håndtering af blomster i en Laravel-applikation.
// Den indeholder metoder til at vise en liste over blomster, oprette en ny blomst,
// vise en specifik blomst, opdatere en blomst og slette en blomst.
use App\Models\Flower;
use Illuminate\Http\Request;

class FlowerController extends Controller
{

    // GET /api/flowers
    // GET /api/flowers?limit=3
    public function index(Request $request)
    {
        // Denne metode henter en liste over blomster fra databasen og returnerer dem som JSON.
        $query = Flower::with('category');

        // Hvis limit er sendt med som parameter, begrænses antallet af blomster
        if ($request->has('limit')) {
            $query->limit($request->limit);
        }

        return response()->json($query->get());
    }


    // GET /api/flowers/{id}
    public function show(string $id)
    {
        // Denne metode finder en blomst ved dens ID og returnerer den som JSON.
        // Hvis blomsten ikke findes, vil findOrFail automatisk kaste en ModelNotFoundException, som Laravel håndterer ved at returnere en 404 Not Found respons.
        return response()->json(Flower::with('category')->findOrFail($id));
    }


    // POST /api/flowers
    public function store(Request $request)
    {
        // Denne metode validerer indkommende data og opretter en ny blomst i databasen.
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image_url' => 'nullable|url',
            'category_id' => 'nullable|exists:categories,id', // Validerer at 'category_id' enten er null eller refererer til en eksisterende kategori i 'categories' tabellen.
        ]);

        // Opretter en ny blomst med de validerede data og returnerer den som JSON med en 201 Created status.
        $flower = Flower::create($validatedData);
        return response()->json($flower->load('category'), 201); // load() henter kategorien med i svaret

    }


    // PUT /api/flowers/{id}
    public function update(Request $request, string $id)
    {
        // Denne metode validerer indkommende data og opdaterer en eksisterende blomst i databasen.
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image_url' => 'nullable|url',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Finder blomsten ved ID, opdaterer den med de validerede data og returnerer den som JSON.
        $flower = Flower::findOrFail($id);
        $flower->update($validatedData);
         return response()->json($flower->load('category'));
    }


    // DELETE /api/flowers/{id}
    public function destroy(string $id)
    {
        // Denne metode finder en blomst ved dens ID og sletter den fra databasen.
        $flower = Flower::findOrFail($id);
        $flower->delete();
        return response()->json(null, 204);  // Returnerer en 204 No Content respons for at indikere, at sletningen var vellykket.
    }
}

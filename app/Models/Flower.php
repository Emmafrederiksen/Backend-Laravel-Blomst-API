<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flower extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image_url',
        'category_id',
    ];

    // Fortæller Laravel at en blomst tilhører én kategori, og at denne relation er defineret ved 'category_id' fremmednøglen i 'flowers' tabellen.
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

// Denne model repræsenterer en blomst i vores applikation. Den bruger Eloquent ORM til at interagere med 'flowers' tabellen i databasen.
// 'fillable' arrayet definerer, hvilke felter der kan massetildeles, hvilket er vigtigt for at beskytte mod mass assignment vulnerabilities.
// I dette tilfælde kan 'name', 'description', 'price' og 'image_url' massetildeles, hvilket betyder,
// at disse felter kan opdateres i bulk, for eksempel når man opretter eller opdaterer en blomst via en API-anmodning.
// Bemærk, at vi også har tilføjet en 'category_id' fremmednøgle i vores migration, men vi har ikke inkluderet den i 'fillable' arrayet her,
// da vi måske ønsker at håndtere kategoritildeling på en anden måde, for eksempel gennem en separat metode eller ved hjælp af relationer.

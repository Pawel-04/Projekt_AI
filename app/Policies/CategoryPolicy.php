<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

/**
 * Polityka autoryzacji dla zasobu Kategoria.
 * Zasada: użytkownik może zarządzać TYLKO swoimi kategoriami.
 * Laravel automatycznie odkrywa tę politykę na podstawie konwencji nazewnictwa
 * (CategoryPolicy dla modelu Category).
 */
class CategoryPolicy
{
    public function update(User $user, Category $category): bool
    {
        return $user->id === $category->user_id;
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->id === $category->user_id;
    }
}

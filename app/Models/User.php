<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Pola dozwolone do masowego zapisu.
     * UWAGA: 'role' celowo NIE JEST tutaj — zmiana roli odbywa się
     * wyłącznie przez jawne przypisanie ($user->role = '...'),
     * co chroni przed atakiem Mass Assignment (podmianą roli przez formularz).
     */
    protected $fillable = [
        'name',
        'email',
        'password_hash',
        'address',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    /**
     * Zwraca wartość hasła dla mechanizmu uwierzytelniania.
     * Nadpisane, bo kolumna nazywa się 'password_hash' zamiast domyślnego 'password'.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    /**
     * Zwraca nazwę kolumny hasła w bazie danych.
     * Wymagane przez Laravel 12 do poprawnego działania Auth::attempt()
     * oraz reguły walidacji 'current_password'.
     */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relacje
    public function incomes()
    {
        return $this->hasMany(Income::class);
    }
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
    public function contractors()
    {
        return $this->hasMany(Contractor::class);
    }
    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Contractor;
use App\Models\SystemSetting;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Income;
use App\Models\IncomeItem;
use App\Models\Expense;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. USTAWIENIA SYSTEMOWE
        // ============================================================
        SystemSetting::insert([
            [
                'setting_key'   => 'min_wage',
                'setting_value' => '4806.00',
                'description'   => 'Aktualna płaca minimalna w PLN',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'setting_key'   => 'income_limit_multiplier',
                'setting_value' => '2.25',
                'description'   => 'Mnożnik limitu przychodu (225% płacy minimalnej miesięcznie)',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'setting_key'   => 'limit_period',
                'setting_value' => 'quarter',
                'description'   => 'Okres rozliczeniowy limitu przychodów: month, quarter, year',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);

        // ============================================================
        // 2. UŻYTKOWNICY (hasło do logowania: haslo123)
        // ============================================================
        $admin = User::create([
            'name'          => 'Administrator',
            'email'         => 'admin@example.com',
            'password_hash' => Hash::make('haslo123'),
            'role'          => 'admin',
            'address'       => 'ul. Adminowa 1, 35-001 Rzeszów',
        ]);

        $user = User::create([
            'name'          => 'Jan Kowalski',
            'email'         => 'jan@example.com',
            'password_hash' => Hash::make('haslo123'),
            'role'          => 'user',
            'address'       => 'ul. Główna 10, 35-010 Rzeszów',
        ]);

        // ============================================================
        // 3. KATEGORIE ARTYKUŁÓW i ARTYKUŁY (publiczne, zarządzane przez admina)
        // ============================================================
        $catPodstawy  = ArticleCategory::create(['name' => 'Podstawy prawne',    'description' => 'Przepisy dotyczące działalności nierejestrowanej']);
        $catFinanse   = ArticleCategory::create(['name' => 'Finanse',            'description' => 'Obliczanie limitów i rozliczenia']);
        $catObowiazki = ArticleCategory::create(['name' => 'Obowiązki',          'description' => 'Ewidencja i obowiązki formalne']);
        $catPodatki   = ArticleCategory::create(['name' => 'Podatki',            'description' => 'Rozliczenia podatkowe']);
        $catPorady    = ArticleCategory::create(['name' => 'Porady',             'description' => 'Praktyczne wskazówki']);
        $catZmiany    = ArticleCategory::create(['name' => 'Zmiany przepisów',   'description' => 'Aktualne zmiany w prawie']);

        Article::insert([
            [
                'title'               => 'Czym jest działalność nierejestrowana?',
                'article_category_id' => $catPodstawy->id,
                'image_path'          => null,
                'content'             => 'Działalność nierejestrowana to forma zarobkowania, która nie wymaga rejestracji firmy. Możesz ją prowadzić, jeśli Twoje przychody w żadnym miesiącu nie przekroczą 75% minimalnego wynagrodzenia za pracę.',
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'title'               => 'Jak obliczyć limit przychodów?',
                'article_category_id' => $catFinanse->id,
                'image_path'          => null,
                'content'             => 'Limit przychodów z działalności nierejestrowanej wynosi 75% minimalnego wynagrodzenia miesięcznie. W 2026 roku płaca minimalna wynosi 4 806 zł brutto, co daje limit ok. 3 604,50 zł miesięcznie.',
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'title'               => 'Jakie obowiązki ma osoba prowadząca działalność nierejestrowaną?',
                'article_category_id' => $catObowiazki->id,
                'image_path'          => null,
                'content'             => 'Osoba prowadząca działalność nierejestrowaną zobowiązana jest do: prowadzenia uproszczonej ewidencji sprzedaży, wystawiania rachunków na żądanie klienta, odprowadzania podatku dochodowego w zeznaniu rocznym PIT-36.',
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
        ]);

        // ============================================================
        // 4. KATEGORIE dla Jana
        // ============================================================
        $catIT     = Category::create(['user_id' => $user->id, 'name' => 'Usługi IT',           'type' => 'income']);
        $catGraph  = Category::create(['user_id' => $user->id, 'name' => 'Usługi graficzne',    'type' => 'income']);
        $catSprzet = Category::create(['user_id' => $user->id, 'name' => 'Sprzęt komputerowy',  'type' => 'expense']);
        $catBiuro  = Category::create(['user_id' => $user->id, 'name' => 'Materiały biurowe',   'type' => 'expense']);

        // ============================================================
        // 5. KONTRAHENCI dla Jana
        // ============================================================
        $kontA = Contractor::create([
            'user_id'   => $user->id,
            'full_name' => 'Firma ABC Sp. z o.o.',
            'tax_id'    => '9876543210',
            'address'   => 'ul. Biznesowa 5, 35-001 Rzeszów',
            'phone'     => '600200300',
            'email'     => 'kontakt@abc.pl',
        ]);

        $kontB = Contractor::create([
            'user_id'   => $user->id,
            'full_name' => 'XYZ Studio',
            'tax_id'    => '1234567890',
            'address'   => 'ul. Kreatywna 12, 00-001 Warszawa',
            'phone'     => '500100200',
            'email'     => 'biuro@xyz.pl',
        ]);

        // ============================================================
        // 6. PRZYKŁADOWE PRZYCHODY dla Jana
        // ============================================================
        $income1 = Income::create([
            'user_id'         => $user->id,
            'contractor_id'   => $kontA->id,
            'category_id'     => $catIT->id,
            'sale_date'       => now()->subDays(20)->toDateString(),
            'document_number' => 'FV/1/2026',
            'total_amount'    => 1500.00,
            'description'     => 'Projekt strony internetowej',
        ]);
        $income1->items()->createMany([
            ['name' => 'Projekt graficzny strony', 'quantity' => 1,  'unit_price' => 500.00],
            ['name' => 'Implementacja HTML/CSS',   'quantity' => 10, 'unit_price' => 100.00],
        ]);

        $income2 = Income::create([
            'user_id'         => $user->id,
            'contractor_id'   => $kontB->id,
            'category_id'     => $catGraph->id,
            'sale_date'       => now()->subDays(5)->toDateString(),
            'document_number' => 'FV/2/2026',
            'total_amount'    => 800.00,
            'description'     => 'Projekt logo dla klienta',
        ]);
        $income2->items()->create([
            'name' => 'Projekt logo (3 warianty)',
            'quantity' => 1,
            'unit_price' => 800.00,
        ]);

        // ============================================================
        // 7. PRZYKŁADOWE WYDATKI dla Jana
        // ============================================================
        Expense::create([
            'user_id'         => $user->id,
            'contractor_id'   => $kontA->id,
            'category_id'     => $catSprzet->id,
            'expense_date'    => now()->subDays(15)->toDateString(),
            'document_number' => 'PAR/001/2026',
            'amount'          => 350.00,
            'description'     => 'Mysz i klawiatura mechaniczna',
        ]);

        Expense::create([
            'user_id'         => $user->id,
            'contractor_id'   => null,
            'category_id'     => $catBiuro->id,
            'expense_date'    => now()->subDays(3)->toDateString(),
            'document_number' => 'PAR/002/2026',
            'amount'          => 45.00,
            'description'     => 'Papier i długopisy',
        ]);
    }
}

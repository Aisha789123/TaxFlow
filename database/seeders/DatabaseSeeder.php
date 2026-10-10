<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Message;
use App\Models\TaxReturn;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Sam de Vries',
            'email' => 'demo@taxflow.test',
            'klantnummer' => 'NL0000000001',
            'street' => 'Voorbeeldstraat',
            'house_number' => '12A',
            'postal_code' => '1234 AB',
            'city' => 'Amsterdam',
            'iban' => 'NL91ABNA0417164300',
        ]);

        User::factory()->admin()->create([
            'name' => 'Beheerder',
            'email' => 'admin@taxflow.test',
            'klantnummer' => 'NL9999999999',
        ]);

        TaxReturn::factory()->for($user)->createMany([
            [
                'year' => 2025,
                'status' => 'te_starten',
                'amount' => null,
                'submitted_at' => null,
                'deadline' => '2026-05-01',
            ],
            [
                'year' => 2024,
                'status' => 'afgehandeld',
                'amount' => 842.00,
                'submitted_at' => '2025-03-14 10:22:00',
                'deadline' => '2025-05-01',
            ],
            [
                'year' => 2023,
                'status' => 'afgehandeld',
                'amount' => -156.00,
                'submitted_at' => '2024-03-02 09:10:00',
                'deadline' => '2024-05-01',
            ],
        ]);

        Assessment::factory()->for($user)->createMany([
            [
                'reference' => 'VA-2025-001',
                'type' => 'voorlopige_aanslag',
                'year' => 2025,
                'amount' => 210.00,
                'direction' => 'te_betalen',
                'due_date' => '2026-03-01',
                'status' => 'open',
            ],
            [
                'reference' => 'DA-2024-001',
                'type' => 'definitieve_aanslag',
                'year' => 2024,
                'amount' => 842.00,
                'direction' => 'te_ontvangen',
                'due_date' => '2025-06-01',
                'status' => 'betaald',
            ],
        ]);

        Message::factory()->for($user)->createMany([
            [
                'subject' => 'Uw voorlopige aanslag 2025 is beschikbaar',
                'body' => "Beste {$user->name},\n\nUw voorlopige aanslag inkomstenbelasting 2025 staat klaar. U vindt de details onder 'Mijn aanslagen'.\n\nMet vriendelijke groet,\nTaxFlow NL",
                'read_at' => now()->subDays(3),
            ],
            [
                'subject' => 'Herinnering: aangifte 2025 starten voor 1 mei 2026',
                'body' => "Beste {$user->name},\n\nWe herinneren u eraan dat de aangifte inkomstenbelasting 2025 nog niet is gestart. De uiterste inleverdatum is 1 mei 2026.\n\nMet vriendelijke groet,\nTaxFlow NL",
                'read_at' => null,
            ],
            [
                'subject' => 'Bevestiging: definitieve aanslag 2024 verwerkt',
                'body' => "Beste {$user->name},\n\nUw definitieve aanslag inkomstenbelasting 2024 is verwerkt en het bedrag is overgemaakt naar uw rekening.\n\nMet vriendelijke groet,\nTaxFlow NL",
                'read_at' => null,
            ],
        ]);
    }
}

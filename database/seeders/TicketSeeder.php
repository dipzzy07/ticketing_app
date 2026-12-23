<?php

namespace Database\Seeders;

use App\Models\Tiket;

use App\Models\Event;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        
        $concertId = Event::where(EventSeeder::CONCERT)->firstOrFail()->id;
        $tickets = [
            [
                'event_id' => $concertId,
                'tipe' => 'premium',
                'harga' => 1500000,
                'stok' => 100,
            ],
            [
                'event_id' => $concertId,
                'tipe' => 'reguler',
                'harga' => 500000,
                'stok' => 500,
            ],
            [
                'event_id' => Event::where(EventSeeder::EXHIBITION)->firstOrFail()->id,
                'tipe' => 'premium',
                'harga' => 200000,
                'stok' => 300,
            ],
            [
                'event_id' => Event::where(EventSeeder::FESTIVAL)->firstOrFail()->id,
                'tipe' => 'premium',
                'harga' => 300000,
                'stok' => 200,
            ],
        ];

        foreach ($tickets as $ticket) {
            Tiket::firstOrCreate([
                'event_id' => $ticket['event_id'],
                'tipe' => $ticket['tipe'],
            ], $ticket);
        }
    }
}

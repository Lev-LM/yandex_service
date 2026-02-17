<?php

namespace App\Services;

use App\Models\User;

class YandexService
{
    public function importReviews(User $user): array
    {
        return [
            [
                'external_id' => 'ya_rev_1001',
                'author_name' => 'Иван Иванов',
                'rating' => 5,
                'text' => 'Отличное место!',
                'published_at' => now(),
                'branch_name' => 'Главный филиал'
            ],
            [
                'external_id' => 'ya_rev_1002',
                'author_name' => 'Мария S.',
                'rating' => 4,
                'text' => 'Все понравилось, но долго ждали.',
                'published_at' => now()->subDays(1),
                'branch_name' => 'Главный филиал'
            ],
            [
                'external_id' => 'ya_rev_1003',
                'author_name' => 'Алексей',
                'rating' => 5,
                'text' => 'Лучший сервис в городе!',
                'published_at' => now()->subDays(2),
                'branch_name' => 'Филиал на Мира'
            ],
        ];
    }
}

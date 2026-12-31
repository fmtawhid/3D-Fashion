<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Everyday Dressing for Bangladesh Weather',
                'slug' => 'everyday-dressing-bangladesh-weather',
                'description' => 'Bangladesh weather can shift between warm afternoons, sudden rain and cooler evenings. Build an easy everyday outfit with comfortable pieces you can adapt through the day.',
            ],
            [
                'title' => 'A Simple Guide to Layering in Winter',
                'slug' => 'simple-guide-to-winter-layering',
                'description' => 'A light base, a comfortable middle layer and an outer layer can make cool-season dressing feel effortless. Learn how to add warmth without making your outfit feel heavy.',
            ],
            [
                'title' => 'What to Wear on a Busy Day in Dhaka',
                'slug' => 'what-to-wear-busy-day-dhaka',
                'description' => 'Long commutes and full calendars call for clothes that feel comfortable from morning to evening. Start with breathable basics, practical footwear and a layer you can carry easily.',
            ],
            [
                'title' => 'Build a Wardrobe Around Pieces You Love',
                'slug' => 'build-a-wardrobe-around-favorite-pieces',
                'description' => 'A useful wardrobe does not need to be complicated. Choose a few colors and silhouettes you enjoy, then mix familiar favorites into fresh combinations.',
            ],
            [
                'title' => 'Easy Care Tips for Everyday Cotton',
                'slug' => 'easy-care-tips-everyday-cotton',
                'description' => 'A few simple habits can help cotton clothes stay comfortable: check the care label, wash with similar colors and let garments dry fully before storing them.',
            ],
            [
                'title' => 'Choosing Colors for Your Everyday Style',
                'slug' => 'choosing-colors-everyday-style',
                'description' => 'Neutrals make a reliable starting point, while a favorite bright color can add personality. Find a palette that feels like you and makes getting dressed easier.',
            ],
            [
                'title' => 'Comfortable Outfit Ideas for Eid Visits',
                'slug' => 'comfortable-outfit-ideas-eid-visits',
                'description' => 'For a day of family visits and celebrations, choose an outfit that feels special while still letting you move comfortably. A simple layer can help when the weather changes.',
            ],
            [
                'title' => 'Light Layers for Cool Bangladesh Evenings',
                'slug' => 'light-layers-cool-bangladesh-evenings',
                'description' => 'When the evening breeze arrives, a light cardigan, shirt or jacket is easy to add and easy to carry. Keep the rest of your outfit simple for a relaxed finish.',
            ],
            [
                'title' => 'A Weekend Packing List for Local Getaways',
                'slug' => 'weekend-packing-list-local-getaways',
                'description' => 'Pack a few versatile outfits, comfortable shoes and a light layer for an easy weekend away. Check the forecast and choose pieces that work together before you go.',
            ],
            [
                'title' => 'Find the Fit That Feels Right',
                'slug' => 'find-the-fit-that-feels-right',
                'description' => 'Fit is personal. Check the size guide, think about how you like your clothes to sit and choose the option that feels comfortable for your everyday plans.',
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->firstOrCreate(
                ['slug' => $article['slug']],
                $article + ['image' => null],
            );
        }
    }
}

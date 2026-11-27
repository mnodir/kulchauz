<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class Translator
{
    private const DICT = [
        'ru' => [
            'ichimliklar' => 'Напитки',
            'kruassanlar' => 'Круассаны',
            'pechenyeler' => 'Печенье',
            'pechenye' => 'Печенье',
            'pitsa' => 'Пицца',
            'somsa' => 'Самса',
            'bulochkalar' => 'Булочки',
            'bulochka' => 'Булочка',
            'non' => 'Хлеб',
            'nonlar' => 'Хлеб и лепёшки',
            'kulcha' => 'Кульча',
            'kulchalar' => 'Кульча',
            'shirinliklar' => 'Сладости',
            'shokolad' => 'шоколад',
            'shokoladli' => 'шоколадный',
            'sutli' => 'молочный',
            'malina' => 'малина',
            'qulupnay' => 'клубника',
            'muzqaymoq' => 'мороженое',
            'shokolat' => 'шоколад',
            'sariyog' => 'сливочное масло',
            'sariyog\'li' => 'сливочный',
            'go\'shtli' => 'мясная',
            'tovuqli' => 'куриная',
            'qovoqli' => 'с тыквой',
            'tandir' => 'тандыр',
            'tandirda' => 'из тандыра',
            'mazali' => 'вкусный',
            'yangi' => 'свежий',
            'aksiya' => 'Акция',
            'choy' => 'чай',
            'qahva' => 'кофе',
            'suv' => 'вода',
            'sharbat' => 'сок',
            'tort' => 'торт',
            'pirojniy' => 'пирожное',
            'limon' => 'лимон',
            'limonli' => 'лимонный',
            'apelsin' => 'апельсин',
            'olma' => 'яблоко',
            'olmali' => 'яблочный',
            'olcha' => 'вишня',
            'olchali' => 'вишнёвый',
            'vanil' => 'ваниль',
            'vanilli' => 'ванильный',
            'karamel' => 'карамель',
            'yong\'oq' => 'орех',
            'yong\'oqli' => 'ореховый',
            'bodom' => 'миндаль',
            'bodomli' => 'миндальный',
            'pishloq' => 'сыр',
            'pishloqli' => 'сырный',
            'asal' => 'мёд',
            'asalli' => 'медовый',
            'sut' => 'молоко',
            'qaymoq' => 'сливки',
            'qaymoqli' => 'сливочный',
            'shirin' => 'сладкий',
            'tuzli' => 'солёный',
            'katta' => 'большой',
            'kichik' => 'маленький',
            'issiq' => 'горячий',
            'sovuq' => 'холодный',
            'bilan' => 'с',
            'va' => 'и',
        ],
        'en' => [
            'ichimliklar' => 'Drinks',
            'kruassanlar' => 'Croissants',
            'pechenyeler' => 'Cookies',
            'pechenye' => 'Cookie',
            'pitsa' => 'Pizza',
            'somsa' => 'Samsa',
            'bulochkalar' => 'Buns',
            'bulochka' => 'Bun',
            'non' => 'Bread',
            'nonlar' => 'Breads',
            'kulcha' => 'Kulcha',
            'kulchalar' => 'Kulchas',
            'shirinliklar' => 'Sweets',
            'shokolad' => 'chocolate',
            'shokoladli' => 'chocolate',
            'sutli' => 'milk',
            'malina' => 'raspberry',
            'qulupnay' => 'strawberry',
            'muzqaymoq' => 'ice cream',
            'shokolat' => 'chocolate',
            'sariyog' => 'butter',
            'sariyog\'li' => 'butter',
            'go\'shtli' => 'meat',
            'tovuqli' => 'chicken',
            'qovoqli' => 'pumpkin',
            'tandir' => 'tandoor',
            'tandirda' => 'tandoor-baked',
            'mazali' => 'delicious',
            'yangi' => 'fresh',
            'aksiya' => 'Promo',
            'choy' => 'tea',
            'qahva' => 'coffee',
            'suv' => 'water',
            'sharbat' => 'juice',
            'tort' => 'cake',
            'pirojniy' => 'pastry',
            'limon' => 'lemon',
            'limonli' => 'lemon',
            'apelsin' => 'orange',
            'olma' => 'apple',
            'olmali' => 'apple',
            'olcha' => 'cherry',
            'olchali' => 'cherry',
            'vanil' => 'vanilla',
            'vanilli' => 'vanilla',
            'karamel' => 'caramel',
            'yong\'oq' => 'nut',
            'yong\'oqli' => 'nutty',
            'bodom' => 'almond',
            'bodomli' => 'almond',
            'pishloq' => 'cheese',
            'pishloqli' => 'cheese',
            'asal' => 'honey',
            'asalli' => 'honey',
            'sut' => 'milk',
            'qaymoq' => 'cream',
            'qaymoqli' => 'creamy',
            'shirin' => 'sweet',
            'tuzli' => 'salted',
            'katta' => 'large',
            'kichik' => 'small',
            'issiq' => 'hot',
            'sovuq' => 'cold',
            'bilan' => 'with',
            'va' => 'and',
        ],
    ];

    public static function translate(?string $text, string $targetLang): string
    {
        $text = trim((string) $text);
        if ($text === '') {
            return '';
        }

        $targetLang = in_array($targetLang, ['ru', 'en'], true) ? $targetLang : 'en';

        // 1. Google Translate (explicitly from Uzbek)
        try {
            $response = Http::withoutVerifying()
                ->timeout(5)
                ->get('https://translate.googleapis.com/translate_a/single', [
                    'client' => 'gtx',
                    'sl' => 'uz',
                    'tl' => $targetLang,
                    'dt' => 't',
                    'q' => $text,
                ]);

            if ($response->successful()) {
                $json = $response->json();
                if (is_array($json) && isset($json[0]) && is_array($json[0])) {
                    $translated = '';
                    foreach ($json[0] as $part) {
                        if (isset($part[0]) && is_string($part[0])) {
                            $translated .= $part[0];
                        }
                    }
                    $translated = trim($translated);
                    if ($translated !== '' && mb_strtolower($translated, 'UTF-8') !== mb_strtolower($text, 'UTF-8')) {
                        return $translated;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Try secondary API below
        }

        // 2. MyMemory free translation backup
        try {
            $mm = Http::withoutVerifying()
                ->timeout(5)
                ->get('https://api.mymemory.translated.net/get', [
                    'q' => $text,
                    'langpair' => 'uz|' . $targetLang,
                ]);
            if ($mm->successful()) {
                $t = trim((string) data_get($mm->json(), 'responseData.translatedText', ''));
                if ($t !== '' && mb_strtolower($t, 'UTF-8') !== mb_strtolower($text, 'UTF-8')) {
                    return $t;
                }
            }
        } catch (\Throwable $e) {
            // Fallback to dictionary below
        }

        // 3. Built-in Uzbek dictionary fallback
        $dict = self::DICT[$targetLang] ?? [];
        $lower = mb_strtolower($text, 'UTF-8');
        if (isset($dict[$lower])) {
            return $dict[$lower];
        }

        $words = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($words)) {
            return $text;
        }

        $result = '';
        foreach ($words as $w) {
            $k = mb_strtolower(trim($w), 'UTF-8');
            $result .= $dict[$k] ?? $w;
        }

        return trim($result) !== '' ? $result : $text;
    }
}

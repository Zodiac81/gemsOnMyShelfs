<?php

namespace App\Enum;

enum RatingSystemEnum: string
{
    case ELSPA = 'elspa';
    case PEGI = 'pegi';
    case ESRB = 'esrb';
    case CERO = 'cero';
    case USK = 'usk';
    case ACB = 'acb';
    case VRC = 'vrc';

    public function description(): string
    {
        return match($this) {
            self::ELSPA => 'Entertainment and Leisure Software Publishers Association',
            self::PEGI => 'Pan European Game Information',
            self::ESRB => 'Entertainment Software Rating Board',
            self::CERO => 'Computer Entertainment Rating Organization',
            self::USK => 'Unterhaltungssoftware Selbstkontrolle (Germany)',
            self::ACB => 'Australian Classification Board',
            self::VRC => 'Videogame Rating Council (US). Introduced by Sega of America',
        };
    }

    public function validRatings(): array
    {
        return match($this) {
            self::ELSPA => ['3–10', '11–14', '15-17', '18+'],
            self::PEGI => [3, 7, 12, 16, 18],
            self::ESRB => ['EC', 'E', 'KA', 'E10+', 'T', 'M', 'AO'],
            self::CERO => ['A', 'B', 'C', 'D', 'Z'],
            self::USK => [0, 6, 12, 16, 18],
            self::ACB => ['G', 'PG', 'M', 'MA15+', 'R18+'],
            self::VRC => ['GA', 'MA-13', 'MA-17', 'NYR'],
        };
    }

    public function combinedLabel(string|int $ratingValue): string
    {
        return strtoupper($this->value) . ' ' . $ratingValue;
    }

    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $enum) {
            $groupLabel = $enum->description();
            $options[$groupLabel] = [];
            foreach ($enum->validRatings() as $rating) {
                $options[$groupLabel][$rating] = $enum->combinedLabel($rating);
            }
        }

        return $options;
    }
}

<?php

namespace App\Enum;

enum RegionVideoFormat: string
{
    case NORTH_AMERICA = 'NTSC-U/C';
    case JAPAN = 'NTSC-J';
    case SOUTH_KOREA = 'NTSC-J (KR)';
    case CHINA = 'NTSC-C';
    case EUROPE = 'PAL';
    case BRAZIL = 'PAL-M';
    case SOUTH_AMERICA = 'PAL-N';
    case TAIWAN = 'NTSC-J (TW)';

    /**
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::NORTH_AMERICA,
            self::JAPAN,
            self::CHINA,
            self::EUROPE,
            self::BRAZIL,
            self::SOUTH_KOREA,
            self::TAIWAN,
            self::SOUTH_AMERICA => $this->value
        };
    }
}

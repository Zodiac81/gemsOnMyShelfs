<?php

namespace App\Enum;

enum PlayerNumberEnum: string
{
   case ONE = '1';

   case ONE_TWO = '1-2';

   case ONE_FOUR = '1-4';

   case MULTIPLAYER = 'Multiplayer';

    public function label(): string
    {
        return $this->value;
    }

}

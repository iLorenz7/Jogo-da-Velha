<?php

class Block 
{
    public $i;
    public $j;
    public $value;

    function __construct($i, $j) 
    {
        $this->i = $i;
        $this->j = $j;
        $this->value = 0;
    }

}

class TicTacToe 
{
    public function play($table, $x, $y, $player) 
    {
        if ($table[$x][$y]->value == 0) 
        {
            $new_table = unserialize(serialize($table));
            $new_table[$x][$y]->value = $player;
            return $new_table;
        }
        return $table;
    }

    private function endGame($state)
    {
        if ($state[0][0]->value === $state[1][1]->value && $state[1][1]->value === $state[2][2]->value && $state[2][2]->value !== 0)
        {
            return $state[0][0]->value;
        }

        if ($state[0][2]->value === $state[1][1]->value && $state[1][1]->value === $state[2][0]->value && $state[2][0]->value !== 0)
        {
            return $state[0][2]->value;
        }

        for ($z = 0; $z <= 2; $z++)
        {
            if ($state[$z][0]->value === $state[$z][1]->value && $state[$z][1]->value === $state[$z][2]->value && $state[$z][2]->value !== 0)
            {
                return $state[$z][0]->value;
            }

            if ($state[0][$z]->value === $state[1][$z]->value && $state[1][$z]->value === $state[2][$z]->value && $state[2][$z]->value !== 0)
            {
                return $state[0][$z]->value;
            }
        }

        foreach ($state as $row) 
        {
            foreach ($row as $block) 
            {
                if ($block->value === 0) return 'NO GAME OVER';
            }
        }

        return 0;
    }

    private function minGame($state, $x, $y, $k)
    {
        $new_state = $this->play($state, $x, $y, 1);
        $result = $this->endGame($new_state);

        if ($result !== 'NO GAME OVER')
        {
            return [$result, $k];
        }

        $kz = $k + 1;
        $score = [1, 11];
        $evitar_vitoria_oponente = false;

        for ($ix = 0; $ix <= 2; $ix++)
        {
            for ($iy = 0; $iy <= 2; $iy++)
            {
                if ($new_state[$ix][$iy]->value == 0)
                {
                    $play_state_minus1 = $this->play($new_state, $ix, $iy, -1);

                    if ($this->endGame($play_state_minus1) === -1)
                    {
                        return [-1, $kz];
                    }

                    if ($evitar_vitoria_oponente)
                    {
                        continue;
                    }

                    $play_state1 = $this->play($new_state, $ix, $iy, 1);

                    if ($this->endGame($play_state1) === 1)
                    {
                        $max_game = $this->maxGame($new_state, $ix, $iy, $kz);
                        $score = $max_game;
                        $evitar_vitoria_oponente = true;
                        continue;
                    }

                    $max_game = $this->maxGame($new_state, $ix, $iy, $kz);

                    if ($max_game[0] <= $score[0]) 
                    {
                        $score = $max_game;
                    }
                }
            }
        }

        return $score;
    }

    private function maxGame($state, $x, $y, $k) 
    {
        $new_state = $this->play($state, $x, $y, -1);
        $result = $this->endGame($new_state);

        if ($result !== 'NO GAME OVER')
        {
            return [$result, $k];
        }

        $kz = $k + 1;
        $score = [-1, 11];
        $evitar_vitoria_oponente = false;

        for ($ix = 0; $ix <= 2; $ix++)
        {
            for ($iy = 0; $iy <= 2; $iy++)
            {
                if ($new_state[$ix][$iy]->value == 0)
                {
                    $play_state1 = $this->play($new_state, $ix, $iy, 1);

                    if ($this->endGame($play_state1) === 1)
                    {
                        return [1, $kz];
                    }

                    if ($evitar_vitoria_oponente)
                    {
                        continue;
                    }

                    $play_state_minus1 = $this->play($new_state, $ix, $iy, -1);

                    if ($this->endGame($play_state_minus1) === -1)
                    {
                        $min_game = $this->minGame($new_state, $ix, $iy, $kz);
                        $score = $min_game;
                        $evitar_vitoria_oponente = true;
                        continue;
                    }

                    $min_game = $this->minGame($new_state, $ix, $iy, $kz);

                    if ($min_game[0] >= $score[0])
                    {
                        $score = $min_game;
                    }
                }
            }
        }

        return $score;
    }

    public function execute($state)
    {
        $kz = 1;
        $score = [1, 11];
        $zx = 1;
        $zy = 1;
        $evitar_vitoria_oponente = false;

        for ($ix = 0; $ix <= 2; $ix++)
        {
            for ($iy = 0; $iy <= 2; $iy++)
            {
                if ($state[$ix][$iy]->value == 0)
                {
                    $play_state_minus1 = $this->play($state, $ix, $iy, -1);

                    if ($this->endGame($play_state_minus1) === -1)
                    {
                        return [$play_state_minus1, $this->endGame($play_state_minus1)];
                    }

                    if ($evitar_vitoria_oponente)
                    {
                        continue;
                    }

                    $play_state1 = $this->play($state, $ix, $iy, 1);

                    if ($this->endGame($play_state1) === 1)
                    {
                        $max_game = $this->maxGame($state, $ix, $iy, $kz);
                        $zx = $ix;
                        $zy = $iy;
                        $evitar_vitoria_oponente = true;
                        continue;
                    }

                    $state_made = $state;
                    $max_game = $this->maxGame($state_made, $ix, $iy, $kz);

                    if ($max_game[0] <= $score[0])
                    {
                        $score = $max_game;
                        $zx = $ix;
                        $zy = $iy;
                    }
                }
            }
        }

        $final_state = $this->play($state, $zx, $zy, -1);
        return [$final_state, $this->endGame($final_state)];
    }
}






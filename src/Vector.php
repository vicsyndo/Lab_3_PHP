<?php

namespace App;

class Vector
{
    public $x;
    public $y;

    public function moveX($value) {
        $this -> x += $value;
    }

    public function moveY($value) {
        $this -> y += $value;
    }

    public function getVectorLength() {
        return sqrt($this -> x * $this -> x + $this -> y * $this -> y);
    }

    public function vectorIsNull() {
        return $this -> x == 0 && $this -> y == 0;
    }

    public function vectorIsPerpendicular($vector) {
        if ($this -> vectorIsNull() || $vector -> vectorIsNull()) {
            return false;
        }
        return $this -> x * $vector -> x +  $this -> y * $vector -> y == 0;
    }
}

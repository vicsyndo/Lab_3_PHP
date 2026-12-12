<?php

namespace App;

class Point
{
    public $x;
    public $y;

    public function moveX($value) {
        $this -> x += $value;
    }

    public function moveY($value) {
        $this -> y += $value;
    }
}

?>
<?php

namespace App;

class MagicClass
{
    private $properties = [];

    public function __construct() {
        echo "__construct()<br>";
    }

    public function __destruct() {
        echo "__destruct()<br>";
    }

    public function __clone() {
        echo "__clone()<br>";
    }

    public function __get($name) {
        echo "__get()<br>";
        return $this -> properties[$name] ?? null;
    }

    public function __set($name, $value) {
        echo "__set()<br>";
        $this -> properties[$name] = $value;
    }

    public function __isset($name) {
        echo "__isset()<br>";
        return isset($this -> properties[$name]);
    }

    public function __unset($name) {
        echo "__unset()<br>";
        unset($this -> properties[$name]);
    }

    public function __call($name, $arguments) {
        echo "__call()<br>";
    }

    public static function __callStatic($name, $arguments) {
        echo "__callStatic()<br>";
    }

    public function __invoke($args) {
        echo "__invoke()<br>";
    }

    public function __serialize() {
        echo "__serialize()<br>";
        return [];
    }

    public function __unserialize($data) {
        echo "__unserialize()<br>";
    }

    public function __toString() {
        echo "__toString()<br>";
        return "";
    }

    public static function __set_state($properties) {
        echo "__set_state()<br>";
        return new self();
    }

    public function __debugInfo() {
        echo "__debugInfo()<br>";
        return [];
    }
}

class SleepWakeupClass
{
    public function __sleep() {
        echo "__sleep()<br>";
        return [];
    }

    public function __wakeup() {
        echo "__wakeup()<br>";
    }
}

?>
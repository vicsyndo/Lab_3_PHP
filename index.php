<?php

use App\MagicClass;
use App\SleepWakeupClass;
use App\Point;
use App\Vector;

require 'vendor/autoload.php';

// Создаем объект — вызываем __construct
$object = new MagicClass();
// Клонируем объект — вызываем __clone
$clone = clone $object;
// Читаем свойство — вызываем __get
echo $object->name;
// Записываем свойство — вызываем __set
$object->name = "Victoria";
// Проверяем свойство — вызываем __isset
isset($object->name);
// Удаляем свойство — вызываем __unset
unset($object->name);
//Вызываем несуществующий метод — вызываем __call
$object->notExistMethod();
// Вызываем несуществующий статический метод — вызываем __callStatic
MagicClass::notExistStaticMethod();
// Используем объект как функцию — вызываем __invoke
$object("Hello");
// Сериализуем объект — вызываем __serialize
$serialized = serialize($object);
// Восстанавливаем объект — вызываем __unserialize
$unserialized = unserialize($serialized);
// Создаем вспомогательный объект
$sleepObject = new SleepWakeupClass();
// Сериализуем объект — вызываем __sleep
$sleepSerialized = serialize($sleepObject);
// Восстанавливаем объект — вызываем __wakeup
$sleepUnserialized = unserialize($sleepSerialized);
// Преобразовываем объект в строку — вызываем __toString
echo $object;
// Отладочный вывод объекта — вызываем __debugInfo
var_dump($object);
echo "<br>";
// Экспортируем объект и восстанавливаем через eval() — вызываем __set_state
$exported = var_export($object, true);
$restored = eval('return ' . $exported . ';');
// Уничтожаем основной объект — вызываем __destruct
unset($object, $clone, $unserialized, $restored);

$T1 = new Point();
$T1 -> x = 1;
$T1 -> y = 4;

$V1 = new Vector();
$V1 -> x = 2;
$V1 -> y = 3;

$V2 = new Vector();
$V2 -> x = 0;
$V2 -> y = 0;

$V3 = new Vector();
$V3 -> x = -3;
$V3 -> y = 2;

echo "Длина V1: " . $V1 -> getVectorLength() . "<br>";
echo "Длина V2: " . $V2 -> getVectorLength() . "<br>";
echo "Длина V3: " . $V3 -> getVectorLength() . "<br>";

if ($V3 -> vectorIsPerpendicular($V1)) {
    echo "Векторы V3 и V1 перпендикулярны<br>";
} else {
    echo "Векторы V3 и V1 не перпендикулярны<br>";
}

$T1 -> moveX($V1 -> x);
$T1 -> moveY($V1 -> y);
echo "Новые координаты точки T1: (" . $T1->x . ", " . $T1->y . ")<br>";

?>
<?php
class Myclass
{
    const pi = 3.14;

    function showConstant() {
        echo self::pi . "\n";
    }
}
echo MyClass::pi . "\n";
Myclass:: pi = 3.5;
echo MyClass::pi . "\n";
?>
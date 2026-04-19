<?php
class Foo
{
    public static $my_static = 'foo';

    public function getStaticValue () {
        return self::$my_static;
    }
}

print Foo::$my_static . "\n";

$foo = new Foo();
print $foo->getStaticValue() . "\n";
print $foo-> $my_static . "\n"; //error kerna variabel static
?>
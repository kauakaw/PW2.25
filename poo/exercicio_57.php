<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exemplo</title>
</head>
<body>
    <h1>EXERCÍCO O.O.</h1>
</body>
</html>

<?php

class someno {
    public static $v1 = 'kauã';
    public $num1 = 1;
    public $num2 = 2;
    public $num3 = 0;
 
    public function somar() {
        $this->num3 = $this->num1 + $this->num2;
        return $this->num3;
    }
 
    public static function get_Nome() {
        return self::$v1;
    }
}
 
$obj = new someno();
 
echo "Resultado da soma: " . $obj->somar() . "<br>";
echo "Nome: " . someno::get_Nome() . "<br>";
 
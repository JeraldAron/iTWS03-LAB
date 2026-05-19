<?php
function sayHello($name, $age)
{
    echo "Hello, my name is $name and I am $age years old.";
}
sayHello('Jerald', 20);


function testing()
{
    $x = 10;
}
echo $x; // This will cause an error because $x is not defined in this scope


//splat operator
function add(...$numbers)
{
    return array_sum($numbers);
}
echo add(1, 2, 3, 4);
echo "<BR>";
//constant,difine is global scope
define('Site_Name', 'CICT');
echo Site_Name;
echo "<BR>";

//constant, const is class scope, ALL CAPS
const TAXRATE = 0.12;
echo TAXRATE;

//function helper
function calculateTax($amount)
{
    return $amount * TAXRATE;
}
echo "<br>";

// arrow function
$calculateTaxArrow = fn($amount) => $amount * TAXRATE;
echo calculateTax(100);

//anonymous function
$anonymousFunction = function ($name) {
    return "Hello, $name!";
};
echo $anonymousFunction('Jerald');
echo "<br>";
//fallback function
function run($greet)
{
    return $greet;
}
run('Hello, World!');
echo "<br>";

//closure function
$kaibigan = 'twistz';
$kumusta = function () use ($kaibigan) {
    return "Kumusta, $kaibigan!";
};
echo $kumusta();

//named function if  u will use it more than once, if not use anonymous function




//arrow function is a shorter syntax for anonymous functions, it is used for simple one-line functions, it automatically inherits variables from the parent scope without needing to use the 'use' keyword, and it cannot contain statements or multiple expressions, only a single expression that is returned implicitly.




class Student
{
    public $name;
    public function greet()
    {
        return "Hello, my name is $this->name.";
    }
}
$studentCICT1 = new Student();
$studentCICT1->name = 'Jerald';

$StudentTCICT2 = new Student();
$StudentTCICT2->name = 'Twistz';

$StudentCICT3 = new Student();
$StudentCICT3->name = 'Zyko';
echo "<br>";
echo $studentCICT1->greet();
echo "<br>";
echo $StudentTCICT2->greet();
echo "<br>";
echo $StudentCICT3->greet();
echo "<br>";

//$this

class Person
{
    public $personName;
    public function __construct($personName)
    {
        $this->personName = $personName;
        echo "object created! . Name: $this->personName";
    }
}
$p1 = new Person('Jerald');
echo "<br>";
$p2 = new Person('Twistz');
echo "<br>";
$p3 = new Person('Zyko');
echo "<br>";

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
    <?php
//     class student{
//         public $stud_num;
//         public $stud_name;
//         function printo(){
//             $num = $this-> stud_num;
//             $name = $this-> stud_name;
//             echo "<h3>$num</h3> <h3>$name</h3>";
//         }
//     }
// if(isset($_POST['send'])){
//   $x = new student();
//   $x -> stud_num = 1;
//   $x -> stud_name = 'fouad';
//   $x -> printo();

// }
// else{
//   echo '   ';
// }
?>
    <!-- <form method="POST">
<input type="submit" value="SEND" name="send"> -->






 <?php
// 10eme practice
// class emp{
//     public static $info = "learn php in oop now";

// }
// $x = new emp();
// echo $x :: $info ;  
// echo emp::$info;

//////////////////////////////////////////////////////////////


//   9eme practice
// class emp{
//     const name = 'fouad';
//     public $name2= 'ali';
// }
// $p = new emp();
// echo $p -> name2;
// echo $p:: name;
// echo emp :: name;

///////////////////////////////////////////////////////////////



// 8eme practice
// class student{
//     function info($name , $age){
//         echo $name . "<br>" . $age ;
//     }
// }
// $x = new student();
// $x -> info('fouad' , 21);

//////////////////////////////////////////////////////////////////



//   7eme practice 
// class student{
//     function __construct($name, $age)
//     {
//         echo $name ."<br>" . $age;
//     }
// }
// $x = new student('fouad' , 20);

/////////////////////////////////////////////////////////////////


// 6eme practice

// class info{
//     function __construct(){
//         echo "hello fouad";
//     }
// }
// $c = new info();

/////////////////////////////////////////////////////////////////


// 5eme practice 
// class info{
//     public $learn = "learn that right now";
//     function le(){
//         echo $this -> learn;
//         echo "<br>";
//         echo "learn Php ";
//     }
// }
// $p = new info();
// // echo $p -> learn;
// echo "<br>";
// $p -> le();

///////////////////////////////////////////////////////////////////

// 4eme practice 
// class info{
//     public $name = "fouad";
//     private $name2 = "ali";
//     protected $name3 = "ahmed";
// }
// $p = new info();
// echo $p -> name;
// echo $p -> name2;
// echo $p -> name3;

//////////////////////////////////////////////////////////////////////

// 3eme practice
// class father{
//     function f_money(){
//         echo "1 million dollars";
//     }
// }
// class son extends father{
//     function s_money(){
//         echo "250k dollars";
//     }
// }
// $f = new father();
// $f -> f_money();
// echo "<br>";
// $s = new son();

// $s -> f_money()

///////////////////////////////////////////////////////////////////////


// 2eme practice

// class student{
//   public $student1 = 'ali';
//   function _stud_name(){
//     $stud = $this -> student1;
//     echo "<h4> $stud <\h4>" ;
//   }
// }
// $s = new student();
// $s -> _stud_name();


// 1er practice
class color{
  public $color = 'red';
}
$__color = new color();
echo $__color -> color;

  ?>
</body>
</html>   
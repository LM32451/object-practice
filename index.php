<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>



</head>


<body>
    <?php 
    
    class Animal{
        protected $name;
        public $type;
        protected $age;
        protected $color;

        function run(){
            echo $this->name . "跑了起來";
        }

        function brak($brak){
            echo $brak . $brak . $brak;
        }

        private function emotion(){
            echo $this->name . "顯得開心";
        }

        function setName($name){
             $this->name=$name;
        }
        function getName(){
            // echo $this->name;
            return $this->name;
        }
    }
    
    $dog=new Animal;
    $dog->type="狗";
    echo $dog->type;

    $dog->setName("小傑");
    echo $dog->getName();

    


    ?>


</body>
</html>
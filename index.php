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
        protected $type;
        protected $age;
        protected $color;

        function run(){
            echo $this->name . "跑了起來";
        }

        function bark($bark){
            echo $bark . $bark . $bark;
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
    
    // $dog=new Animal;
    // $dog->type="狗";
    // echo $dog->type;

    // $dog->setName("小傑");
    // echo $dog->getName();

    // $dog->bark("汪");

    class Dog extends Animal{

    protected $name;
    protected $type="狗";
    protected $age;
    protected $color;
    
    function getType(){
        return $this->type;
        }
        
        function run(){
            return $this->emotion() . "跑了起來";
            }
            
            private function emotion(){
                return $this->name . "顯得開心";
                }
                function bark($bark="嗚"){
                    echo $bark . $bark . $bark;
                    }
        }
                    
                    $dog=new Dog;
                    echo $dog->getType();
                    $dog->bark();
                    echo $dog->run();
                    
                    

    ?>


</body>
</html>
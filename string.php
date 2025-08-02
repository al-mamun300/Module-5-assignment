<?php

$strings = ["Hello", "World", "PHP", "Programming"];

foreach($strings as $string){
    $lower = strtolower($string);   
    $split = str_split($lower);    
    $vowelCount = 0;                     

    foreach($split as $char){
        if($char === 'a' || $char === 'e' || $char === 'i' || $char === 'o' || $char === 'u'){
            $vowelCount++;          
        }
    }

    $reversed = strrev($string); 

    echo "Original String: $string, Vowel Count: $vowelCount, Reversed String: $reversed <br><br>";
}



?>
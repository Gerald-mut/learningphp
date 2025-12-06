<?php 
// strlen returns the length of a string
//echo strlen("hello world");
// str_word_count() function counts the number of words in a string.
//echo str_word_count("hello world");
// strrev() function reverses a string
//echo strrev("hello world");

$myArray = array(2, 5, 1, 4, 3);
sort($myArray);
print date("m/d/y h.i:s<br>", time());
print "Today is ";
print date("j of F Y, \a\\t g.i a", time());

?>
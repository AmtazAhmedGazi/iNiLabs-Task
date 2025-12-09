<?php

function isValid($str) {
    $stack = [];

    foreach (str_split($str) as $ch) {
        if ($ch == '(' || $ch == '{' || $ch == '[') {
            $stack[] = $ch;
        } else {
            if (empty($stack)) return false;

            $top = array_pop($stack);

            if (($ch == ')' && $top != '(') ||
                ($ch == '}' && $top != '{') ||
                ($ch == ']' && $top != '[')) {
                return false;
            }
        }
    }
    return empty($stack);
}


echo isValid("()[]{}") ? "true" : "false";
echo "<br>";
echo isValid("([)]") ? "true" : "false";

?>
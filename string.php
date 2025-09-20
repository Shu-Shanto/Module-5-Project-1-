<?php
$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];

foreach ($strings as $str) {
    // consonant count বের করা (vowels বাদ দিয়ে)
    $consonantCount = preg_match_all('/[bcdfghjklmnpqrstvwxyz]/i', $str);

    // uppercase এ convert করা
    $uppercase = strtoupper($str);

    // output print
    echo "<p>Original String: <strong style=\"color:red\"> {$str} </strong>, Consonant Count: <strong style=\"color:red\"> {$consonantCount} </strong>, Uppercase String: <strong style=\"color:red\"> {$uppercase} </strong></p>" . PHP_EOL;
}
?>

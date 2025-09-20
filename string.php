<?php
$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];

foreach ($strings as $str) {
    // Count consonants (all letters except vowels)
    $consonantCount = preg_match_all('/[bcdfghjklmnpqrstvwxyz]/i', $str);

    // Convert to uppercase
    $upperStr = strtoupper($str);

    // Print output
    echo "Original String: $str, Consonant Count: $consonantCount, Uppercase String: $upperStr\n";
}

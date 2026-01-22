<?php

function isPalindrome($text) {
    // Remove accents (e.g., ç → c)
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);

    // Remove non-alphanumeric characters
    $text = preg_replace('/[^a-zA-Z0-9]/', '', $text);

    // Convert to lowercase
    $text = strtolower($text);

    // Compare original text with reversed text
    return $text === strrev($text);
}

// User input
$input = readline("Enter a word, phrase, or number: ");

// Output result
if (isPalindrome($input)) {
    echo "\"{$input}\" is a palindrome.\n";
} else {
    echo "\"{$input}\" is NOT a palindrome.\n";
}

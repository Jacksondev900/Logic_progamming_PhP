# Palindrome Checker (PHP)

## Description
This program checks whether a given word, phrase, or number is a palindrome.
It ignores accents, special characters, spaces, and letter case to ensure
a reliable comparison.

## Logic Overview
1. Accents are removed using the `iconv` function.
2. Only alphanumeric characters are kept using `preg_replace`.
3. All characters are converted to lowercase.
4. The processed string is compared with its reversed version using `strrev`.

## Challenges Faced
One of the main challenges in this project was executing a PHP script outside
a traditional web environment.

Although PHP is commonly used together with HTML and executed through a web
server, this project was designed to run in a CLI (Command Line Interface)
environment. This required proper configuration of the PHP runtime and testing
the script directly via the system terminal.

The script uses `readline()` for user input, which may not be available in some
restricted environments or online interpreters.

For a better development and debugging experience, using an integrated IDE
such as PhpStorm is recommended, as it provides native support for PHP CLI
execution, syntax validation, and error handling.

## Execution
Run the script using the terminal:

```bash
php palindrome.php

# Prime Number Checker (PHP)

## Description
This program checks whether a given number is a prime number.
A prime number is defined as a natural number greater than 1 that has
exactly two distinct positive divisors: 1 and itself.

## Logic Overview
1. The program receives a number from user input via the terminal.
2. It validates if the input is a positive integer greater than 1.
3. A loop checks for divisors from 2 up to the square root of the number.
4. If any divisor is found, the number is not prime.
5. If no divisors are found, the number is classified as prime.

This approach avoids unnecessary iterations and improves performance
for larger numbers.

## Challenges Faced
The main challenge in this project was running a PHP script in a
Command Line Interface (CLI) environment instead of a web server.

Since PHP is commonly associated with web development, executing
standalone scripts requires proper configuration of the PHP runtime
and terminal access.

The script relies on terminal-based user input, which means:
- It must be executed using the PHP CLI.
- Online interpreters or restricted environments may not support it.
- Some mobile IDEs may behave inconsistently with user input.

For better development and testing, an IDE such as PhpStorm is recommended,
as it provides native PHP CLI execution, debugging tools, and error feedback.

## Execution
Run the script directly from the terminal:

```bash
php prime_numbers.php

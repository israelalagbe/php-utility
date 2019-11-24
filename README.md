# php-utility

A simple utility library for PHP strings and arrays.

## Installation

Clone the repository and include the Composer autoloader:

```php
require 'vendor/autoload.php';
```

## Usage

### Strings

```php
use PhpUtility\Str;

Str::length('hello');                  // 5
Str::countWords('the quick brown fox'); // 4
Str::countOccurrences('banana', 'an'); // 2
Str::find('banana', 'nan');            // 2 (=== false when absent)
Str::replace('banana', 'a', 'o');      // "bonono"
Str::translate('abcd', 'ac', 'bd');    // "bbdd"
Str::substring('banana', 1, 3);        // "ana"
Str::upper('banana');                  // "BANANA"
Str::firstUpper('banana');             // "Banana"
Str::wordsUpper('new york city');      // "New York City"
Str::wrap('a very long line...', 10);  // wrapped at 10 columns
Str::trim('  padded  ');               // "padded"
```

### Arrays

```php
use PhpUtility\Arr;

$fruits = ['apple', 'banana', 'cherry'];

Arr::length($fruits);              // 3
Arr::find($fruits, 'banana');      // 1 (=== false when absent)
Arr::contains($fruits, 'cherry');  // true
Arr::first($fruits);               // "apple"
Arr::last($fruits);                // "cherry"

Arr::push($fruits, 'date');        // append
Arr::pop($fruits);                 // remove and return last
Arr::insertAt($fruits, 'mango', 1);
Arr::removeAt($fruits, 0);

Arr::sort($fruits);
Arr::reverseSort($fruits);
Arr::sortByKey($fruits);

Arr::fromString('a+b+c', '+');       // ["a", "b", "c"]
Arr::toString(['a', 'b', 'c'], '+'); // "a+b+c"
Arr::slice($fruits, 1, 2);
Arr::merge($fruits, ['elderberry']);
```

## Requirements

PHP 7.1 or newer.

## License

MIT

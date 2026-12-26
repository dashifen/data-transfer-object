# Data Transfer Object

A data transfer object (DTO) is an object that takes information from one place 
and moves it to another.  Frequently, I use these to avoid having to pass 
arrays around because my IDE (and many others) can provide code hinting for 
objects but may struggle to do so for arrays.

## Installation

`composer require dashifen/data-transfer-object`

## Usage

There are two ways to implement these capabilities:

1. `use` the `DataTransferTrait` directly.
2. extend the `AbstractDTO` object.

### Which One Should I Use?

The `AbstractDTO` object uses the trait and implements the `Serializable`,  `JsonSerializable`, and `IteratorAggregate` interfaces.  This allows you to `serialize`, `unserialize`, and `json_encode` these objects as well as use them within `foreach` loops.  If you don't need these behaviors, you can just `use` the trait.  

I tend to extend the object, but that's mostly so that I don't forget to do so at some point when it matters.

## Opinions

These objects work best, in my opinion, with property promotion:

```php
class Person
{
  public function __construct(
    public  string $name,
    public  string $email,
    public ?string $usaPhone = null,
  ) {}
}
```

Even better: use asymmetric visibility to allow public read access but 
protected writes:

```php
class Person
{
  public function __construct(
    protected(set)  string $name,
    protected(set)  string $email,
    protected(set) ?string $usaPhone = null,
  ) {}
}
```
In this way, you can feel more confident that passing these data from scope to
scope within your code won't alter them by side effect.  You can also use 
property hooks:

```php
class Person
{
  public function __construct(
    protected(set)  string $name,
    protected(set)  string $email {
      set => !filter_var($value, FILTER_VALIDATE_EMAIL)
        ? throw Exception("Invalid email address: $value")
        : $value;
      }
    },
    
    protected(set) ?string $usaPhone = null {
      set {
        $digits = preg_replace('/\D/', '', $value);
        if (strlen($digits) === 11 && str_starts_with($digits, 1)) {
          
          // USA phone numbers are 10 digits long.  if this one is 11 and the
          // first digit is a 1, we're going to assume it's the country code
          // and remove it.  this is helpful, too, when unserializing this 
          // object's data because the getter below adds that code.
          
          $digits = substr($digits, 1);
        }
        
        $this->usaPhone = $digits;
      }
      
      get => vsprintf('+1 (%s) %s-%s', [
        substr($this->usaPhone, 0, 3),
        substr($this->usaPhone, 3, 3),
        substr($this->usaPhone, 6)
      ]);
    }
  ) {}
}
```
## Required Properties

If your object has required properties, make sure they don't have a default value when defining your constructor.  In the examples above, the name and email properties would be required, while the USA phone number is optional because only it has a default value.

This allows PHP to "double-check" that you've provided all the necessary data to the object both when using the `new` keyword and the trait's `fromArray` method.  Direct instantiation with the `new` keyword would produce an `ArgumentCountError`.  In the `fromArray` method I've caught that error and re-emitted a `DTOException` instead with more information.

## Repositories

These are the successors to my so-called [repository](https://github.com/dashifen/repository) object.  With the release of 8.4 and both property hooks and asymmetric property visibility, the work that my repository objects were doing is unnecessary.  And, while the DTO trait/object still rely on some reflection, it's far less than the deprecated repository objects did.

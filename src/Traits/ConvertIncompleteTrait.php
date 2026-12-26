<?php

namespace Dashifen\DTO\Traits;

use __PHP_Incomplete_Class;

trait ConvertIncompleteTrait
{
  /**
   * Changes made to an object can result in PHP getting confused and producing
   * a __PHP_Incomplete_Class, especially when an object's name changes.  given
   * such an object, this method returns the array of its data that can be used
   * to hydrate a new object.
   *
   * @param __PHP_Incomplete_Class $object
   *
   * @return array
   */
  private function convertToArray(__PHP_Incomplete_Class $object): array
  {
    // this call starts our recursion.  we pass the entire object into the
    // next method, which will break it up into individual field/value pairs
    // (functionally, the property names and values for the original class)
    // and convert it all into an array.
    
    return $this->clean($object);
  }
  
  /**
   * Cleans an incomplete class object, and parts thereof, recursively.
   *
   * @param mixed $item
   *
   * @return mixed
   */
  private function clean(mixed $item): mixed
  {
    // first:  if $item is neither an object nor an array, it's already clean.
    // therefore, we just return early.  then, we'll cast objects as arrays so
    // that we can focus on one data type during our subsequent cleaning.
    
    if (!is_object($item) && !is_array($item)) {
      return $item;
    }
    
    if (is_object($item)) {
      $item = (array) $item;
    }
    
    // here's where the work happens.  we loop over properties (of the original
    // object) and their values.  inaccessible properties get flagged by nulls
    // so we remove them first.  since they're inaccessible, it may be that the
    // object we want to hydrate won't use them, but that's okay
    
    $result = [];
    foreach ($item as $property => $value) {
      $property = preg_replace('/^\x00.*?\x00/', '', (string) $property);
      if (!str_starts_with($property, '__')) {
        
        // the incomplete class object has at least one property that will
        // begin with two underscores: __PHP_Incomplete_Class_Name.  this
        // if-block skips it and any other properties with those starting
        // characters, e.g. my old Repository object's __properties array.
        
        $result[$property] = $this->clean($value);
      }
    }
    
    return $result;
  }
}

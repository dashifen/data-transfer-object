<?php

namespace Dashifen\DTO\Traits;

use __PHP_Incomplete_Class;

/**
 * Convert Incomplete (Object) Trait
 *
 * Changes to an object's name, namespace, etc. can sometimes result in the
 * production of a __PHP_Incomplete_Class.  In those cases, using this trait
 * provides the means of converting such a class into an array of its data
 * which can hopefully be used to hydrate a new object.
 */
trait ConvertIncompleteTrait
{
  /**
   * Receives an incomplete class and converts it to an array recursively using
   * the clean method below.  We could call clean to begin recursion, but this
   * method's parameter type hint will ensure that we are starting with an
   * incomplete class.  The no-inspection declaration suppresses a PhpStorm
   * warning because this private method appears unused.
   *
   * @param __PHP_Incomplete_Class $object
   *
   * @return array
   * @noinspection PhpUnusedPrivateMethodInspection
   */
  private function convertToArray(__PHP_Incomplete_Class $object): array
  {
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
    // if $item is neither an object nor an array, it's already clean, and we
    // return early.  then, we'll cast objects as arrays so that we can focus
    // on one data type during our subsequent cleaning.
    
    if (!is_object($item) && !is_array($item)) {
      return $item;
    }
    
    if (is_object($item)) {
      $item = (array) $item;
    }
    
    // here's where the work happens.  we loop over properties (of the original
    // object) and their values.  inaccessible properties get flagged by nulls
    // so we remove them first.
    
    $result = [];
    foreach ($item as $property => $value) {
      $property = preg_replace('/^\x00.*?\x00/', '', (string) $property);
      
      // the keepProperty method defined below allows us to fine-tune the final
      // cleaned array by only keeping data we want.  by default, it'll keep
      // everything except properties starting with two underscores which skips
      // the __PHP_Incomplete_Class_Name, for example.
      
      if ($this->keepProperty($property)) {
        $result[$property] = $this->clean($value);
      }
    }
    
    return $result;
  }
  
  /**
   * Returns true if this $property should become a part of our converted,
   * cleaned array.  By default, we return true unless $property begins with
   * two underscores (to skip the __PHP_Incomplete_Class_Name), but we can
   * override this elsewhere for more specificity.
   *
   * @param string $property
   *
   * @return bool
   */
  private function keepProperty(string $property): bool
  {
    return !str_starts_with($property, '__');
  }
}

<?php

namespace Dashifen\DTO;

use Traversable;
use ArrayIterator;
use JsonSerializable;
use IteratorAggregate;
use Dashifen\DTO\Traits\DataTransferTrait;

/**
 * Abstract Data Transfer Object (DTO)
 *
 * This object uses the DataTransferTrait and implements some useful core PHP
 * interfaces so it can interact with the rest of your ecosystem.  If your
 * object doesn't need these capabilities, you can use the trait directly.
 */
abstract class AbstractDTO implements JsonSerializable, IteratorAggregate
{
  use DataTransferTrait;
  
  /**
   * Uses toArray, defined in the data transfer trait, to produce an array of
   * initialized properties for this object used when it is passed through
   * serialize().
   *
   * @return array
   */
  public function __serialize(): array
  {
    return $this->toArray();
  }
  
  /**
   * Receives an array of data and hydrates our object.
   *
   * @param array $data
   *
   * @return void
   * @throws DTOException
   */
  public function __unserialize(array $data): void
  {
    // we could just loop over $data as property/value pairs, but we want to
    // perform the error checking routines within the data transfer trait's
    // fromArray method which returns an extension of this object.  then we can
    // loop over its properties to set ours.  and, we know we can perform that
    // loop because of the getIterator method below.
    
    foreach (static::fromArray($data) as $property => $value) {
      $this->$property = $value;
    }
  }
  
  /**
   * Uses toArray, defined in the data transfer trait, to produce an array of
   * initialized properties for this object used when it is passed through
   * json_encode().
   *
   * @return array
   */
  public function jsonSerialize(): array
  {
    return $this->toArray();
  }
  
  /**
   * Returns an iterator allowing this object to be used in a foreach loop.
   * We chose an iterator over a generator because the heavy computational lift
   * is the reflective work in toArray not the memory used for the iterator,
   * especially since these objects tend to encapsulate relatively small
   * datasets.
   *
   * @return Traversable
   */
  public function getIterator(): Traversable
  {
    return new ArrayIterator($this->toArray());
  }
}

<?php namespace x\tag\hook;

use Hook;
use function _top;
use function is_object, is_string;

function tag__is__current($value) {
    if (null !== $value) {
        return $value;
    }
    $current = _top('tag');
    $name = $this->name();
    if (is_string($name) && is_object($current)) {
        return $name === $current->name();
    }
    return false;
}

Hook::set('tag.is.current', tag__is__current(...), 2);
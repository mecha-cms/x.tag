<?php

Hook::set('tag.is.current', function ($value) {
    if (null !== $value) {
        return $value;
    }
    $current = _top('tag');
    $name = $this->name();
    if (is_string($name) && is_object($current)) {
        return $name === $current->name();
    }
    return false;
}, 2);
<?php namespace x\page;

use Page, Tags;
use const D, LOT;
use function _exist, x\page\x, x\tag\seek\name;
use function dirname, is_int, is_string;

function __tags() {
    if (!$path = $this->path) {
        return null;
    }
    if (!$tags = $this->offsetGet('tags')) {
        return null;
    }
    $lot = [];
    $parent = _exist(dirname($path) . '.{' . ($x = x()) . '}', 1) ?: null;
    foreach ((array) $tags as $tag) {
        // Get tag name by ID
        if (is_int($tag)) {
            $tag = name($tag);
        }
        // Get tag path by name
        if (is_string($tag) && ($path = _exist(LOT . D . 'tag' . D . '{#,}' . $tag . '.{' . $x . '}', 1))) {
            $lot[$tag] = [
                'parent' => $parent,
                'path' => $path
            ];
        }
    }
    return new Tags($lot);
}

Page::_('tags', __tags(...));
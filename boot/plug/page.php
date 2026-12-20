<?php

Page::_('tags', function () {
    if (!$path = $this->path) {
        return null;
    }
    if (!$tags = $this->offsetGet('tags')) {
        return null;
    }
    $lot = [];
    $parent = _exist(dirname($path) . '.{' . ($x = x\page\x()) . '}', 1) ?: null;
    foreach ((array) $tags as $tag) {
        // Get tag name by ID
        if (is_int($tag)) {
            $tag = x\tag\seek\name($tag);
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
});
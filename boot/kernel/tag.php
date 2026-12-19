<?php

class Tag extends Page {

    public function route(...$lot) {
        if (0 !== strpos($this->path ?? D, LOT . D . 'tag' . D)) {
            return parent::route(...$lot);
        }
        if (!is_string($name = $this->name())) {
            return null;
        }
        $parent = $this->parent();
        $s = '/' . implode('/', _map([trim(state('x.tag.sub') ?? 'tag', '/'), $name], fn ($v) => rawurlencode($v)));
        return ($parent ? $parent->route() : "") . $s . ($parent ? '/1' : "");
    }

}
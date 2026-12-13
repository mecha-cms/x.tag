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
        $s = '/' . trim(strtr((state('x.tag.sub') ?? 'tag') . '/' . $name . ($parent ? '/1' : ""), D, '/'), '/');
        return ($parent ? $parent->route() : "") . strtr(rawurlencode($s), ['%2F' => '/']);
    }

}
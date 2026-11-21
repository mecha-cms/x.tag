<?php

class Tag extends Page {

    public function route(...$lot) {
        if (0 === strpos($this->path ?? D, LOT . D . 'tag' . D)) {
            if (!is_string($name = $this->name())) {
                return null;
            }
            extract(lot(), EXTR_SKIP);
            $parent = $this->parent;
            $r = trim($state->x->tag->sub ?? 'tag', '/') . '/' . $name . ($parent ? '/1' : "");
            return ($parent ? $parent->route : "") . '/' . strtr(rawurlencode($r), ['%2F' => '/']);
        }
        return parent::route(...$lot);
    }

}
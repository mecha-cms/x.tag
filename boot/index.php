<?php

namespace {
    function tag(...$lot) {
        return new Tag(...$lot);
    }
    function tags(...$lot) {
        return new Tags(...$lot);
    }
}

namespace x\tag\seek {
    use From;
    use const D, LOT, PATH;
    use const GLOB_BRACE, GLOB_NOSORT, PATHINFO_FILENAME;
    use function _exist, _path, x\page\x;
    use function array_key_exists, dirname, file_get_contents, fgets, filesize, fopen, glob, is_file, is_int, is_numeric, is_string, pathinfo, strpos, substr, trim;
    function id(string $path) {
        static $c = [];
        if (array_key_exists($path, $c)) {
            return $c[$path];
        }
        $name = pathinfo($path, PATHINFO_FILENAME);
        $x = x();
        if (0 === strpos($path, PATH . D) && is_file($path)) {
            if ($f = _exist(dirname($path) . D . '{#,}' . $name . D . '+' . D . 'id.{' . $x . '}', 1)) {
                if (0 === filesize($f)) {
                    return ($c[$path] = null);
                }
                $id = trim((string) fgets(fopen($f, 'r')));
                return ($c[$path] = is_numeric($id) ? (int) $id : ("" !== $id ? $id : null));
            }
            if (0 === filesize($f)) {
                return ($c[$path] = null);
            }
            if (is_int($id = From::page(file_get_contents($f))->id ?? false) || is_string($id) && "" !== $id) {
                return ($c[$path] = $id);
            }
            return ($c[$path] = null);
        }
        $folder = LOT . D . 'tag' . D . '{#,}' . $name;
        if ($f = _exist($folder . D . '+' . D . 'id.{' . $x . '}', 1)) {
            if (0 === filesize($f)) {
                return null;
            }
            $id = trim((string) fgets(fopen($f, 'r')));
            return ($c[$path] = is_numeric($id) ? (int) $id : ("" !== $id ? $id : null));
        }
        if ($f = _exist($folder . '.{' . $x . '}', 1)) {
            if (0 === filesize($f)) {
                return ($c[$path] = null);
            }
            if (is_int($id = From::page(file_get_contents($f))->id ?? false) || is_string($id) && "" !== $id) {
                return ($c[$path] = $id);
            }
        }
        return ($c[$path] = null);
    }
    function name(int $id) {
        if (is_string($path = _path($id))) {
            $name = pathinfo($path, PATHINFO_FILENAME);
            if ('~' === ($name[0] ?? 0)) {
                return null;
            }
            return '#' === ($name[0] ?? 0) ? substr($name, 1) : $name;
        }
        return null;
    }
    function path(int $id) {
        static $c = [];
        if (array_key_exists($id, $c)) {
            return $c[$id];
        }
        $folder = LOT . D . 'tag' . D . '*';
        $x = x();
        foreach (glob($folder . D . '+' . D . 'id.{' . $x . '}', GLOB_BRACE | GLOB_NOSORT) as $f) {
            if (is_file($f) && filesize($f) && $id === (int) trim((string) fgets(fopen($f, 'r')))) {
                return ($c[$id] = _exist(dirname($f, 2) . '.{' . $x . '}', 1));
            }
        }
        foreach (glob($folder . '.{' . $x . '}', GLOB_BRACE | GLOB_NOSORT) as $f) {
            if (is_file($f) && filesize($f) && $id === (From::page(file_get_contents($f))->id ?? false)) {
                return ($c[$id] = $f);
            }
        }
        return ($c[$id] = null);
    }
}
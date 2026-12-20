<?php

namespace {
    // Initialize layout variable(s)
    _top('tag', new Tag);
}

namespace x\tag {
    use function x\page\part, x\page\x;
    use const EXTR_SKIP;
    use function array_pop, array_replace, array_values, explode, extract, implode, is_int, is_string, rawurldecode, strlen, strpos, substr, trim;
    use const D, LOT;
    use function _lot, i, q;
    use Hook, Page, Pages, Pager, State, Tag, Tags;
    function route__page($content, $path, $query, $hash) {
        if (null !== $content) {
            return $content;
        }
        if ($part = part($path = trim($path ?? "", '/'))) {
            $path = substr($path, 0, -strlen('/' . $part));
        }
        extract(_top(), EXTR_SKIP);
        $sub = trim($state->x->tag->sub ?? 'tag', '/');
        // For `/tag/:part`, `/tag/:name`, and `/tag/:name/:part`
        if (0 === strpos($path . '/', $sub . '/')) {
            return Hook::hit('route.tag', [$content, $part ? '/' . $part : null, $query, $hash]);
        }
        if ($part && $path) {
            $a = explode('/', $path);
            // For `/…/tag/:part`
            if ($sub === ($v = array_pop($a))) {
                return Hook::hit('route.tag', [$content, ($a ? '/' . implode('/', $a) : "") . '/' . $part, $query, $hash]);
            }
            // For `/…/tag/:name/:part`
            if ($sub === array_pop($a) && _exist(LOT . D . 'tag' . D . '{!,#,}' . rawurldecode($v) . '.{' . x() . '}', 1)) {
                return Hook::hit('route.tag', [$content, ($a ? '/' . implode('/', $a) : "") . '/' . $part, $query, $hash]);
            }
        }
        return $content;
    }
    function route__tag($content, $path, $query, $hash) {
        if (null !== $content) {
            return $content;
        }
        extract(_top(), EXTR_SKIP);
        if ($part = part($path = trim($path ?? "", '/'))) {
            $path = substr($path, 0, -strlen('/' . $part));
        }
        $at = ($part ?? 0) - 1;
        $sub = trim($state->x->tag->sub ?? 'tag', '/');
        $x = x();
        // For `/…/tag/:part`, and `/…/tag/:name/:part`
        if ($at >= 0 && $path) {
            if ($file = _exist(LOT . D . 'page' . D . rawurldecode($path) . '.{' . $x . '}', 1)) {
                _top('page', $page = new Page($file));
                // For `/…/tag/:name/:part`
                if ($name = $state->q('tag.name')) {
                    $chunk = $tag->chunk ?? $page->chunk ?? 5;
                    $id = seek\id($name);
                    $sort = array_replace([1, 'path'], (array) ($tag->sort ?? []), (array) ($page->sort ?? []));
                    $pages = $page->children($x, true)->is(function ($v) use ($id, $name) {
                        if (!$tags = $v->offsetGet('tags')) {
                            return false;
                        }
                        foreach ($tags as $tag) {
                            if ($id === $tag || $name === $tag) {
                                return true;
                            }
                        }
                        return false;
                    })->sort($sort);
                    _top('t')[] = $page->title;
                    _top('t')[] = i('Tag');
                    _top('t')[] = $tag->title;
                    if ($at > 0) {
                        _top('t')[] = i('Page %d', [$part]);
                    }
                    $pager = Pager::from($pages);
                    $pager->path = $path . '/' . $sub . '/' . $name;
                    _top('pager', $pager = $pager->chunk($chunk, $at));
                    _top('pages', $pages = $pages->chunk($chunk, $at));
                    if (0 === ($count = q($pages))) {
                        _top('t')[] = i('Error');
                    }
                    State::set([
                        'has' => [
                            'next' => !!$pager->next,
                            'parent' => !!$page->parent,
                            'prev' => !!$pager->prev
                        ],
                        'is' => ['error' => 0 === $count ? 404 : false],
                        'with' => ['pages' => $count > 0]
                    ]);
                    return 0 === $count ? 404 : 200;
                }
                // For `/…/tag/:part`
                $chunk = $state->x->tag->page->chunk ?? $page->chunk ?? 5;
                $sort = array_replace([1, 'path'], (array) ($state->x->tag->lot->sort ?? []), (array) ($page->sort ?? []));
                $tags = [];
                if ($pages = $page->children($x, true)) {
                    foreach ($pages as $v) {
                        if (!$k = $v->offsetGet('tags')) {
                            continue;
                        }
                        foreach ((array) $k as $kk) {
                            // Get tag name by ID
                            if (is_int($kk)) {
                                $kk = seek\name($kk);
                            }
                            // Get tag path by name
                            if (is_string($kk) && ($f = _exist(LOT . D . 'tag' . D . '{!,#,}' . $kk . '.{' . $x . '}', 1))) {
                                $tags[$kk] = [
                                    'parent' => $page->path,
                                    'path' => $f
                                ];
                            }
                        }
                    }
                }
                $tags = Tags::from(array_values($tags))->sort($sort);
                _top('t')[] = $page->title;
                _top('t')[] = i('Tags');
                if ($at > 0) {
                    _top('t')[] = i('Page %d', [$part]);
                }
                $pager = Pager::from($tags);
                $pager->path = $path . '/' . $sub;
                _top('pager', $pager = $pager->chunk($chunk, $at));
                _top('pages', $tags = $tags->chunk($chunk, $at));
                if (0 === ($count = q($tags))) {
                    _top('t')[] = i('Error');
                }
                State::set([
                    'has' => [
                        'next' => !!$pager->next,
                        'parent' => !!$page->parent,
                        'prev' => !!$pager->prev
                    ],
                    'is' => ['error' => 0 === $count ? 404 : false],
                    'with' => ['tags' => $count > 0]
                ]);
                return 0 === $count ? 404 : 200;
            }
            return $content;
        }
        // For `/tag/:name`, and `/tag/:name/:part`
        if ($name = $state->q('tag.name')) {
            _top('page', $tag);
            if ($file = _exist(LOT . D . 'tag' . D . '{!,#,}' . $name . '.{' . $x . '}', 1)) {
                $chunk = $tag->chunk ?? 5;
                $id = seek\id($name);
                $sort = array_replace([1, 'path'], (array) ($tag->sort ?? []));
                $pages = Pages::from(LOT . D . 'page' . rawurldecode("" !== $path ? D . $path : ""), $x, true)->is(function ($v) use ($id, $name) {
                    if (!$tags = $v->offsetGet('tags')) {
                        return false;
                    }
                    foreach ($tags as $tag) {
                        if ($id === $tag || $name === $tag) {
                            return true;
                        }
                    }
                    return false;
                })->sort($sort);
                // For `/tag/:name`
                if ($at < 0) {
                    _top('t')[] = i('Tag');
                    _top('t')[] = $tag->title;
                    State::set('has.pages', q($pages) > 0);
                    return 200;
                }
                // For `/tag/:name/:part`
                _top('t')[] = i('Tag');
                _top('t')[] = $tag->title;
                if ($at > 0) {
                    _top('t')[] = i('Page %d', [$part]);
                }
                $pager = Pager::from($pages);
                $pager->path = $path . '/' . $sub . '/' . $name;
                _top('pager', $pager = $pager->chunk($chunk, $at));
                _top('pages', $pages = $pages->chunk($chunk, $at));
                if (0 === ($count = q($pages))) {
                    _top('t')[] = i('Error');
                }
                State::set([
                    'has' => [
                        'next' => !!$pager->next,
                        'parent' => !!$page->parent,
                        'prev' => !!$pager->prev
                    ],
                    'is' => ['error' => 0 === $count ? 404 : false],
                    'with' => ['pages' => $count > 0]
                ]);
                return 0 === $count ? 404 : 200;
            }
            return $content;
        }
        $chunk = $state->x->tag->lot->chunk ?? 5;
        $deep = $state->x->tag->lot->deep ?? 0;
        $sort = array_replace([1, 'path'], (array) ($state->x->tag->lot->sort ?? []));
        // For `/tag/:part`
        $pages = Tags::from(LOT . D . 'tag', $x)->sort($sort);
        $pager = Pager::from($pages);
        $pager->hash = $hash;
        $pager->path = $sub;
        $pager->query = $query;
        _top('page', $page = new Page([
            'description' => i('List of %s.', 'tags'),
            'exist' => true,
            'title' => i('Tags'),
            'type' => 'HTML'
        ]));
        _top('pager', $pager = $pager->chunk($chunk, $at));
        _top('pages', $pages = $pages->chunk($chunk, $at));
        _top('t')[] = $page->title;
        if (0 === ($count = q($pages))) {
            _top('t')[] = i('Error');
        }
        State::set([
            'has' => [
                'next' => !!$pager->next,
                'parent' => !!$page->parent,
                'prev' => !!$pager->prev
            ],
            'is' => ['error' => 0 === $count ? 404 : false],
            'with' => ['tags' => $count > 0]
        ]);
        return 0 === $count ? 404 : 200;
    }
    if ($part = part($path = trim($link->path ?? "", '/'))) {
        $path = substr($path, 0, -strlen('/' . $part));
    }
    $at = ($part ?? 0) - 1;
    $sub = trim($state->x->tag->sub ?? 'tag', '/');
    $x = x();
    if (!_exist(LOT . D . 'page' . D . $path . '.{' . $x . '}', 1)) {
        // For `/tag/…`
        if (0 === strpos($path . '/', $sub . '/')) {
            Hook::set('route.page', route__page(...), 90);
            Hook::set('route.tag', route__tag(...), 100);
            State::set([
                'is' => [
                    'tag' => $at < 0 && $path !== $sub,
                    'tags' => $at >= 0
                ]
            ]);
            // For `/tag/:name/…`
            if ("" !== ($v = substr($path, strlen($sub) + 1))) {
                if ($file = _exist(LOT . D . 'tag' . D . '{!,#,}' . rawurldecode($v) . '.{' . $x . '}', 1)) {
                    _top('tag', $tag = new Tag($file));
                }
                // A tag does not need to exist in order to declare route query data. Given the subjective nature of
                // this method, it is up to the developer of the extension to keep track of the data for later use. It
                // can then be used across the route since Mecha lacks a native mechanism to collect route information.
                State::set([
                    'q' => [
                        'tag' => [
                            'name' => rawurldecode($v),
                            'part' => $at >= 0 ? $part : null
                        ]
                    ]
                ]);
            }
        } else {
            $a = explode('/', $path);
            $v = array_pop($a);
            // For `/…/tag/:part`
            if ($a && $at >= 0 && $v === $sub) {
                if (_exist(LOT . D . 'page' . D . rawurldecode(implode(D, $a)) . '.{' . $x . '}', 1)) {
                    Hook::set('route.page', route__page(...), 90);
                    Hook::set('route.tag', route__tag(...), 100);
                }
                State::set([
                    'is' => [
                        'tag' => false,
                        'tags' => true
                    ]
                ]);
            } else {
                $r = array_pop($a);
                // For `/…/tag/:name/:part`
                if ($a && $at >= 0 && $r === $sub) {
                    if ($file = _exist(LOT . D . 'tag' . D . '{!,#,}' . rawurldecode($v) . '.{' . $x . '}', 1)) {
                        _top('tag', new Tag($file, [
                            'parent' => _exist(LOT . D . 'page' . D . rawurldecode(implode(D, $a)) . '.{' . $x . '}', 1) ?: null
                        ]));
                    }
                    Hook::set('route.page', route__page(...), 90);
                    Hook::set('route.tag', route__tag(...), 100);
                    State::set([
                        'is' => [
                            'tag' => false,
                            'tags' => true
                        ],
                        'q' => [
                            'tag' => [
                                'name' => $v,
                                'part' => $part
                            ]
                        ]
                    ]);
                }
            }
        }
    }
}
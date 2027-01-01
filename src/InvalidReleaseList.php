<?php

declare(strict_types=1);

/**
 * Copyright (c) 2024-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/keep-a-changelog
 */

namespace Ergebnis\KeepAChangelog;

final class InvalidReleaseList extends \InvalidArgumentException
{
    public static function withDuplicateTags(Tag ...$tags): self
    {
        return new self(\sprintf(
            'Release list contains more than one release with tag(s) "%s".',
            \implode('", "', \array_map(static function (Tag $tag): string {
                return $tag->toString();
            }, $tags)),
        ));
    }
}

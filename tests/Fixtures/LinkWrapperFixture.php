<?php

declare(strict_types=1);

namespace WickedByte\LinkTortilla\Tests\Fixtures;

use Psr\Link\LinkInterface;
use WickedByte\LinkTortilla\LinkWrapper;

class LinkWrapperFixture implements LinkInterface
{
    use LinkWrapper;

    public function __construct(LinkInterface $link)
    {
        $this->setWrapped($link);
    }
}

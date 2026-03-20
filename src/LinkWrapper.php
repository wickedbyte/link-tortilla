<?php

declare(strict_types=1);

namespace WickedByte\LinkTortilla;

use Psr\Link\LinkInterface;

trait LinkWrapper
{
    private LinkInterface|null $wrapped = null;

    protected function setWrapped(LinkInterface $link): void
    {
        $this->wrapped = $link;
    }

    public function getHref(): string
    {
        return ($this->wrapped ?? throw new \UnexpectedValueException('must set wrapped link first'))->getHref();
    }

    public function isTemplated(): bool
    {
        return ($this->wrapped ?? throw new \UnexpectedValueException('must set wrapped link first'))->isTemplated();
    }

    public function getRels(): array
    {
        return ($this->wrapped ?? throw new \UnexpectedValueException('must set wrapped link first'))->getRels();
    }

    public function getAttributes(): array
    {
        return ($this->wrapped ?? throw new \UnexpectedValueException('must set wrapped link first'))->getAttributes();
    }
}

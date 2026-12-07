<?php

require_once __DIR__ . '/Container.php';

class ContainerBuilder
{
    private array $definitions = [];

    public function addDefinitions(array $definitions): self
    {
        $this->definitions = array_merge($this->definitions, $definitions);
        return $this;
    }

    public function build(): Container
    {
        return new Container($this->definitions);
    }
}

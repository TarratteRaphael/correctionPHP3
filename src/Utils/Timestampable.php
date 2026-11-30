<?php

namespace LaManu\Utils;
trait Timestampable 
{
    private ?\DateTimeImmutable $createdAt = null;
    private ?\DateTimeImmutable $updateAt = null;

    public function setCreatedAt(): self 
    {
        if($this->createdAt === null) {
            $this->createdAt = new \DateTimeImmutable();
        }
        return $this;
    }

    public function setUpdatedAt(): self 
    {
        $this->updateAt = new \DateTimeImmutable();
        return $this;
    }
}
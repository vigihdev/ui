<?php

declare(strict_types=1);

namespace Vigihdev\Ui\Contracts;

interface Renderable
{
    /**
     * Memastikan setiap komponen memiliki method render yang mengembalikan string HTML.
     */
    public function render(): string;

    /**
     * Magic method agar object bisa langsung di-echo.
     */
    public function __toString(): string;
}

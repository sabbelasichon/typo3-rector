<?php

namespace Psr\Http\Server;

if (interface_exists('Psr\Http\Server\RequestHandlerInterface')) {
    return;
}

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

interface RequestHandlerInterface
{
    public function handle(ServerRequestInterface $request): ResponseInterface;
}

<?php

namespace Psr\Http\Server;

if (interface_exists('Psr\Http\Server\MiddlewareInterface')) {
    return;
}

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

interface MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface;
}

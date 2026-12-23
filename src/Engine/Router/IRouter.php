<?php

declare(strict_types=1);

namespace F16inkin\ORB\Engine\Router;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

interface IRouter
{
    public function dispatch(ServerRequestInterface $request): ResponseInterface;
}
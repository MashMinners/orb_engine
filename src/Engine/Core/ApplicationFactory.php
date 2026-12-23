<?php

declare(strict_types=1);

namespace F16inkin\ORB\Engine\Core;

use F16inkin\ORB\Engine\Application;
use F16inkin\ORB\Engine\Router\IRouter;
use Psr\Container\ContainerInterface;

class ApplicationFactory
{
    public static function create(ContainerInterface $container, IRouter $router) : Application {
        return new Application($container, $router);
    }

}
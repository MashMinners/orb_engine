<?php

declare(strict_types=1);

namespace F16inkin\ORB\Engine\Core;

use F16inkin\ORB\Engine\Router\IRouter;
use F16inkin\ORB\Engine\Router\LeagueRouterDecorator;
use League\Route\Strategy\ApplicationStrategy;
use Psr\Container\ContainerInterface;

class RouterFactory
{
    public static function create(ContainerInterface $container) : IRouter {
        $strategy = (new ApplicationStrategy())->setContainer($container);
        $router = (new LeagueRouterDecorator())->setStrategy($strategy);
        return $router;
    }

}
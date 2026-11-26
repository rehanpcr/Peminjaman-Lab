<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        $db = $app->make('db')->connection();
        if (($db->getDriverName() === 'mysql' && ! str_ends_with($db->getDatabaseName(), '_test'))
            || ($db->getDriverName() === 'sqlite' && $db->getDatabaseName() !== ':memory:')) {
            throw new LogicException('Use a disposable MySQL database ending in _test or in-memory SQLite.');
        }

        return $app;
    }
}

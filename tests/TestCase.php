<?php

namespace Tests;

use App\Support\OptimiseurImage;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        OptimiseurImage::reinitialiserBudget();

        $this->withoutVite();
    }
}

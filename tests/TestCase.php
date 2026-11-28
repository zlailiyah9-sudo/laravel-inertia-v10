<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Menggunakan trait untuk membuat instance aplikasi Laravel pada setiap test.
    use CreatesApplication;
}

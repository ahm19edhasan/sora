<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Image;

class UserTest extends TestCase
{
    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function test_add_image()
    {
        $response = $this->get('post/create');

        $response->assertTrue(200);
    }
}

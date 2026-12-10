<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_invitado_va_a_entrar(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/entrar');
    }
}

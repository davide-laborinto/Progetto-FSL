<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeControllerTest extends WebTestCase
{
    public function testDovrebbeRaggiungereHomePage(): void
    {
        $client = static::createClient(['environment' => 'test']);
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Symfony Product CRUD API');
    }
}

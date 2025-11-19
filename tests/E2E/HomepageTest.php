<?php

namespace App\Tests\E2E;

use Symfony\Component\Panther\PantherTestCase;

class HomepageTest extends PantherTestCase
{
    public function testHomepageLoads(): void
    {
        // Forcer l'utilisation de Chrome au lieu de Firefox
        $client = static::createPantherClient(['browser' => 'chrome']);

        $crawler = $client->request('GET', '/');

        $this->assertPageTitleContains('Welcome to Symfony');
        $this->assertSelectorTextContains('h1', 'Welcome');
    }
}

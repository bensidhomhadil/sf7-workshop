<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeControllerTest extends WebTestCase
{
    public function testHomepage(): void
    {
        $client = static::createClient();       // Crée un client Symfony simulant un navigateur
        $client->request('GET', '/');           // Envoie une requête GET sur la page d’accueil

        // Vérifie que la réponse HTTP est 200
        $this->assertResponseIsSuccessful();

        // Vérifie que le template contient un <h1> avec le texte "Welcome"
        $this->assertSelectorTextContains('h1', 'Welcome');
    }
}

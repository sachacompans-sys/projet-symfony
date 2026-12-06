<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Repository\GameRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class GameControllerTest extends WebTestCase
{
    public function testLegacyRapportIsSuccessful(): void
    {
        $client = static::createClient();
        $client->request('GET', '/legacy/rapport');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1');
    }

    public function testCatalogueIndexIsSuccessful(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalogue');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'Catalogue');
    }

    public function testGameShowDisplaysExistingGame(): void
    {
        $client = static::createClient();

        $game = static::getContainer()->get(GameRepository::class)->findOneBy([]);
        $this->assertNotNull($game, 'Aucun jeu trouvé dans la base _test. Vérifiez vos fixtures.');

        $client->request('GET', '/catalogue/' . $game->getId());

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', mb_strtoupper($game->getName()));
    }

    public function testUnknownGameReturnsHttp404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalogue/999999');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testInvalidGameSubmissionReturnsHttp422(): void
    {
        $client = static::createClient();

        $userRepo = static::getContainer()->get(UserRepository::class);
        $admin = null;
        foreach ($userRepo->findAll() as $user) {
            if (\in_array('ROLE_ADMIN', $user->getRoles(), true)) {
                $admin = $user;
                break;
            }
        }
        $this->assertNotNull($admin, 'Aucun utilisateur ROLE_ADMIN trouvé dans la base _test.');
        $client->loginUser($admin);

        $crawler = $client->request('GET', '/catalogue/nouveau');
        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form();
        $form['game_form[name]'] = '';
        $client->submit($form);

        $this->assertResponseStatusCodeSame(422);
    }
}

<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Category;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CategoryControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    private EntityRepository $categoryRepository;
    private string $path = '/category/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $container = static::getContainer();
        $this->manager = $container->get('doctrine')->getManager();
        $this->categoryRepository = $this->manager->getRepository(Category::class);

        // Nettoie uniquement les catégories de test sans toucher aux fixtures liées à Game
        foreach ($this->categoryRepository->findAll() as $object) {
            if (str_starts_with((string) $object->getName(), 'Catégorie Test')) {
                $this->manager->remove($object);
            }
        }
        $this->manager->flush();

        // Authentifie un compte ROLE_ADMIN (requis par #[IsGranted('ROLE_ADMIN')] sur CategoryController)
        $userRepository = $container->get(UserRepository::class);
        foreach ($userRepository->findAll() as $user) {
            if (\in_array('ROLE_ADMIN', $user->getRoles(), true)) {
                $this->client->loginUser($user);
                break;
            }
        }
    }

    public function testIndex(): void
    {
        $this->client->request('GET', '/category');

        self::assertResponseIsSuccessful();
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseIsSuccessful();
    }

    public function testShow(): void
    {
        $fixture = new Category();
        $fixture->setName('Catégorie Test Show');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseIsSuccessful();
    }

    public function testEdit(): void
    {
        $fixture = new Category();
        $fixture->setName('Catégorie Test Edit');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        self::assertResponseIsSuccessful();
    }

    public function testRemove(): void
    {
        $fixture = new Category();
        $fixture->setName('Catégorie Test Delete');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $crawler = $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $form = $crawler->filter(sprintf('form[action="%s%s"]', $this->path, $fixture->getId()))->form();
        $this->client->submit($form);

        self::assertResponseRedirects('/category');
        self::assertNull($this->categoryRepository->find($fixture->getId()));
    }
}

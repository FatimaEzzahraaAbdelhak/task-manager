<?php

namespace App\Tests\Controller;

use App\Entity\Task;
use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TaskControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
    }

    public function testNew(): void
    {
        $client = static::createClient();
        $client->request('GET', '/new');

        self::assertResponseIsSuccessful();

        $client->submitForm('Create Task', [
            'task[title]' => 'Test Title',
            'task[description]' => 'Test Description',
            'task[priority]' => 'High',
            'task[deadline]' => '2030-12-31',
        ]);

        self::assertResponseRedirects('/');

        $client->followRedirect();
        self::assertSelectorExists('.alert-success');
    }

    public function testEdit(): void
    {
        $client = static::createClient();
        $repository = static::getContainer()->get(TaskRepository::class);
        
        $task = $repository->findOneBy(['title' => 'Test Title']);
        self::assertNotNull($task);

        $client->request('GET', sprintf('/%s/edit', $task->getId()));

        self::assertResponseIsSuccessful();

        $client->submitForm('Update Task', [
            'task[title]' => 'Updated Title',
        ]);

        self::assertResponseRedirects('/');

        $client->followRedirect();
        self::assertSelectorExists('.alert-success');
    }

    public function testDelete(): void
    {
        $client = static::createClient();
        $repository = static::getContainer()->get(TaskRepository::class);
        
        $task = $repository->findOneBy(['title' => 'Updated Title']);
        self::assertNotNull($task);

        $client->request('GET', '/');
        self::assertResponseIsSuccessful();

        $crawler = $client->getCrawler();
        $form = $crawler->filter(sprintf('form[action="/%s"]', $task->getId()))->form();
        
        $client->submit($form);

        self::assertResponseRedirects('/');

        $client->followRedirect();
        self::assertSelectorExists('.alert-success');
    }
}

<?php

declare(strict_types=1);

use App\Core\Container;
use App\Model\MessageManager;
use App\Model\UserManager;
use App\Request\RegisterRequest;
use App\Request\Request;
use App\Request\UpdateAccountRequest;
use App\Service\AuthService;
use App\Service\CsrfTokenManager;
use App\Service\DBManager;
use App\Service\Flash;
use App\Service\ImageUploader;
use App\Service\View;
use App\Validator\Validator;

$container = new Container();

// Seules les classes que l'autowiring ne peut pas deviner ont une recette :
// une valeur texte, une connexion existante ou un réglage particulier.

$container->set(PDO::class, fn () => DBManager::getInstance()->getPDO());

$container->set(View::class, fn (Container $c) => new View(
    $c->get(CsrfTokenManager::class),
    $c->get(AuthService::class),
    $c->get(Flash::class),
    // Le compteur n'interroge la base qu'au moment de l'affichage, et seulement pour un membre connecté.
    fn (int $userId): int => $c->get(MessageManager::class)->countUnreadFor($userId),
    $c->get(Request::class)->query('action', 'home'),
));

$container->set(ImageUploader::class, fn () => new ImageUploader(dirname(__DIR__) . '/public/uploads/books'));

$container->set(RegisterRequest::class, fn (Container $c) => new RegisterRequest(
    new Validator($c->get(UserManager::class)),
    $c->get(CsrfTokenManager::class),
));

$container->set(UpdateAccountRequest::class, fn (Container $c) => new UpdateAccountRequest(
    new Validator($c->get(UserManager::class), $c->get(AuthService::class)->getUserId()),
    $c->get(CsrfTokenManager::class),
));

return $container;

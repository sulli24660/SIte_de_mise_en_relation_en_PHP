<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\View;

final class PageController
{
    public function __construct(private readonly View $view)
    {
    }

    public function privacy(): void
    {
        $this->view->render('pages/privacy');
    }

    public function legal(): void
    {
        $this->view->render('pages/legal');
    }
}

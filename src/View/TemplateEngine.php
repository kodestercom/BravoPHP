<?php

declare(strict_types=1);

namespace BravoPHP\View;

final class TemplateEngine
{
    public function __construct(private readonly View $view)
    {
    }

    public function render(string $template, array $data = []): string
    {
        return $this->view->render($template, $data);
    }
}

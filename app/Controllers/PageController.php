<?php

final class PageController
{
    public function show(): void
    {
        header('Cache-Control: no-cache');
        require __DIR__ . '/../Views/page.php';
    }
}

<?php

require __DIR__ . '/app/Core/Database.php';
require __DIR__ . '/app/Core/Validation.php';
require __DIR__ . '/app/Core/Mail.php';
require __DIR__ . '/app/Models/Account.php';
require __DIR__ . '/app/Models/Store.php';
require __DIR__ . '/app/Controllers/StoreController.php';

(new StoreController())->handle();

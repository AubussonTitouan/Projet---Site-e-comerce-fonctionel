<?php

namespace App\Libraries\Commands;

interface Command {
    public function execute(): void;
    public function undo(): void;
}
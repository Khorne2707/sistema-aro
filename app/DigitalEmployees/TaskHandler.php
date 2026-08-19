<?php

namespace App\DigitalEmployees;

use App\Models\DigitalEmployeeTask;

interface TaskHandler
{
    public function buildPrompt(DigitalEmployeeTask $task): string;

    public function handleResponse(DigitalEmployeeTask $task, string $response): void;
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('greet {name} {--shout}')]
#[Description('Greets a person by name')]
class Greet extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $greeting = "Hello, {$name}!";

        if ($this->option('shout')) {
            $greeting = strtoupper($greeting);
        }

        $this->info($greeting);
    }
}

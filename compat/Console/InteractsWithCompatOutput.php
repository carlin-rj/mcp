<?php

namespace Laravel\Mcp\Compat\Console;

use RuntimeException;

trait InteractsWithCompatOutput
{
    protected function compatInfo(string $message): void
    {
        if (property_exists($this, 'components') && $this->components !== null) {
            $this->components->info($message);

            return;
        }

        $this->info($message);
    }

    protected function compatWarn(string $message): void
    {
        if (property_exists($this, 'components') && $this->components !== null) {
            $this->components->warn($message);

            return;
        }

        $this->warn($message);
    }

    protected function compatError(string $message): void
    {
        if (property_exists($this, 'components') && $this->components !== null) {
            $this->components->error($message);

            return;
        }

        $this->error($message);
    }

    protected function compatAsk(string $question): ?string
    {
        if (property_exists($this, 'components') && $this->components !== null) {
            $answer = $this->components->ask($question);

            return is_string($answer) ? $answer : null;
        }

        $answer = $this->ask($question);

        return is_string($answer) ? $answer : null;
    }

    protected function compatFail(string $message): never
    {
        if (method_exists(get_parent_class($this) ?: '', 'fail')) {
            parent::fail($message);
        }

        throw new RuntimeException($message);
    }
}

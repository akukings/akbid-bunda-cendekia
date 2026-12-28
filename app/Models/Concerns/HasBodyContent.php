<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasBodyContent
{
    /**
     * @return array<int, string>
     */
    public function bodyBlocks(): array
    {
        $blocks = preg_split('/\R{2,}/', trim((string) $this->body)) ?: [];

        return array_values(array_filter(array_map('trim', $blocks)));
    }

    /**
     * @return array<int, string>
     */
    public function bodyPoints(): array
    {
        $points = [];

        foreach (preg_split('/\R/', (string) $this->body) ?: [] as $line) {
            $line = trim($line);

            if (Str::startsWith($line, ['- ', '• ', '* '])) {
                $points[] = trim(Str::substr($line, 2));
            }
        }

        return array_values(array_filter($points));
    }

    /**
     * @return array<int, string>
     */
    public function bodyParagraphs(): array
    {
        $paragraphs = [];

        foreach ($this->bodyBlocks() as $block) {
            $lines = [];

            foreach (preg_split('/\R/', $block) ?: [] as $line) {
                $line = trim($line);

                if (Str::startsWith($line, ['- ', '• ', '* '])) {
                    continue;
                }

                if ($line !== '') {
                    $lines[] = $line;
                }
            }

            if ($lines !== []) {
                $paragraphs[] = implode("\n", $lines);
            }
        }

        return $paragraphs;
    }
}

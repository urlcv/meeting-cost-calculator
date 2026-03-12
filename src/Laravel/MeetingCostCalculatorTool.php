<?php

declare(strict_types=1);

namespace URLCV\MeetingCostCalculator\Laravel;

use App\Tools\Contracts\ToolInterface;

/**
 * Laravel tool adapter for the Meeting Cost Calculator.
 * Frontend-only: all logic runs in the browser via Alpine.js.
 */
class MeetingCostCalculatorTool implements ToolInterface
{
    public function slug(): string
    {
        return 'meeting-cost-calculator';
    }

    public function name(): string
    {
        return 'Meeting cost calculator';
    }

    public function summary(): string
    {
        return 'Enter attendee count, average salary, and duration to see “This meeting cost £X” with an optional breakdown.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Meeting cost calculator

See how much a meeting really costs in a few seconds. Enter how many people are in the meeting, their average salary, and the duration — the tool will estimate **“This meeting cost £X”** and optionally show a breakdown.

### Inputs

- **Attendee count** — number of people in the meeting
- **Average salary per person** — annual salary (by default in GBP, but you can change the currency symbol)
- **Duration** — meeting length in minutes or hours
- **Working weeks per year** — used to convert annual salary into hourly cost (defaults to 48 weeks)

### Output

- A bold headline like **“This meeting cost £420”**
- An optional per-person and per-hour breakdown
- A short summary sentence you can paste into Slack or a slide

### Why it resonates

This follows the same viral pattern as “this meeting could have been an email”. It makes the invisible cost of meetings visible — perfect for remote and hybrid teams who spend their day in Zoom or Teams. Share screenshots, drop the summary into your stand-up, or reality-check the next recurring calendar invite.
MD;
    }

    public function categories(): array
    {
        return ['productivity'];
    }

    public function tags(): array
    {
        return ['meetings', 'cost', 'salary', 'productivity', 'remote-work'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'meeting-cost-calculator::meeting-cost-calculator';
    }

    public function rateLimitPerMinute(): int
    {
        return 30;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 110;
    }
}


# urlcv/meeting-cost-calculator

Estimate how much a meeting really costs based on attendee count, average salary, and duration.

> **Live demo:** [urlcv.com/tools/meeting-cost-calculator](https://urlcv.com/tools/meeting-cost-calculator)  
> This package powers the free Meeting Cost Calculator tool on **[URLCV](https://urlcv.com)** — the recruitment platform that helps agencies present candidates professionally.

---

## What this tool does

The Meeting Cost Calculator turns calendar invites into a concrete number:  
**“This meeting cost £X.”**

You provide:

- **Attendee count** — how many people are in the meeting
- **Average salary per person** — annual salary figure
- **Duration** — in minutes or hours
- **Working weeks per year** — used to derive an hourly rate (defaults to 48)

The tool then estimates:

- Total cost for the meeting
- Per-person cost
- Group “burn rate” per hour
- A Slack-ready one-liner you can paste into chat or slides

All calculations run in the browser via Alpine.js — no server round-trip and no data is stored.

---

## Live tool

Use the hosted version at:

- **[urlcv.com/tools/meeting-cost-calculator](https://urlcv.com/tools/meeting-cost-calculator)**

---

## Installation

```bash
composer require urlcv/meeting-cost-calculator
```

In a Laravel app the service provider is auto-discovered and registers the Blade view used by URLCV.

---

## Inputs & outputs

### Inputs

- `attendees` — integer ≥ 1
- `salary` — annual salary per person
- `duration` — numeric meeting length
- `duration_unit` — `minutes` or `hours`
- `weeks_per_year` — working weeks per year (typical value: 48)

### Outputs (UI)

- Headline: `This meeting cost £X`
- Subtitle with people, duration and salary assumptions
- Optional breakdown showing per-person cost and hourly burn
- Copy-to-clipboard buttons for the headline and a Slack-style summary

The currency symbol is configurable in the UI and defaults to `£`.

---

## About URLCV

[URLCV](https://urlcv.com) is a recruitment platform for agencies. It helps recruiters present candidates professionally with branded shortlists, structured CV parsing, and candidate tracking.

Explore all free tools at **[urlcv.com/tools](https://urlcv.com/tools)**.

---

## License

MIT — use, modify, and integrate freely in your own projects.


# Folio take-home — agent instructions

Cursor project rules for this repo. The app is a small PHP document-sharing tool; product intent and intentional ambiguity are in [README.md](README.md).

## Knowledgebase

All ADRs, glossary, and notes live in [`Knowledgebase/`](Knowledgebase/) (in-repo, not a separate vault).

| Folder | Purpose |
| --- | --- |
| [`Knowledgebase/glossary/`](Knowledgebase/glossary/) | Canonical domain language — [`CONTEXT.md`](Knowledgebase/glossary/CONTEXT.md) |
| [`Knowledgebase/decisions/`](Knowledgebase/decisions/) | Numbered architecture/product decision records |
| [`Knowledgebase/notes/`](Knowledgebase/notes/) | Working notes (not canonical) |

- Before non-trivial work: consult decisions and glossary (enforced by [`.cursor/rules/refer-to-knowledge.mdc`](.cursor/rules/refer-to-knowledge.mdc)).
- After meaningful decisions: add an ADR and/or update glossary per [Knowledgebase/AGENTS.md](Knowledgebase/AGENTS.md).

## Project skills

- **Grill with docs:** [`.cursor/skills/grill-with-docs/SKILL.md`](.cursor/skills/grill-with-docs/SKILL.md) — stress-test a plan against glossary + decisions; update terminology inline (`@grill-with-docs` or "grill me").

## Git

Single repo. Prefer a clean working tree before the first code edit on a feature. Knowledgebase edits (glossary, new ADRs) belong in the same commits as the code they document when they are part of the same change.

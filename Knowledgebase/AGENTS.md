# Knowledgebase — agent instructions

This folder holds all Folio ADRs, glossary, and notes for this repo.

## Editing rules

- **Glossary**: Update [`glossary/CONTEXT.md`](glossary/CONTEXT.md) only. One file for all terms; group under headings (People, Content, Access, etc.). No implementation details — definitions and `_Avoid_` aliases only. Format: [`.cursor/skills/grill-with-docs/CONTEXT-FORMAT.md`](../.cursor/skills/grill-with-docs/CONTEXT-FORMAT.md).
- **ADRs**: Add new files under [`decisions/`](decisions/) using [decisions/README.md](decisions/README.md). Once accepted, treat the body as append-only; supersede with a new ADR.
- **Cross-references**: Link ADRs as `[0007](0007-slug.md)`. Link code as `../../public/admin.php`, `../../schema.sql`, etc.
- **Notes**: Free-form under [`notes/`](notes/). Prefer new files over rewriting long narratives. Promote settled language to glossary and trade-offs to decisions.

## Git

Knowledgebase lives in this repo — commit glossary and ADR updates with related code when they belong to the same change.

---
name: grill-with-docs
description: Grilling session that challenges plans against the Folio domain model, sharpens terminology, and updates project documentation in Knowledgebase/ inline as decisions crystallise. Use when stress-testing a plan, feature design, or implementation approach against documented language and decisions for this document-sharing app.
---

# Grill with docs (Folio)

Interview me relentlessly about every aspect of this plan until we reach a shared understanding. Walk down each branch of the design tree, resolving dependencies between decisions one-by-one. For each question, provide your recommended answer.

Ask the questions one at a time, waiting for feedback on each question before continuing.

If a question can be answered by exploring the codebase, explore the codebase instead.

## Project documentation layout

All domain documentation lives under **`Knowledgebase/`**:

```
Knowledgebase/
├── README.md
├── glossary/
│   └── CONTEXT.md          ← canonical domain language only
├── decisions/
│   └── 0001-example.md     ← ADRs (create lazily)
└── notes/                  ← working notes (optional, not canonical)
```

Create files lazily — only when you have something to write. If no `glossary/CONTEXT.md` exists, create it when the first term is resolved. If no `decisions/` entry exists yet, create the first ADR when a decision qualifies.

Do not put glossary terms or ADRs in `notes/`. Do not put implementation details in `glossary/CONTEXT.md`.

## Codebase awareness

When exploring, prioritize Folio-specific surfaces:

| Area | Where to look |
|------|----------------|
| Data model | `schema.sql`, migration files you add |
| Shared helpers | `lib/bootstrap.php` (DB, audit logging) |
| Staff flows | `public/admin.php`, `public/index.php` |
| Recipient flows | `public/share.php`, `public/view.php` |
| Tests | `tests/test.php` |
| Product intent | `README.md` (features, intentional ambiguity) |

During exploration, read `Knowledgebase/glossary/CONTEXT.md` and relevant `Knowledgebase/decisions/` files before challenging the plan.

## During the session

### Challenge against the glossary

When the user uses a term that conflicts with the existing language in `Knowledgebase/glossary/CONTEXT.md`, call it out immediately. "Your glossary defines 'cancellation' as X, but you seem to mean Y — which is it?"

### Sharpen fuzzy language

When the user uses vague or overloaded terms, propose a precise canonical term. "You're saying 'account' — do you mean the Customer or the User? Those are different things."

Folio often overloads: **document** vs **share link** vs **token** vs **readable ID**; **staff** vs **recipient**; **published** vs **visible** vs **scheduled**.

### Discuss concrete scenarios

When domain relationships are being discussed, stress-test them with specific scenarios. Invent scenarios that probe edge cases (e.g. share link hit before publish time, ID collision, search matching wrong document) and force precise boundaries between concepts.

### Cross-reference with code

When the user states how something works, check whether the code agrees. If you find a contradiction, surface it: "Your code cancels entire Orders, but you just said partial cancellation is possible — which is right?"

### Update glossary inline

When a term is resolved, update `Knowledgebase/glossary/CONTEXT.md` right there. Don't batch these up — capture them as they happen. Use the format in [CONTEXT-FORMAT.md](CONTEXT-FORMAT.md).

`glossary/CONTEXT.md` should be totally devoid of implementation details. It is a glossary and nothing else.

### Offer decisions sparingly

Only offer to create a decision record when all three are true:

1. **Hard to reverse** — the cost of changing your mind later is meaningful
2. **Surprising without context** — a future reader will wonder "why did they do it this way?"
3. **The result of a real trade-off** — there were genuine alternatives and you picked one for specific reasons

If any of the three is missing, skip it. Write decision records under `Knowledgebase/decisions/` using [ADR-FORMAT.md](ADR-FORMAT.md).

### Notes folder

`Knowledgebase/notes/` is for optional working material (brainstorms, meeting scratch). Do not treat notes as canonical; promote resolved terms to glossary and qualified trade-offs to decisions.

## Additional resources

- Glossary format: [CONTEXT-FORMAT.md](CONTEXT-FORMAT.md)
- Decision format: [ADR-FORMAT.md](ADR-FORMAT.md)

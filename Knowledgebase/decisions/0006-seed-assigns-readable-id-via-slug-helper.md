# Seed assigns Readable ID using the slug helper

The seeded Welcome Packet document gets its Readable ID from the same title-slug helper used on admin create (e.g. `welcome-packet`), applied in `seed.php` after insert. We do not refactor seed through a full `create_document()` wrapper in the initial thin build.

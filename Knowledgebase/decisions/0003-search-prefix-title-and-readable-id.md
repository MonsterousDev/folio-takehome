# Document search uses case-insensitive prefix on Title and Readable ID

Staff find Documents to share via **prefix** match (not substring, not fuzzy): the query must match the start of the Title or the start of the Readable ID, case-insensitive. That matches typing ahead while sharing and supports looking up by readable ID without a second search mode. Substring search (e.g. `packet` in `Welcome Packet`) is out of scope for this build.

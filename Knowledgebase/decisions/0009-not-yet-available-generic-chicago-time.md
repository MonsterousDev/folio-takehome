# Not yet available is generic; times are America/Chicago

When a valid Share link is opened before the Document's Scheduled publish time, the recipient view shows a generic not-yet-available message without the go-live datetime. Scheduled publish times are stored as local datetime strings and compared in PHP using the America/Chicago timezone (same as application bootstrap).

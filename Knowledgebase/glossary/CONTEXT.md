# Folio

A document-sharing product: Staff create documents and give Recipients access through Share links.

## People

**Staff**:
An internal operator who creates Documents and generates Share links.
_Avoid_: User, admin user, employee

**Recipient**:
The person a Share is intended for, identified by the email recorded on that Share.
_Avoid_: Customer, client, viewer

## Content

**Document**:
A titled unit of shared content consisting of a title and body, owned by the creating Staff member.
_Avoid_: File, page, post

**Title**:
The human-readable name of a Document shown in admin lists and on the recipient view.
_Avoid_: Subject, name (when meaning the Document as a whole)

**Body**:
The main text content of a Document shown to the Recipient.
_Avoid_: Content (when overloaded with Document), message

**Document ID**:
The internal numeric identifier assigned to each Document (shown as `#1`, `#2` in admin).
_Avoid_: Slug, readable ID, share token

**Readable ID**:
A short, human-friendly identifier assigned to a Document for Staff reference (say aloud, type in admin, paste in email). Assigned automatically when the Document is created, derived from its Title. Not used as the sole secret in Share links.
_Avoid_: Slug (when meaning recipient URL), share token, document ID

## Access

**Share**:
The association between one Document, one Recipient email, and one Share token. A Document may have many Shares.
_Avoid_: Link, invitation, grant (as nouns for the row itself)

**Share token**:
The opaque secret embedded in a Share link used to resolve access to a Document.
_Avoid_: Password, API key, document ID, slug

**Share link**:
The recipient-facing URL that includes a Share token and opens the Document view.
_Avoid_: One-time link (baseline does not expire or invalidate tokens after first use)

**Recipient email**:
The email address Staff enter when creating a Share; displayed on the recipient view as who the Document was shared with.
_Avoid_: Username, account

## Operations

**Audit log**:
The record of Staff actions on Documents and Shares (create and related changes).
_Avoid_: History, activity feed, changelog

**Create (document)**:
Staff action that adds a new Document.
_Avoid_: Upload, publish

**Create (share)**:
Staff action that adds a new Share for a Document and produces a Share link.
_Avoid_: Send, share (verb without qualifier)

**Scheduled publish time**:
The moment a Document becomes visible to Recipients through any of its Share links. One time per Document; all Shares for that Document follow it. When none is set, the Document is Visible to recipients as soon as a Share exists.
_Avoid_: Publish date, go-live, embargo (as generic synonyms)

**Schedule (document)**:
Staff action that sets or changes a Document's Scheduled publish time. Recorded in the audit log as action `schedule` on the document.
_Avoid_: Publish (verb), go live, update

**Visible to recipients**:
A Document whose Body and Title may be shown on the recipient view for a valid Share. Before the Scheduled publish time, the Document is not visible even when the Share token is valid.
_Avoid_: Published, live, released

**Not yet available**:
The recipient-facing state when someone opens a valid Share link before the Document's Scheduled publish time. The message does not include the Scheduled publish time.
_Avoid_: 404, expired link, draft

## Discovery

**Document search**:
Staff lookup on the admin surface to find a Document by typing part of its Title or Readable ID before creating a Share.
_Avoid_: Full-text search, fuzzy search, global search

**Search query**:
The text Staff enter in Document search; matched as a case-insensitive prefix against Title and Readable ID.
_Avoid_: Filter, keyword, q

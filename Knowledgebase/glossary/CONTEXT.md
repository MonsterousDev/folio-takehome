# Folio

A document-sharing product: Staff create documents and give Recipients access through Share links. This glossary describes the baseline app; terms for scheduled publishing, readable IDs, and search are not defined yet.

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

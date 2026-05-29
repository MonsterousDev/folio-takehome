<?php

function app_timezone(): DateTimeZone
{
    return new DateTimeZone('America/Chicago');
}

function parse_publish_at_input(?string $value): ?string
{
    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }

    $value = str_replace('T', ' ', $value);
    $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i', $value, app_timezone());
    if ($dt === false) {
        $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $value, app_timezone());
    }
    if ($dt === false) {
        throw new InvalidArgumentException('Invalid publish time.');
    }

    return $dt->format('Y-m-d H:i:s');
}

function publish_at_to_datetime_local(?string $publishAt): string
{
    if ($publishAt === null || $publishAt === '') {
        return '';
    }

    $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $publishAt, app_timezone());
    if ($dt === false) {
        return '';
    }

    return $dt->format('Y-m-d\TH:i');
}

function document_is_visible(array $doc): bool
{
    $publishAt = $doc['publish_at'] ?? null;
    if ($publishAt === null || $publishAt === '') {
        return true;
    }

    $goLive = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $publishAt, app_timezone());
    if ($goLive === false) {
        return true;
    }

    $now = new DateTimeImmutable('now', app_timezone());

    return $now >= $goLive;
}

function format_schedule_label(?string $publishAt): string
{
    if ($publishAt === null || $publishAt === '') {
        return 'Immediate';
    }

    $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $publishAt, app_timezone());
    if ($dt === false) {
        return $publishAt;
    }

    return $dt->format('M j, Y g:i A T');
}

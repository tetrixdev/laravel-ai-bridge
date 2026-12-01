<?php

declare(strict_types=1);

namespace Tetrix\AiBridge\Contracts;

/**
 * A stream store that can keep a running turn's entry alive without writing an event.
 *
 * Separate from {@see StreamStoreContract} for the same reason as
 * {@see MergesStreamMetadata}: adding a method there would break every driver an
 * application registered through `StreamStore::extend()`. Both bundled drivers
 * implement it; a custom driver that does not keeps its own lifetimes.
 *
 * A turn's entry is renewed by every event it writes, and expires `ttl_streaming`
 * after the last one. A turn can stay alive on its machine with nothing to write for
 * longer than that: an answered turn whose background command still runs sends no
 * frames, so its entry expired and the turn read as `not_found` while the machine
 * still ran it. A reader that has confirmed the machine still runs the turn calls
 * this to keep the entry for as long as that stays true.
 */
interface RenewsStream
{
    /**
     * Renew a running turn's entry (status, event log, metadata and values) to the full
     * `ttl_streaming`. Only while it streams: a finished turn keeps its short life, and a
     * turn whose entry is already gone is not brought back.
     *
     * @return bool whether the turn was still streaming (and so was renewed)
     *
     * A store error is thrown, not answered with false: false means the turn no longer
     * streams, and a reader must not give a turn up because its store hiccupped.
     */
    public function renew(string $requestId): bool;
}

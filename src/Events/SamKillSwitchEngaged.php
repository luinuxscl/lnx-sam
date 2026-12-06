<?php

namespace Luinuxscl\LnxSam\Events;

use App\Models\User;

/**
 * The emergency switch was engaged: Sam is back to read only.
 *
 * The host dispatches it after lowering the ceiling. Every module listens and
 * drops what it holds on Sam's behalf, for instance its pending drafts, so
 * nothing proposed before the switch can be confirmed afterwards.
 */
final class SamKillSwitchEngaged
{
    public function __construct(
        public readonly ?User $actor,
        public readonly string $reason,
    ) {}
}

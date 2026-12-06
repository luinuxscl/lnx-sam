<?php

namespace Luinuxscl\LnxSam;

/**
 * Deployment settings that decide how far Sam may act.
 *
 * The runtime asks this contract instead of reading the configuration, so a
 * host can keep the values in its database and change them without a restart.
 * Without a binding the configuration applies, as it did before.
 */
interface SamSettings
{
    /**
     * Highest mode any identity may reach in this deployment.
     */
    public function maxMode(): SamMode;

    /**
     * Most proposals Sam may create in one turn, or null for no limit.
     */
    public function maxProposalsPerTurn(): ?int;
}

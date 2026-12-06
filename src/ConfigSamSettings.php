<?php

namespace Luinuxscl\LnxSam;

/**
 * Settings read from `config/lnx_sam.php`, the default of every deployment.
 */
class ConfigSamSettings implements SamSettings
{
    public function maxMode(): SamMode
    {
        return SamMode::parse(config('lnx_sam.max_mode', SamMode::Draft->value));
    }

    public function maxProposalsPerTurn(): ?int
    {
        $limit = config('lnx_sam.max_proposals_per_turn');

        return is_numeric($limit) && (int) $limit > 0 ? (int) $limit : null;
    }
}

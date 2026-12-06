<?php

use Illuminate\Http\Request;
use Luinuxscl\LnxSam\ConfigSamSettings;
use Luinuxscl\LnxSam\SamMode;
use Luinuxscl\LnxSam\SamModeResolver;
use Luinuxscl\LnxSam\SamSettings;
use Luinuxscl\LnxSam\SamTurn;

beforeEach(function (): void {
    app()->instance('config', new class
    {
        /** @var array<string, mixed> */
        private array $values = [];

        public function get(string $key, mixed $default = null): mixed
        {
            return $this->values[$key] ?? $default;
        }

        public function set(string $key, mixed $value): void
        {
            $this->values[$key] = $value;
        }
    });
    app()->instance('request', Request::create('/'));
    app()->bindIf(SamSettings::class, ConfigSamSettings::class);
});

it('defaults the ceiling to draft and the proposal limit to none', function (): void {
    $settings = new ConfigSamSettings;

    expect($settings->maxMode())->toBe(SamMode::Draft)
        ->and($settings->maxProposalsPerTurn())->toBeNull();
});

it('reads the ceiling and the limit from the configuration', function (): void {
    config(['lnx_sam.max_mode' => 'read_only', 'lnx_sam.max_proposals_per_turn' => '4']);

    $settings = new ConfigSamSettings;

    expect($settings->maxMode())->toBe(SamMode::ReadOnly)
        ->and($settings->maxProposalsPerTurn())->toBe(4);
});

it('treats a zero or empty limit as no limit', function (): void {
    config(['lnx_sam.max_proposals_per_turn' => 0]);

    expect((new ConfigSamSettings)->maxProposalsPerTurn())->toBeNull();
});

it('resolves the global ceiling from the bound settings', function (): void {
    app()->instance(SamSettings::class, new class implements SamSettings
    {
        public function maxMode(): SamMode
        {
            return SamMode::Assisted;
        }

        public function maxProposalsPerTurn(): ?int
        {
            return null;
        }
    });

    expect((new SamModeResolver)->global())->toBe(SamMode::Assisted);
});

it('counts the proposals of a turn and resets them when a new turn starts', function (): void {
    SamTurn::start('turn-1');

    expect(SamTurn::proposals())->toBe(0);

    SamTurn::recordProposal();
    SamTurn::recordProposal();

    expect(SamTurn::proposals())->toBe(2);

    SamTurn::start('turn-2');

    expect(SamTurn::proposals())->toBe(0);

    SamTurn::recordProposal();
    SamTurn::clear();

    expect(SamTurn::proposals())->toBe(0);
});

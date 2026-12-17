<?php

declare(strict_types=1);

namespace DigitalNature\LicenceVerifier\Response;

final class VerifyResult
{
    public bool $valid;
    public string $licenceKey;
    public string $productSlug;
    public string $status;
    public ?string $expiresAt;
    /**
     * The package this licence is on, or null for an ordinary product.
     *
     * Added when packages arrived. A verify service older than packages omits
     * it, so it arrives null rather than being absent — a consumer never has to
     * check whether the field exists.
     */
    public ?string $package;
    /**
     * Every add-on the licence grants — included in its package and bought
     * separately, deduped. Empty for an ordinary product.
     *
     * @var string[]
     */
    public array $addons;
    /**
     * Which of `addons` are held on a free trial, and when each stops. Empty
     * when none, and from a verify service older than free trials.
     *
     * @var TrialGrant[]
     */
    public array $trials;
    /**
     * How many of each add-on in `addons` that is sold BY THE UNIT the licence
     * holds, keyed by slug. An add-on that isn't listed is one. Empty when
     * none, and from a verify service older than quantities.
     *
     * @var array<string, int>
     */
    public array $addonQuantities;

    /**
     * @param string[] $addons
     * @param TrialGrant[] $trials
     * @param array<string, int> $addonQuantities
     */
    public function __construct(
        bool $valid,
        string $licenceKey,
        string $productSlug,
        string $status,
        ?string $expiresAt,
        ?string $package = null,
        array $addons = [],
        array $trials = [],
        array $addonQuantities = []
    ) {
        $this->valid = $valid;
        $this->licenceKey = $licenceKey;
        $this->productSlug = $productSlug;
        $this->status = $status;
        $this->expiresAt = $expiresAt;
        $this->package = $package;
        $this->addons = $addons;
        $this->trials = $trials;
        $this->addonQuantities = $addonQuantities;
    }
}

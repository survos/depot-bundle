<?php

declare(strict_types=1);

namespace Survos\DepotBundle\Service;

use Survos\ImageAnalysis\ScanProcessor;
use Survos\ImageAnalysis\Straighten;

/** Retain the service name for existing scan triggers. Processing is local. */
final readonly class AiToolsService
{
    public function __construct(private ScanProcessor $processor = new ScanProcessor())
    {
    }

    /** Return geometry and triage only. The renderer always needs the untouched originals. */
    public function autocropPair(string $frontPath, ?string $backPath = null): array
    {
        if (!Straighten::available()) {
            throw new \RuntimeException('Install survos/opencv-php for local ADF cropping.');
        }

        return $this->processor->pair(['include_images' => false], [$frontPath, $backPath ?? $frontPath]);
    }
}

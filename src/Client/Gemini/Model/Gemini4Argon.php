<?php

namespace Soukicz\Llm\Client\Gemini\Model;

/**
 * @deprecated Google routes gemini-4-argon to gemini-4-carbon from December 15, 2026. Use Gemini4Carbon instead.
 *
 * Gemini 4 Argon (1M context). The introductory pricing ended on December 1, 2026.
 *
 * @see https://ai.google.dev/gemini-api/docs/pricing (read 2026-12-14)
 * @see https://ai.google.dev/gemini-api/docs/models/gemini-4-argon
 */
class Gemini4Argon extends GeminiModel {
    public function supportsThinkingLevel(): bool {
        return true;
    }

    public function getCode(): string {
        return 'gemini-4-argon';
    }

    public function getInputPricePerMillionTokens(): float {
        return 4.0;
    }

    public function getOutputPricePerMillionTokens(): float {
        return 20.0;
    }

    public function getCachedInputPricePerMillionTokens(): float {
        return $this->getInputPricePerMillionTokens();
    }

    public function getCachedOutputPricePerMillionTokens(): float {
        return $this->getOutputPricePerMillionTokens();
    }
}

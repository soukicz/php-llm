<?php

namespace Soukicz\Llm\Client\Gemini\Model;

/**
 * @see https://ai.google.dev/gemini-api/docs/pricing (read 2026-12-14)
 */
class Gemini4Hydrogen extends GeminiModel {
    public function supportsThinkingLevel(): bool {
        return true;
    }

    public function getCode(): string {
        return 'gemini-4-hydrogen';
    }

    public function getInputPricePerMillionTokens(): float {
        return 1.5;
    }

    public function getOutputPricePerMillionTokens(): float {
        return 7.5;
    }

    public function getCachedInputPricePerMillionTokens(): float {
        return $this->getInputPricePerMillionTokens();
    }

    public function getCachedOutputPricePerMillionTokens(): float {
        return $this->getOutputPricePerMillionTokens();
    }
}

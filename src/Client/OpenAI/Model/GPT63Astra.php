<?php

namespace Soukicz\Llm\Client\OpenAI\Model;

/**
 * Prompts over 272K input tokens are billed at a higher long-context rate, which this class does not model.
 *
 * @see https://developers.openai.com/api/docs/pricing (read 2026-12-14)
 */
class GPT63Astra extends OpenAIModel {
    public function getCode(): string {
        return 'gpt-6.3-astra';
    }

    public function getInputPricePerMillionTokens(): float {
        return 8.0;
    }

    public function getOutputPricePerMillionTokens(): float {
        return 40.0;
    }

    public function getCachedInputPricePerMillionTokens(): float {
        return 0.4;
    }

    public function getCachedOutputPricePerMillionTokens(): float {
        return 0.0;
    }
}

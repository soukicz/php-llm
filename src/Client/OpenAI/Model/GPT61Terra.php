<?php

namespace Soukicz\Llm\Client\OpenAI\Model;

/**
 * @see https://developers.openai.com/api/docs/pricing (read 2026-11-06)
 */
class GPT61Terra extends OpenAIModel {
    public function getCode(): string {
        return 'gpt-6.1-terra';
    }

    public function getInputPricePerMillionTokens(): float {
        return 1.0;
    }

    public function getOutputPricePerMillionTokens(): float {
        return 5.0;
    }

    public function getCachedInputPricePerMillionTokens(): float {
        return 0.05;
    }

    public function getCachedOutputPricePerMillionTokens(): float {
        return 0.0;
    }
}

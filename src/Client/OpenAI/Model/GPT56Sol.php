<?php

namespace Soukicz\Llm\Client\OpenAI\Model;

/**
 * The promotional pricing ended after November 21, 2026.
 *
 * @see https://developers.openai.com/api/docs/pricing (read 2026-12-14)
 */
class GPT56Sol extends OpenAIModel {
    public function getCode(): string {
        return 'gpt-5.6-sol';
    }

    public function getInputPricePerMillionTokens(): float {
        return 5.0;
    }

    public function getOutputPricePerMillionTokens(): float {
        return 30.0;
    }

    public function getCachedInputPricePerMillionTokens(): float {
        return 0.5;
    }

    public function getCachedOutputPricePerMillionTokens(): float {
        return 0.0;
    }
}

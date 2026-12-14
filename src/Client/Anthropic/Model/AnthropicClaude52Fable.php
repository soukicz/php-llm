<?php

namespace Soukicz\Llm\Client\Anthropic\Model;

class AnthropicClaude52Fable extends AnthropicModel {
    public function getCode(): string {
        return 'claude-fable-5-2';
    }

    public function supportsThinkingUpdates(): bool {
        return true;
    }

    public function supportsMidConversationSystemMessages(): bool {
        return true;
    }

    public function hasAdaptiveThinkingByDefault(): bool {
        return true;
    }

    /**
     * Sampling parameters return a 400 on this model
     *
     * @see https://platform.claude.com/docs/en/about-claude/models/overview
     */
    public function supportsSamplingParameters(): bool {
        return false;
    }

    /**
     * Cache reads are billed at 0.025x the base input price.
     *
     * @see https://platform.claude.com/docs/en/about-claude/pricing
     */
    public function getInputPricePerMillionTokens(): float {
        return 8.0;
    }

    public function getOutputPricePerMillionTokens(): float {
        return 40.0;
    }

    public function getCachedInputPricePerMillionTokens(): float {
        return 10.0;
    }

    public function getCachedOutputPricePerMillionTokens(): float {
        return 0.2;
    }
}

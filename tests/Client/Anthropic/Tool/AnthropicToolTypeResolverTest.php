<?php

namespace Soukicz\Llm\Tests\Client\Anthropic\Tool;

use PHPUnit\Framework\TestCase;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude35Haiku;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude35Sonnet;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude37Sonnet;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude4Opus;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude4Sonnet;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude41Opus;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude45Haiku;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude45Sonnet;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude46Opus;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude46Sonnet;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude47Opus;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude48Opus;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude51Fable;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude52Fable;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude55Haiku;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude55Opus;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude55Sonnet;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude5Opus;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude5Sonnet;
use Soukicz\Llm\Client\Anthropic\Model\AnthropicClaude5Fable;
use Soukicz\Llm\Client\Anthropic\Tool\AnthropicToolTypeResolver;

class AnthropicToolTypeResolverTest extends TestCase {
    public function testGetTextEditorTypeForClaude4Models(): void {
        $models = [
            new AnthropicClaude4Sonnet(AnthropicClaude4Sonnet::VERSION_20250514),
            new AnthropicClaude4Opus(AnthropicClaude4Opus::VERSION_20250514),
            new AnthropicClaude41Opus(AnthropicClaude41Opus::VERSION_20250805),
            new AnthropicClaude45Sonnet(AnthropicClaude45Sonnet::VERSION_20250929),
            new AnthropicClaude45Haiku(AnthropicClaude45Haiku::VERSION_20251001),
            new AnthropicClaude46Opus(),
            new AnthropicClaude46Sonnet(),
            new AnthropicClaude47Opus(),
            new AnthropicClaude48Opus(),
            new AnthropicClaude5Opus(),
            new AnthropicClaude5Sonnet(),
            new AnthropicClaude5Fable(),
            new AnthropicClaude55Opus(),
            new AnthropicClaude55Sonnet(),
            new AnthropicClaude55Haiku(),
            new AnthropicClaude51Fable(),
            new AnthropicClaude52Fable(),
        ];

        foreach ($models as $model) {
            $this->assertEquals(
                'text_editor_20250728',
                AnthropicToolTypeResolver::getTextEditorType($model),
                'Failed for model: ' . $model->getCode()
            );
        }
    }

    public function testGetTextEditorTypeForClaude37Sonnet(): void {
        $model = new AnthropicClaude37Sonnet(AnthropicClaude37Sonnet::VERSION_20250219);
        $this->assertEquals('text_editor_20250124', AnthropicToolTypeResolver::getTextEditorType($model));
    }

    public function testGetTextEditorTypeForOtherModels(): void {
        // Unknown/other models default to the current version so newly added
        // models work without touching the resolver
        $models = [
            new AnthropicClaude35Sonnet(AnthropicClaude35Sonnet::VERSION_20241022),
            new AnthropicClaude35Haiku(AnthropicClaude35Haiku::VERSION_20241022),
        ];

        foreach ($models as $model) {
            $this->assertEquals(
                'text_editor_20250728',
                AnthropicToolTypeResolver::getTextEditorType($model),
                'Failed for model: ' . $model->getCode()
            );
        }
    }
}

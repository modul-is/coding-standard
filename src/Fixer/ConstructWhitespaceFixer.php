<?php

declare(strict_types=1);

namespace ModulIS\Fixer\Whitespace;

use PhpCsFixer\AbstractFixer;
use PhpCsFixer\Fixer\WhitespacesAwareFixerInterface;
use PhpCsFixer\FixerDefinition\CodeSample;
use PhpCsFixer\FixerDefinition\FixerDefinition;
use PhpCsFixer\FixerDefinition\FixerDefinitionInterface;
use PhpCsFixer\Tokenizer\Tokens;

final class ConstructWhitespaceFixer extends AbstractFixer implements WhitespacesAwareFixerInterface
{
	/**
	 * {@inheritdoc}
	 */
	public function getDefinition(): FixerDefinitionInterface
	{
		return new FixerDefinition(
			'There must be correct whitespace in constructors.',
			[
				[
					new CodeSample('<?php
public function __construct(
	public string $a,
){
	$this->a = $a;
}
'					)
				]
			]
		);
	}

	/**
	 * {@inheritdoc}
	 *
	 * Must run after NoTrailingWhitespaceFixer
	 */
	public function getPriority(): int
	{
		return -1;
	}

	/**
	 * {@inheritdoc}
	 */
	public function isCandidate(Tokens $tokens): bool
	{
		return true;
	}

	/**
	 * {@inheritdoc}
	 */
	protected function applyFix(\SplFileInfo $file, Tokens $tokens): void
	{
		$eol = $this->whitespacesConfig->getLineEnding();
		$content = $tokens->generateCode();

		$string = '/(\t+)(public function __construct)(\s*)(\()(\s*)([^\)]*)\s*(\))(\s*)({[^}]*})/';

		preg_match($string, $content, $matches);

		if(!empty($matches[2]) && !empty($matches[6]) && (!str_contains($matches[3], $eol) || !str_contains($matches[5], $eol) || !str_contains($matches[8], $eol)))
		{
			if(str_ends_with($matches[6], "\t"))
			{
				$newContent = preg_replace($string, '$1$2' . $eol . '$1$4' . $eol . "$1\t$6$7" . $eol . '$1$9', $content);
			}
			else
			{
				$newContent = preg_replace($string, '$1$2' . $eol . '$1$4' . $eol . "$1\t$6" . $eol . '$1$7' . $eol . '$1$9', $content);
			}

			$tokens->setCode($newContent);
		}
	}


	public function getName(): string
	{
		return 'ModulIS/' . parent::getName();
	}
}

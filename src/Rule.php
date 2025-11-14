<?php

namespace Brad\CollectorRepro;

use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule as PhpstanRule;
use PhpParser\Node;
use PHPStan\Node\CollectedDataNode;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<CollectedDataNode>
 */
class Rule implements PhpstanRule
{
	public function getNodeType(): string
	{
		return CollectedDataNode::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		$errors = [];

		$strings = $node->get(Collector::class);

		foreach ($strings as $file => $declarations) {
			foreach ($declarations as [$line]) {
				$errors[] = RuleErrorBuilder::message('constant string found')->file($file)->line($line)->build();
			}
		}

		return $errors;
	}
}

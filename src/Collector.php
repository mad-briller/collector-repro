<?php

namespace Brad\CollectorRepro;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Collectors\Collector as PhpstanCollector;

/**
 * @implements Collector<\PhpParser\Node, array{int}>
 */
class Collector implements PhpstanCollector
{
	public function getNodeType(): string
	{
		return \PhpParser\Node\Scalar\String_::class;
	}

	public function processNode(Node $node, Scope $scope)
	{
		return [$node->getLine()];
	}
}

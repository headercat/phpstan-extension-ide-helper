<?php 

namespace PHPStan\Type\Combinator;
return;

use PHPStan\Turbo\ShadowedByTurboExtension;
use PHPStan\Type\Type;

/**
 * The type's own Type::tryRemove().
 *
 * @internal
 */
#[ShadowedByTurboExtension(implementation: __DIR__ . '/../../../turbo-ext/src/TypeRemoveRule.cpp')]
final class TypeRemoveRule implements RemoveRule
{

	public function tryRemove(Type $fromType, Type $typeToRemove): ?Type
	{
		return $fromType->tryRemove($typeToRemove);
	}

}

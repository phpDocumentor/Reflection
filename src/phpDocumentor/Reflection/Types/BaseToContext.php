<?php

declare(strict_types=1);

namespace phpDocumentor\Reflection\Types;

use PhpParser\Node;
use PhpParser\Node\Stmt\GroupUse;
use PhpParser\Node\Stmt\Use_;

use function array_filter;
use function in_array;

/** @internal */
abstract class BaseToContext
{
    /**
     * @param GroupUse[]|Use_[] $usages
     *
     * @return array<string, string>
     */
    protected static function flattenUsage(array $usages): array
    {
        $result = [];
        foreach ($usages as $use) {
            foreach ($use->uses as $useUse) {
                $result[(string) $useUse->getAlias()] = $use instanceof GroupUse
                    ? $use->prefix->toString() . '\\' . $useUse->name->toString()
                    : $useUse->name->toString();
            }
        }

        return $result;
    }

    /**
     * @param Node[] $nodes
     *
     * @return Use_[]|GroupUse[]
     */
    protected static function filterUsage(array $nodes): array
    {
        return array_filter(
            $nodes,
            static fn (Node $node): bool => (
                    $node instanceof Use_
                    || $node instanceof GroupUse
                ) && in_array($node->type, [Use_::TYPE_UNKNOWN, Use_::TYPE_NORMAL], true),
        );
    }
}

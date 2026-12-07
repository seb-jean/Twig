<?php

/*
 * This file is part of Twig.
 *
 * (c) Fabien Potencier
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Twig\Extra\Html\Node;

use Twig\Compiler;
use Twig\Extra\Html\HtmlExtension;
use Twig\Node\Expression\AbstractExpression;
use Twig\Node\Node;

/**
 * Represents a block_export() call node.
 *
 * The exported data is only evaluated while block_data() renders the block,
 * so that exporting data costs nothing when the block is rendered as usual.
 */
class BlockExportExpression extends AbstractExpression
{
    public function __construct(Node $data, int $lineno)
    {
        parent::__construct(['data' => $data], [], $lineno);
    }

    public function compile(Compiler $compiler): void
    {
        $extension = \sprintf('$this->extensions[\'%s\']', HtmlExtension::class);

        $compiler
            ->raw(\sprintf('(%s->isExportingBlockData() ? %s->exportBlockData(', $extension, $extension))
            ->subcompile($this->getNode('data'))
            ->raw(') : null)')
        ;
    }
}

<?php

/*
 * This file is part of Twig.
 *
 * (c) Fabien Potencier
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Twig\Extra\Html\Tests\Node;

use Twig\Extra\Html\Node\BlockExportExpression;
use Twig\Node\Expression\ConstantExpression;
use Twig\Test\NodeTestCase;

class BlockExportExpressionTest extends NodeTestCase
{
    public static function provideTests(): iterable
    {
        yield [new BlockExportExpression(new ConstantExpression('foo', 1), 1), '($this->extensions[\'Twig\Extra\Html\HtmlExtension\']->isExportingBlockData() ? $this->extensions[\'Twig\Extra\Html\HtmlExtension\']->exportBlockData("foo") : null)'];
    }
}

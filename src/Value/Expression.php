<?php

declare(strict_types=1);

namespace Sabberworm\CSS\Value;

use Sabberworm\CSS\Parsing\ParserState;
use Sabberworm\CSS\Parsing\SourceException;
use Sabberworm\CSS\Parsing\UnexpectedEOFException;
use Sabberworm\CSS\Parsing\UnexpectedTokenException;

/**
 * An `Expression` represents a special kind of value that is comprised of multiple components wrapped in parenthesis.
 * Example `height: (vh - 10);`.
 */
class Expression extends CSSFunction
{
    /**
     * @throws SourceException
     * @throws UnexpectedEOFException
     * @throws UnexpectedTokenException
     */
    public static function parse(ParserState $parserState, bool $ignoreCase = false): Expression
    {
        $parserState->consume('(');
        $arguments = Value::parseValue($parserState, ['=', ' ', ',']);
        $result = new Expression("", $arguments, ',', $parserState->currentLine());
        $parserState->consume(')');
        return $result;
    }
}

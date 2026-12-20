<?php

namespace BoldlyGrow\Starstrux\Flow;

use InvalidArgumentException;

/**
 * A graph that can't be drawn as described: a duplicate ID, an edge to a node that isn't there, a group inside a
 * group, or a value outside the contract (an unknown variant, tone or style).
 */
class InvalidFlowGraph extends InvalidArgumentException {}

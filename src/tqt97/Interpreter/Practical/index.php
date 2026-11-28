<?php

namespace tqt97\Interpreter\Practical;

/**
 * Design Pattern Interpreter.
 * Mục đích: Biểu diễn ngữ pháp thành cấu trúc đối tượng và diễn giải các biểu thức theo cấu trúc đó.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */
class Context
{
    private array $poolVariable = [];

    public function lookUp(string $name): bool
    {
        if (!array_key_exists($name, $this->poolVariable)) {
            throw new \InvalidArgumentException("Không tồn tại biến: $name");
        }

        return $this->poolVariable[$name];
    }

    public function assign(VariableExp $variable, bool $val): void
    {
        $this->poolVariable[$variable->getName()] = $val;
    }
}

abstract class AbstractExp
{
    abstract public function interpret(Context $context): bool;
}

class VariableExp extends AbstractExp
{
    private $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function interpret(Context $context): bool
    {
        return $context->lookUp($this->name);
    }

    public function getName(): string
    {
        return $this->name;
    }
}

class AndExp extends AbstractExp
{
    private $first;
    private $second;

    public function __construct(AbstractExp $first, AbstractExp $second)
    {
        $this->first  = $first;
        $this->second = $second;
    }

    public function interpret(Context $context): bool
    {
        return (bool)$this->first->interpret($context) && $this->second->interpret($context);
    }
}

class OrExp extends AbstractExp
{
    private $first;
    private $second;

    public function __construct(AbstractExp $first, AbstractExp $second)
    {
        $this->first  = $first;
        $this->second = $second;
    }

    public function interpret(Context $context): bool
    {
        return $this->first->interpret($context) || $this->second->interpret($context);
    }
}

/**
 * Client code.
 */

$context = new Context();

$a = new VariableExp('A');
$b = new VariableExp('B');
$c = new VariableExp('C');

// Ví dụ 1:
// Biểu thức A ∧ (B ∨ C).
$exp = new AndExp(
    $a,
    new OrExp($b, $c)
);

$context->assign($a, true);
$context->assign($b, true);
$context->assign($c, false);

$result = $exp->interpret($context) ? 'true' : 'false';

echo 'biểu thức boolean A ∧ (B ∨ C) = ' . $result . ', với các biến A=true, B=true, C=false' . PHP_EOL;


// Ví dụ 2:
// Biểu thức B ∨ (A ∧ (B ∨ C)).
$exp = new OrExp(
    $b,
    new AndExp(
        $a,
        new OrExp($b, $c)
    )
);

$context->assign($a, false);
$context->assign($b, false);
$context->assign($c, true);

$result2 = $exp->interpret($context) ? 'true' : 'false';

echo 'biểu thức boolean B ∨ (A ∧ (B ∨ C)) = ' . $result2 . ', với các biến A=false, B=false, C=true';

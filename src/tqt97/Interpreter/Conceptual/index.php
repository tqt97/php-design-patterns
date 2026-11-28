<?php

namespace tqt97\Interpreter\Conceptual;

/**
 * Design Pattern Interpreter.
 * Ngữ pháp minh họa: expression := variable | expression AND expression | expression OR expression.
 * Mẫu này biểu diễn mỗi production của grammar bằng một loại Expression.
 */
final class Context
{
    /** @var array<string, bool> */
    private array $variables = [];

    public function assign(string $name, bool $value): void
    {
        $this->variables[$name] = $value;
    }

    public function lookup(string $name): bool
    {
        if (!array_key_exists($name, $this->variables)) {
            throw new \InvalidArgumentException("Không tồn tại biến: $name");
        }

        return $this->variables[$name];
    }
}

interface Expression
{
    public function interpret(Context $context): bool;
}

/** Terminal expression: ký hiệu biến là lá của cây biểu thức. */
final class VariableExpression implements Expression
{
    public function __construct(private string $name)
    {
    }

    public function interpret(Context $context): bool
    {
        return $context->lookup($this->name);
    }
}

/** Nonterminal expression: AND kết hợp hai biểu thức con. */
final class AndExpression implements Expression
{
    public function __construct(
        private Expression $left,
        private Expression $right
    ) {
    }

    public function interpret(Context $context): bool
    {
        return $this->left->interpret($context) && $this->right->interpret($context);
    }
}

/** Nonterminal expression: OR kết hợp hai biểu thức con. */
final class OrExpression implements Expression
{
    public function __construct(
        private Expression $left,
        private Expression $right
    ) {
    }

    public function interpret(Context $context): bool
    {
        return $this->left->interpret($context) || $this->right->interpret($context);
    }
}

// Client tự xây AST cho A AND (B OR C); ngoặc được thể hiện bằng cấu trúc cây.
$context = new Context();
$context->assign('A', true);
$context->assign('B', false);
$context->assign('C', true);

$expression = new AndExpression(
    new VariableExpression('A'),
    new OrExpression(
        new VariableExpression('B'),
        new VariableExpression('C')
    )
);

echo 'A AND (B OR C) = ' . ($expression->interpret($context) ? 'true' : 'false') . PHP_EOL;

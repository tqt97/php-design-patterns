<?php

namespace tqt97\AbstractFactory\Practical;

/**
 * Design Pattern Abstract Factory.
 * Mục đích: Tạo các họ đối tượng liên quan mà không phụ thuộc vào lớp cụ thể của chúng.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Interface Abstract Factory khai báo phương thức tạo cho từng loại product.
 */
interface TemplateFactory
{
    public function createTitleTemplate(): TitleTemplate;

    public function createPageTemplate(): PageTemplate;

    public function getRenderer(): TemplateRenderer;
}

/**
 * Mỗi Concrete Factory tương ứng với một biến thể hoặc họ product. Concrete Factory này tạo template Twig.
 */
class TwigTemplateFactory implements TemplateFactory
{
    public function createTitleTemplate(): TitleTemplate
    {
        return new TwigTitleTemplate();
    }

    public function createPageTemplate(): PageTemplate
    {
        return new TwigPageTemplate($this->createTitleTemplate());
    }

    public function getRenderer(): TemplateRenderer
    {
        return new TwigRenderer();
    }
}

/**
 * Concrete Factory này tạo template PHPTemplate.
 */
class PHPTemplateFactory implements TemplateFactory
{
    public function createTitleTemplate(): TitleTemplate
    {
        return new PHPTemplateTitleTemplate();
    }

    public function createPageTemplate(): PageTemplate
    {
        return new PHPTemplatePageTemplate($this->createTitleTemplate());
    }

    public function getRenderer(): TemplateRenderer
    {
        return new PHPTemplateRenderer();
    }
}

/**
 * Mỗi loại product nên có interface riêng và mọi biến thể của nó phải tuân theo interface đó. Ví dụ, Abstract Product này mô tả hành vi của template tiêu đề trang.
 */
interface TitleTemplate
{
    public function getTemplateString(): string;
}

/**
 * Concrete Product này cung cấp template tiêu đề trang cho Twig.
 */
class TwigTitleTemplate implements TitleTemplate
{
    public function getTemplateString(): string
    {
        return "<h1>{{ title }}</h1>";
    }
}

/**
 * Concrete Product này cung cấp template tiêu đề trang cho PHPTemplate.
 */
class PHPTemplateTitleTemplate implements TitleTemplate
{
    public function getTemplateString(): string
    {
        return "<h1><?= \$title; ?></h1>";
    }
}

/**
 * Đây là một loại Abstract Product khác, mô tả template cho toàn bộ trang.
 */
interface PageTemplate
{
    public function getTemplateString(): string;
}

/**
 * Template trang dùng template tiêu đề con, vì vậy cần cách truyền tiêu đề vào đối tượng template con. Abstract Factory liên kết template trang với template tiêu đề cùng biến thể.
 */
abstract class BasePageTemplate implements PageTemplate
{
    protected $titleTemplate;

    public function __construct(TitleTemplate $titleTemplate)
    {
        $this->titleTemplate = $titleTemplate;
    }
}

/**
 * Biến thể Twig của template toàn trang.
 */
class TwigPageTemplate extends BasePageTemplate
{
    public function getTemplateString(): string
    {
        $renderedTitle = $this->titleTemplate->getTemplateString();

        return <<<HTML
        <div class="page">
            $renderedTitle
            <article class="content">{{ content }}</article>
        </div>
        HTML;
    }
}

/**
 * Biến thể PHPTemplate của template toàn trang.
 */
class PHPTemplatePageTemplate extends BasePageTemplate
{
    public function getTemplateString(): string
    {
        $renderedTitle = $this->titleTemplate->getTemplateString();

        return <<<HTML
        <div class="page">
            $renderedTitle
            <article class="content"><?= \$content; ?></article>
        </div>
        HTML;
    }
}

/**
 * Renderer chuyển chuỗi template thành HTML. Mỗi renderer xử lý khác nhau và yêu cầu đúng loại template. Factory giúp ghép template phù hợp với renderer tương ứng.
 */
interface TemplateRenderer
{
    public function render(string $templateString, array $arguments = []): string;
}

/**
 * Renderer dành cho template Twig.
 */
class TwigRenderer implements TemplateRenderer
{
    public function render(string $templateString, array $arguments = []): string
    {
        return \Twig::render($templateString, $arguments);
    }
}

/**
 * Renderer placeholder đơn giản cho template PHPTemplate. Chỉ thay các placeholder dữ liệu; không thực thi chuỗi template như PHP code.
 */
class PHPTemplateRenderer implements TemplateRenderer
{
    public function render(string $templateString, array $arguments = []): string
    {
        $replacements = [];
        foreach ($arguments as $name => $value) {
            if (!is_string($name) || (!is_scalar($value) && $value !== null)) {
                throw new \InvalidArgumentException('Template arguments must have string keys and scalar values.');
            }

            $placeholder = '<?= $' . $name . '; ?>';
            $replacements[$placeholder] = htmlspecialchars(
                (string) $value,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        }

        return strtr($templateString, $replacements);
    }
}

/**
 * Đây là client code. Nó nhận Abstract Factory làm tham số nên có thể làm việc với mọi loại Concrete Factory.
 */
class Page
{
    public $title;

    public $content;

    public function __construct($title, $content)
    {
        $this->title = $title;
        $this->content = $content;
    }

    // Đây là cách sử dụng template trong ứng dụng thực tế. Lớp Page không phụ thuộc vào lớp template cụ thể nào.
    // Ở phần khác của ứng dụng, client code có thể nhận factory thuộc bất kỳ loại nào.
    public function render(TemplateFactory $factory): string
    {
        $pageTemplate = $factory->createPageTemplate();

        $renderer = $factory->getRenderer();

        return $renderer->render($pageTemplate->getTemplateString(), [
            'title' => $this->title,
            'content' => $this->content
        ]);
    }
}

/**
 * Ở phần khác của ứng dụng, client code có thể nhận factory thuộc bất kỳ loại nào.
 */
$page = new Page('Trang mẫu', 'Đây là nội dung trang.');

echo "Thử render thực tế bằng factory PHPTemplate:\n";
echo $page->render(new PHPTemplateFactory());


// Bỏ chú thích dòng bên dưới nếu bạn đã cài Twig.

// echo "Thử render bằng factory Twig:\n"; echo $page->render(new
// TwigTemplateFactory());

<?php

namespace tqt97\Decorator\Practical;

/**
 * Design Pattern Decorator.
 * Mục đích: Bổ sung hành vi cho đối tượng bằng cách bọc nó trong các đối tượng khác có cùng giao diện.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Interface Component khai báo phương thức lọc mà mọi Concrete Component và Decorator phải triển khai.
 */
interface InputFormat
{
    public function formatText(string $text): string;
}

/**
 * Concrete Component là thành phần cốt lõi để trang trí. Nó giữ nguyên văn bản ban đầu, không lọc hoặc định dạng.
 */
class TextInput implements InputFormat
{
    public function formatText(string $text): string
    {
        return $text;
    }
}

/**
 * Decorator cơ sở không chứa logic lọc hay định dạng. Nó cung cấp hạ tầng: lưu component hoặc Decorator được bọc và có phương thức định dạng ủy quyền công việc. Các lớp con xử lý định dạng thực tế.
 */
class TextFormat implements InputFormat
{
    /**
     * @var InputFormat
     */
    protected $inputFormat;

    public function __construct(InputFormat $inputFormat)
    {
        $this->inputFormat = $inputFormat;
    }

    /**
     * Decorator ủy quyền toàn bộ công việc cho component được bọc.
     */
    public function formatText(string $text): string
    {
        return $this->inputFormat->formatText($text);
    }
}

/**
 * Concrete Decorator chuyển văn bản thuần thành HTML an toàn cho HTML text context.
 */
class PlainTextFilter extends TextFormat
{
    public function formatText(string $text): string
    {
        $text = parent::formatText($text);
        return htmlspecialchars(strip_tags($text), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

/**
 * Concrete Decorator này minh họa blacklist thẻ/thuộc tính nguy hiểm. Đây không phải bộ lọc XSS và không được dùng làm ranh giới bảo mật.
 */
class DangerousHTMLTagsFilter extends TextFormat
{
    private $dangerousTagPatterns = [
        "|<script.*?>([\s\S]*)?</script>|i", // ...
    ];

    private $dangerousAttributes = [
        "onclick", "onkeypress", // ...
    ];


    public function formatText(string $text): string
    {
        $text = parent::formatText($text);

        foreach ($this->dangerousTagPatterns as $pattern) {
            $text = preg_replace($pattern, '', $text);
        }

        foreach ($this->dangerousAttributes as $attribute) {
            $text = preg_replace_callback('|<(.*?)>|', function ($matches) use ($attribute) {
                $result = preg_replace("|$attribute=|i", '', $matches[1]);
                return "<" . $result . ">";
            }, $text);
        }

        return $text;
    }
}

/**
 * Concrete Decorator này chuyển Markdown sang HTML ở mức cơ bản.
 */
class MarkdownFormat extends TextFormat
{
    public function formatText(string $text): string
    {
        $text = parent::formatText($text);
        // Escape HTML đầu vào trước khi tạo các thẻ định dạng do renderer kiểm soát.
        $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        // Định dạng các khối nội dung.
        $chunks = preg_split('|\n\n|', $text);
        foreach ($chunks as &$chunk) {
            // Định dạng tiêu đề.
            if (preg_match('|^#+|', $chunk)) {
                $chunk = preg_replace_callback('|^(#+)(.*?)$|', function ($matches) {
                    $h = strlen($matches[1]);
                    return "<h$h>" . trim($matches[2]) . "</h$h>";
                }, $chunk);
            } // Định dạng đoạn văn.
            else {
                $chunk = "<p>$chunk</p>";
            }
        }
        $text = implode("\n\n", $chunks);

        // Định dạng nội dung nội tuyến.
        $text = preg_replace("|__(.*?)__|", '<strong>$1</strong>', $text);
        $text = preg_replace("|\*\*(.*?)\*\*|", '<strong>$1</strong>', $text);
        $text = preg_replace("|_(.*?)_|", '<em>$1</em>', $text);
        $text = preg_replace("|\*(.*?)\*|", '<em>$1</em>', $text);

        return $text;
    }
}


/**
 * Client code có thể thuộc website hiển thị nội dung do người dùng tạo. Vì nó làm việc với formatter qua interface Component, nó không cần biết nhận component đơn giản hay component đã trang trí.
 */
function displayCommentAsAWebsite(InputFormat $format, string $text)
{
    // ..

    echo $format->formatText($text);

    // ..
}

/**
 * Input formatter hữu ích khi xử lý nội dung do người dùng tạo. Hiển thị nguyên trạng nội dung có thể nguy hiểm, nhất là khi người dùng ẩn danh được phép đăng bình luận. Website có thể nhận liên kết rác hoặc bị tấn công XSS.
 */
$dangerousComment = <<<HERE
Xin chào! Bài viết hay!
Hãy ghé thăm <a href='https://example.invalid/'>trang chủ</a>.
<script src="https://example.invalid/script.js">
  performXSSAttack();
</script>
HERE;

/**
 * Render bình luận nguyên trạng (không an toàn).
 */
$naiveInput = new TextInput();
echo "Website hiển thị bình luận không lọc (không an toàn):\n";
displayCommentAsAWebsite($naiveInput, $dangerousComment);
echo "\n\n\n";

/**
 * Render văn bản thuần đã escape cho HTML text context.
 */
$filteredInput = new PlainTextFilter($naiveInput);
echo "Website hiển thị văn bản thuần đã escape HTML:\n";
displayCommentAsAWebsite($filteredInput, $dangerousComment);
echo "\n\n\n";


/**
 * Có thể xếp chồng nhiều định dạng đầu vào bằng Decorator để kiểm soát chi tiết nội dung render.
 */
$dangerousForumPost = <<<HERE
# Chào mừng

Đây là bài đăng đầu tiên của tôi trên diễn đàn **tuyệt đẹp** forum.

<script src="https://example.invalid/script.js">
  performXSSAttack();
</script>
HERE;

/**
 * Render bài đăng nguyên trạng (không an toàn, không định dạng).
 */
$naiveInput = new TextInput();
echo "Website hiển thị bài đăng diễn đàn không lọc và định dạng (không an toàn, khó đọc):\n";
displayCommentAsAWebsite($naiveInput, $dangerousForumPost);
echo "\n\n\n";

/**
 * Định dạng Markdown cơ bản. HTML đầu vào được escape; đây không phải parser Markdown đầy đủ hay bộ lọc XSS.
 */
$text = new TextInput();
$markdown = new MarkdownFormat($text);
$filteredInput = new DangerousHTMLTagsFilter($markdown);
echo "Website hiển thị bài đăng diễn đàn sau khi chuyển đổi cú pháp Markdown" .
    " (HTML đầu vào đã escape; không dùng làm bộ lọc XSS):\n";
displayCommentAsAWebsite($filteredInput, $dangerousForumPost);
echo "\n\n\n";

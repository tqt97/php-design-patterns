<?php

namespace tqt97\Facade\Practical;

/**
 * Design Pattern Facade.
 * Mục đích: Cung cấp giao diện đơn giản cho một hệ thống con phức tạp.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * MÔ PHỎNG HỌC TẬP: các lời gọi YouTube/FFmpeg bên dưới đều là placeholder được chú thích, không thực sự tải hay chuyển đổi video.
 */
class YouTubeDownloader
{
   protected $youtube;
   protected $ffmpeg;

   /**
    * Facade hữu ích khi có thể quản lý vòng đời của subsystem mà nó sử dụng.
    */
   public function __construct(string $youtubeApiKey)
   {
      $this->youtube = new YouTube($youtubeApiKey);
      $this->ffmpeg = new FFMpeg();
   }

   /**
    * Facade cung cấp phương thức đơn giản để tải video và mã hóa sang định dạng đích. Để ví dụ gọn hơn, mã thực tế được chú thích.
    */
   public function downloadVideo(string $url): void
   {
        echo "[Mô phỏng] Đang lấy metadata video từ YouTube...\n";
      // $title = $this->youtube->fetchVideo($url)->getTitle();
      echo "Đang lưu video vào tệp tạm...\n";
      // $this->youtube->saveAs($url, "video.mpg");

      echo "Đang xử lý video nguồn...\n";
      // $video = $this->ffmpeg->open('video.mpg');
      echo "Đang chuẩn hóa và thu nhỏ kích thước video...\n";
      // $video
      //     ->filters()
      //     ->resize(new FFMpeg\Coordinate\Dimension(320, 240))
      //     ->synchronize();
      echo "Đang chụp ảnh xem trước...\n";
      // $video
      //     ->frame(FFMpeg\Coordinate\TimeCode::fromSeconds(10))
      //     ->save($title . 'frame.jpg');
      echo "Đang lưu video ở các định dạng đích...\n";
      // $video
      //     ->save(new FFMpeg\Format\Video\X264(), $title . '.mp4')
      //     ->save(new FFMpeg\Format\Video\WMV(), $title . '.wmv')
      //     ->save(new FFMpeg\Format\Video\WebM(), $title . '.webm');
        echo "[Mô phỏng] Quy trình minh họa đã kết thúc; không có video nào được tải hoặc chuyển đổi.\n";
   }
}

/**
 * Subsystem YouTube API.
 */
class YouTube
{
   public function fetchVideo(): string
   {
      /* ... */
   }

   public function saveAs(string $path): void
   {
      /* ... */
   }

   // ...các phương thức và lớp khác...
}

/**
 * Subsystem FFmpeg (thư viện chuyển đổi video và âm thanh phức tạp).
 */
class FFMpeg
{
   public static function create(): FFMpeg
   {
      /* ... */
   }

   public function open(string $video): void
   {
      /* ... */
   }

   // ...các phương thức và lớp khác...
}

class FFMpegVideo
{
   public function filters(): self
   {
      /* ... */
   }

   public function resize(): self
   {
      /* ... */
   }

   public function synchronize(): self
   {
      /* ... */
   }

   public function frame(): self
   {
      /* ... */
   }

   public function save(string $path): self
   {
      /* ... */
   }

   // ...các phương thức và lớp khác...
}


/**
 * Client code không phụ thuộc vào lớp subsystem. Thay đổi bên trong subsystem không ảnh hưởng client code; chỉ cần cập nhật Facade.
 */
function clientCode(YouTubeDownloader $facade)
{
   // ...

   $facade->downloadVideo("https://www.youtube.com/watch?v=QH2-TGUlwu4");

   // ...
}

$facade = new YouTubeDownloader("APIKEY-XXXXXXXXX");
clientCode($facade);

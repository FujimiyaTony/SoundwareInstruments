<?php
// data.php — Fixed: removed session_start() (not a data file's responsibility)
// Include this file wherever you need the $products array.

$products = [
    [
        'id' => 1,
        'name' => 'Đàn guitar acoustic Fender CD-140SCE',
        'brand' => 'Fender',
        'price' => 10010000,
        'original_price' => 11122222,
        'category' => 'acoustic-guitar',
        'image' => 'guitar1.jpg',           // ảnh đại diện sản phẩm
        'rating' => 4.5,
        'reviews' => 88,
        'stock' => 20,
        'discount' => 10,
        'description' => '
            <p>Đàn guitar acoustic Fender CD-140SCE được cải tiến so với thế hệ trước với sự nâng cấp hệ thống điện tử từ Fishman® Presys, mặt sau và bên hông bằng gỗ rosewood và thêm một vỏ hộp. Kiểu single-cutaway dreadnought kết hợp với mặt trước bằng gỗ solid spruce mang đến âm thanh ấm áp. Cổ đàn dễ chơi và cảm giác thoải mái cho tất cả các phong cách chơi. CD-140SCE đã sẵn sàng cho bất cứ bản nhạc nào, cho dù bạn ở nhà hay trên sân khấu.</p>

            <h3>Dáng đàn single-cutaway dreadnought</h3>
            <p>Đàn guitar CD-140SCE có dáng single-cutaway dreadnought (hay còn gọi là dáng D khuyết). Thùng đàn lớn cho tiếng đàn guitar to, ấm và đầy hơn, phù hợp cho các bạn chơi đệm và dùng pick, sử dụng đàn trong các buổi đi chơi dã ngoại.</p>

            <https://vietthuong.vn/upload/content/images/Fender/fender-cd-140sce-0970213321-01.jpg>
            <p style="text-align: center; margin: 20px 0;">
                <img src="images/guitar1-detail.jpg" alt="Fender CD-140SCE" style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            </p>

            <h3>Mặt trước đàn bằng gỗ spruce rắn chắc</h3>
            <p>Spruce là loại gỗ có độ bền và độ dẻo dai cao, được sử dụng rất phổ biến để làm soundboard đàn. Đặc tính của gỗ Spruce là rất cứng và nhẹ, chính vì vậy đây cũng là loại gỗ có tốc độ truyền âm thanh, độ vang rất cao...</p>

            <!-- Bạn có thể chèn thêm nhiều ảnh khác nếu cần -->
        ',
    ],
    [
        'id' => 2, 'name' => 'Fender California Redondo Player Dreadnought Acoustic',
        'brand' => 'Fender', 'price' => 9680000, 'original_price' => 10755555,
        'category' => 'acoustic-guitar', 'image' => 'guitar2.jpg',
        'rating' => 4.5, 'reviews' => 64, 'stock' => 15, 'discount' => 10,
        'description' => '🎶 Tổng quan
Fender California Redondo Player là cây guitar acoustic-electric thuộc dòng California Series, nổi bật với thiết kế hiện đại lấy cảm hứng từ guitar điện Fender.',
    ],
    [
        'id' => 3, 'name' => 'Fender Ltd Ed American Acoustasonic Stratocaster',
        'brand' => 'Fender', 'price' => 87120000, 'original_price' => 96800000,
        'category' => 'electronic-guitar', 'image' => 'guitar3.jpg',
        'rating' => 4.8, 'reviews' => 42, 'stock' => 5, 'discount' => 10,
        'description' => '🎶 Tổng quan
Đây là một cây guitar điện-acoustic tiên tiến từ Fender kết hợp thiết kế Stratocaster cổ điển với công nghệ âm thanh hiện đại.',
    ],
    [
        'id' => 4, 'name' => 'Fender Limited Edition FA-15 3/4 Size Steel String Acoustic',
        'brand' => 'Fender', 'price' => 4400000, 'original_price' => 4888888,
        'category' => 'acoustic-guitar', 'image' => 'guitar4.jpg',
        'rating' => 4.3, 'reviews' => 110, 'stock' => 30, 'discount' => 10,
        'description' => '🎶 Tổng quan
Chiếc guitar Fender FA-15 3/4 Size Steel String Acoustic là một cây đàn acoustic kích thước nhỏ (¾ size) được thiết kế đặc biệt, phù hợp cho người mới bắt đầu, trẻ em và người có bàn tay nhỏ.',
    ],
    [
        'id' => 5, 'name' => 'Ibanez AVD10-BVS Artwood Vintage Thermo Aged Acoustic',
        'brand' => 'Ibanez', 'price' => 12870000, 'original_price' => 14300000,
        'category' => 'acoustic-guitar', 'image' => 'guitar5.jpg',
        'rating' => 4.6, 'reviews' => 55, 'stock' => 10, 'discount' => 10,
        'description' => '🎶 Tổng quan
Ibanez AVD10 mang phong cách vintage với công nghệ Thermo Aged giúp âm thanh già dặn như đàn cũ ngay từ khi mới mua.',
    ],
    [
        'id' => 6, 'name' => 'Yamaha FX370C Acoustic Guitar',
        'brand' => 'Yamaha', 'price' => 5500000, 'original_price' => 6111111,
        'category' => 'acoustic-guitar', 'image' => 'guitar6.jpg',
        'rating' => 4.4, 'reviews' => 132, 'stock' => 25, 'discount' => 10,
        'description' => '🎶 Tổng quan
Yamaha FX370C là cây guitar acoustic-electric giá tốt từ thương hiệu Yamaha, phù hợp cho người mới học và chơi ở nhà.',
    ],
    [
        'id' => 7, 'name' => 'Casio PX-S1100 Digital Piano',
        'brand' => 'Casio', 'price' => 15000000, 'original_price' => 16666666,
        'category' => 'electronic-piano', 'image' => 'piano1.jpg',
        'rating' => 4.5, 'reviews' => 77, 'stock' => 12, 'discount' => 10,
        'description' => '🎶 Tổng quan
Casio PX-S1100 thuộc dòng Privia, thiết kế siêu mỏng nhẹ với 88 phím cân nặng và âm thanh AiF Sound Source chân thực.',
    ],
    [
        'id' => 8, 'name' => 'Yamaha P-125 Digital Piano',
        'brand' => 'Yamaha', 'price' => 12500000, 'original_price' => 13888888,
        'category' => 'electronic-piano', 'image' => 'piano2.jpg',
        'rating' => 4.6, 'reviews' => 98, 'stock' => 18, 'discount' => 10,
        'description' => '🎶 Tổng quan
Yamaha P-125 là dòng đàn piano điện portable phổ biến nhất của Yamaha với 88 phím GHC và âm thanh CFX Grand.',
    ],
    [
        'id' => 9, 'name' => 'Roland FP-90X Professional Stage Piano',
        'brand' => 'Roland', 'price' => 28000000, 'original_price' => 31111111,
        'category' => 'electronic-piano', 'image' => 'piano3.jpg',
        'rating' => 4.9, 'reviews' => 33, 'stock' => 6, 'discount' => 10,
        'description' => '🎶 Tổng quan
Roland FP-90X là cây đàn piano điện chuyên nghiệp hàng đầu của Roland với phím PHA-50 và âm thanh ModelExpansion.',
    ],
    [
        'id' => 10, 'name' => 'Korg B2 88-Key Digital Piano',
        'brand' => 'Korg', 'price' => 8900000, 'original_price' => 9888888,
        'category' => 'electronic-piano', 'image' => 'piano4.jpg',
        'rating' => 4.5, 'reviews' => 88, 'stock' => 20, 'discount' => 10,
        'description' => '🎶 Tổng quan
Đàn Piano Điện Korg B2 là cây digital piano 88 phím thuộc dòng B2 của Korg — lựa chọn tuyệt vời cho người mới học.',
    ],
    [
        'id' => 11, 'name' => 'Taylor 814ce Acoustic Guitar',
        'brand' => 'Taylor', 'price' => 35000000, 'original_price' => 38888888,
        'category' => 'acoustic-guitar', 'image' => 'guitar7.jpg',
        'rating' => 4.9, 'reviews' => 45, 'stock' => 4, 'discount' => 10,
        'description' => '🎶 Tổng quan
Taylor 814CE Acoustic‑Electric Guitar là một trong những cây đàn acoustic-electric nổi bật nhất của Taylor Guitars, thuộc dòng 800 Series.',
    ],
    [
        'id' => 12, 'name' => 'Martin D-45 Acoustic Guitar',
        'brand' => 'Martin', 'price' => 50000000, 'original_price' => 55555555,
        'category' => 'acoustic-guitar', 'image' => 'guitar8.jpg',
        'rating' => 5.0, 'reviews' => 22, 'stock' => 2, 'discount' => 10,
        'description' => '🎶 Tổng quan
Martin D‑45 Standard Series là biểu tượng đỉnh cao trong dòng đàn acoustic dreadnought của Martin Guitar.',
    ],
];
?>
<?php
$locationIntroductions = [
    1 => 'Khe Sanh là điểm đến dành cho những ai muốn tìm hiểu lịch sử và khám phá cảnh sắc miền núi phía tây Quảng Trị. Nơi đây mang vẻ yên bình, gần gũi với núi rừng và lưu giữ nhiều câu chuyện đáng nhớ về vùng đất Hướng Hóa.',
    2 => 'Sân bay Tà Cơn gắn với những dấu mốc quan trọng của chiến trường Khe Sanh. Đến đây, du khách có thể tham quan di tích, tìm hiểu thêm về lịch sử và cảm nhận không khí trầm lắng của một địa danh từng ghi dấu nhiều sự kiện.',
    3 => 'Khu vực điện gió AMACAO gây ấn tượng với những trụ turbine nổi bật giữa núi đồi Khe Sanh. Đây là nơi thích hợp để ngắm cảnh, chụp ảnh và cảm nhận vẻ đẹp rộng mở của vùng đất miền tây Quảng Trị.',
    4 => 'Rừng Phong Hương đem lại một khoảng xanh yên tĩnh giữa thiên nhiên Hướng Hóa. Du khách có thể thong thả ngắm cảnh rừng, tận hưởng bầu không khí trong lành và khám phá nét đẹp mộc mạc của vùng núi Quảng Trị.',
    5 => 'Thành cổ Quảng Trị là địa danh lịch sử gắn với những năm tháng chiến tranh khốc liệt. Ghé thăm nơi đây, du khách có dịp tìm hiểu thêm về quá khứ, tưởng nhớ những người đã hy sinh và cảm nhận sự trang nghiêm của di tích.',
    6 => 'Địa đạo Vịnh Mốc là công trình đặc biệt gắn liền với cuộc sống của người dân trong thời chiến. Khi tham quan, du khách có thể tìm hiểu cách người dân sinh hoạt dưới lòng đất và hiểu thêm về tinh thần bền bỉ của người dân Vĩnh Linh.',
    7 => 'Thánh địa La Vang là điểm hành hương quen thuộc tại Hải Lăng, thu hút nhiều người đến tham quan và cầu nguyện. Khuôn viên rộng rãi, không khí thanh bình tạo nên một điểm dừng chân nhẹ nhàng trong hành trình khám phá Quảng Trị.',
    8 => 'Biển Cửa Tùng là điểm đến phù hợp để ngắm biển và nghỉ ngơi bên bờ biển Vĩnh Linh. Du khách có thể dạo chơi, tận hưởng gió biển và khám phá vẻ đẹp bình dị của vùng duyên hải Quảng Trị.',
    9 => 'Thác Tà Puồng nằm giữa cảnh quan núi rừng Hướng Phùng, mang đến cảm giác gần gũi với thiên nhiên. Đây là nơi dành cho du khách yêu thích cảnh thác, không khí mát lành và những chuyến đi khám phá miền núi.',
    10 => 'Nhà tù Lao Bảo là di tích lịch sử giúp du khách tìm hiểu thêm về một giai đoạn nhiều biến động của vùng đất Quảng Trị. Những dấu tích còn lại gợi nhắc các câu chuyện trong quá khứ và làm cho chuyến tham quan thêm ý nghĩa.',
];
?>

<main class="container home-page locations-page">
    <section class="home-section">
        <div class="location-page-header">
            <a class="location-back" href="<?= e(url('/')) ?>" aria-label="Quay lại trang chủ">←</a>
            <h1>Địa điểm nổi bật</h1>
        </div>

        <?php if (empty($featuredLocations)): ?>
            <p class="alert alert-light text-center">Chưa có địa điểm nào. Bạn hãy thêm tour vào cơ sở dữ liệu.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($featuredLocations as $tour): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <article class="card home-card h-100 border-0">
                            <img src="<?= e(asset($tour['image'])) ?>" alt="<?= e($tour['tour_name']) ?>">
                            <div class="card-body px-0 py-2">
                                <h2 class="card-title fs-6 mb-1"><?= e($tour['tour_name']) ?></h2>
                                <p class="card-address small mb-1"><?= e($tour['location']) ?></p>
                                <p class="location-summary small text-secondary mb-1"><?= e($locationIntroductions[$tour['id']] ?? $tour['description'] ?? 'Đây là một điểm đến thú vị tại Quảng Trị, nơi du khách có thể tham quan và khám phá cảnh sắc địa phương.') ?></p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

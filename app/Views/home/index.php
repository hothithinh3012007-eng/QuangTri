<main class="container home-page">
    <!-- Hiển thị ảnh banner và các nút chuyển ảnh -->
    <section class="home-banner" id="home-slider" aria-label="Ảnh địa điểm nổi bật">
        <?php if (!empty($slides)): ?>
            <!-- Lặp qua danh sách ảnh để tạo các ảnh trong banner -->
            <?php foreach ($slides as $index => $tour): ?>
                <img
                    class="slide-image <?= $index === 0 ? 'active' : '' ?>"
                    src="<?= e(asset($tour['image'])) ?>"
                    alt="<?= e($tour['tour_name']) ?>"
                    <?= $index === 0 ? '' : 'loading="lazy"' ?>
                >
            <?php endforeach; ?>

            <!-- Tạo một nút nhỏ tương ứng với mỗi ảnh -->
            <div class="banner-dots">
                <?php foreach ($slides as $index => $tour): ?>
                    <button
                        type="button"
                        class="slide-dot <?= $index === 0 ? 'active' : '' ?>"
                        aria-label="Xem ảnh <?= $index + 1 ?>"
                        data-slide="<?= $index ?>"
                    ></button>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="alert alert-light text-center">Chưa có ảnh địa điểm để trình chiếu.</p>
        <?php endif; ?>
    </section>

    <section class="home-section" id="diem-noi-bat">
        <div class="home-section-heading">
            <!-- Đổi tiêu đề nếu người dùng đang tìm kiếm -->
            <h1><?= $searchQuery !== '' ? 'Kết quả tìm kiếm' : 'Những địa điểm nổi bật' ?></h1>
        </div>

        <!-- Nếu không có địa điểm thì báo cho người dùng -->
        <?php if (empty($featuredLocations)): ?>
            <p class="alert alert-light text-center">Không tìm thấy địa điểm phù hợp.</p>
        <?php else: ?>
            <div class="row g-3">
                <!-- Hiển thị từng địa điểm thành một thẻ -->
                <?php foreach ($featuredLocations as $tour): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <article class="card home-card h-100 border-0">
                            <img src="<?= e(asset($tour['image'])) ?>" alt="<?= e($tour['tour_name']) ?>">
                            <div class="card-body px-0 py-2">
                                <h2 class="card-title fs-6 mb-1"><?= e($tour['tour_name']) ?></h2>
                                <p class="card-address small mb-1">Địa chỉ: <?= e($tour['location']) ?></p>
                                <p class="small text-secondary mb-1"><?= e($tour['description'] ?? 'Cùng khám phá địa điểm thú vị tại Quảng Trị.') ?></p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="home-section" id="tour-noi-bat">
        <div class="home-section-heading">
            <h2><?= $searchQuery !== '' ? 'Tour phù hợp' : 'Những tour nổi bật' ?></h2>
        </div>

        <!-- Kiểm tra có tour để hiển thị hay không -->
        <?php if (empty($featuredTours)): ?>
            <p class="alert alert-light text-center">Chưa có tour để hiển thị.</p>
        <?php else: ?>
            <div class="row g-3">
                <!-- Hiển thị thông tin từng tour -->
                <?php foreach ($featuredTours as $tour): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <article class="card home-card h-100 border-0">
                            <img src="<?= e(asset($tour['image'])) ?>" alt="<?= e($tour['tour_name']) ?>">
                            <div class="card-body px-0 py-2">
                                <h2 class="card-title fs-6 mb-1"><?= e($tour['tour_name']) ?></h2>
                                <p class="card-address small mb-1">Địa chỉ: <?= e($tour['location']) ?></p>
                                <p class="small mb-1">Thời gian: <?= e($tour['duration']) ?></p>
                                <p class="tour-date small mb-1">
                                    Ngày khởi hành:
                                    <?php if (!empty($tour['departure_date'])): ?>
                                        <?= e(date('d/m/Y', strtotime($tour['departure_date']))) ?>
                                    <?php else: ?>
                                        Chưa có lịch
                                    <?php endif; ?>
                                </p>
                                <p class="card-price small mb-1">
                                    Giá:
                                    <?php if (isset($tour['price']) && $tour['price'] !== null): ?>
                                        <?= e(number_format((float) $tour['price'], 0, ',', '.')) ?> đ
                                    <?php else: ?>
                                        Liên hệ
                                    <?php endif; ?>
                                </p>
                                <a class="btn btn-link link-success fw-bold text-decoration-none p-0 mt-2" href="<?= e(url('/tours/' . (int) $tour['id'])) ?>">Xem chi tiết <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<!-- Phần JavaScript điều khiển banner ảnh -->
<script>
    // Lấy banner, danh sách ảnh và các nút chuyển ảnh
    const slider = document.getElementById('home-slider');
    const slideImages = slider.querySelectorAll('.slide-image');
    const slideDots = slider.querySelectorAll('.slide-dot');
    let currentSlide = 0;

    // Ẩn ảnh hiện tại và bật ảnh được chọn
    function showSlide(index) {
        slideImages[currentSlide].classList.remove('active');
        slideDots[currentSlide].classList.remove('active');
        currentSlide = index;
        slideImages[currentSlide].classList.add('active');
        slideDots[currentSlide].classList.add('active');
    }

    // Bấm nút nào thì chuyển đến ảnh tương ứng
    slideDots.forEach(function (dot, index) {
        dot.addEventListener('click', function () {
            showSlide(index);
        });
    });

    // Tự chuyển ảnh sau 5 giây nếu banner có nhiều ảnh
    if (slideImages.length > 1) {
        setInterval(function () {
            const nextSlide = (currentSlide + 1) % slideImages.length;
            showSlide(nextSlide);
        }, 5000);
    }
</script>

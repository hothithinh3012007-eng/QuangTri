<main class="container home-page tour-page">
    <section class="tour-section">
        <h1 class="tour-page-title">Những tour nổi bật</h1>

        <form class="tour-filter-form row g-3 align-items-end" action="<?= e(url('/tours')) ?>" method="get">
            <div class="col-12 col-md-6 col-lg-4">
                <label class="form-label" for="tour-query">Tìm tour</label>
                <input class="form-control" id="tour-query" type="search" name="q" value="<?= e($tourFilters['q']) ?>" placeholder="Tên tour hoặc từ khóa">
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label class="form-label" for="tour-location">Địa điểm</label>
                <select class="form-select" id="tour-location" name="location">
                    <option value="">Tất cả địa điểm</option>
                    <?php foreach ($tourFilterOptions['locations'] as $location): ?>
                        <option value="<?= e($location) ?>" <?= $tourFilters['location'] === $location ? 'selected' : '' ?>><?= e($location) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label class="form-label" for="tour-category">Danh mục</label>
                <select class="form-select" id="tour-category" name="category">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($tourFilterOptions['categories'] as $category): ?>
                        <option value="<?= e((string) $category['id']) ?>" <?= $tourFilters['category'] === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-2 d-flex gap-2">
                <button class="btn btn-success flex-grow-1" type="submit">Lọc tour</button>
                <?php if ($tourFilters['q'] !== '' || $tourFilters['location'] !== '' || $tourFilters['category'] !== ''): ?>
                    <a class="btn btn-outline-secondary" href="<?= e(url('/tours')) ?>">Xóa</a>
                <?php endif; ?>
            </div>
        </form>

        <?php if (empty($featuredTours)): ?>
            <p class="alert alert-light text-center">Không tìm thấy tour phù hợp. Hãy thử đổi từ khóa hoặc bộ lọc.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($featuredTours as $tour): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <article class="card home-card tour-card h-100 border-0">
                            <img src="<?= e(asset($tour['image'])) ?>" alt="<?= e($tour['tour_name']) ?>">
                            <div class="card-body px-0 py-2">
                                <h2 class="card-title fs-6 mb-1"><?= e($tour['tour_name']) ?></h2>
                                <p class="card-address small mb-1">Địa chỉ: <?= e($tour['location']) ?></p>

                                <p class="tour-date small mb-1">
                                    Ngày khởi hành:
                                    <?php if (!empty($tour['departure_date'])): ?>
                                        <?= e(date('d/m/Y', strtotime($tour['departure_date']))) ?>
                                    <?php else: ?>
                                        Chưa có ngày
                                    <?php endif; ?>
                                </p>

                                <p class="tour-price small mb-1">
                                    Giá:
                                    <?php if ($tour['price'] !== null): ?>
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

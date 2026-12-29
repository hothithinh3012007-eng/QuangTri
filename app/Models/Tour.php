<?php

class Tour
{
    public function getById(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM tour WHERE id = :id');
        $statement->execute(['id' => $id]);
        $tour = $statement->fetch(PDO::FETCH_ASSOC);

        return $tour ?: null;
    }

    public function getDepartures(int $tourId): array
    {
        $statement = Database::connection()->prepare(
            "SELECT * FROM departure WHERE tour_id = :tour_id AND status = 'open' AND departure_date >= CURDATE() ORDER BY departure_date"
        );
        $statement->execute(['tour_id' => $tourId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getItinerary(int $tourId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT * FROM itinerary WHERE tour_id = :tour_id ORDER BY day_number, id'
        );
        $statement->execute(['tour_id' => $tourId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllTours()
    {
        $db = Database::connection();
        $tours = $db->query('SELECT * FROM tour ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);

        // Thêm lịch khởi hành gần nhất vào từng tour
        for ($i = 0; $i < count($tours); $i++) {
            $tourId = $tours[$i]['id'];
            $statement = $db->prepare(
                "SELECT departure_date, price FROM departure
                 WHERE tour_id = :tour_id
                 AND status = 'open'
                 AND departure_date >= CURDATE()
                 ORDER BY departure_date
                 LIMIT 1"
            );
            $statement->execute(['tour_id' => $tourId]);
            $departure = $statement->fetch(PDO::FETCH_ASSOC);

            $tours[$i]['departure_date'] = $departure['departure_date'] ?? null;
            $tours[$i]['price'] = $departure['price'] ?? null;
        }

        return $tours;
    }

    public function getToursWithDeparture(array $filters = []): array
    {
        $db = Database::connection();
        $search = trim((string) ($filters['q'] ?? ''));
        $location = trim((string) ($filters['location'] ?? ''));
        $category = trim((string) ($filters['category'] ?? ''));

        // Lấy danh sách tour từ bảng tour
        $tours = $db->query('SELECT * FROM tour ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        $filteredTours = [];

        // Lọc tour theo thông tin người dùng đã nhập
        foreach ($tours as $tour) {
            if ($search !== '') {
                $found = stripos($tour['tour_name'], $search) !== false
                    || stripos($tour['location'], $search) !== false
                    || stripos($tour['description'] ?? '', $search) !== false;

                if (!$found) {
                    continue;
                }
            }

            if ($location !== '' && $tour['location'] !== $location) {
                continue;
            }

            if ($category !== '' && (string) $tour['category_id'] !== $category) {
                continue;
            }

            $filteredTours[] = $tour;
        }

        // Tìm lịch khởi hành gần nhất của từng tour
        for ($i = 0; $i < count($filteredTours); $i++) {
            $statement = $db->prepare(
                "SELECT departure_date, price FROM departure
                 WHERE tour_id = :tour_id AND status = 'open'
                 AND departure_date >= CURDATE()
                 ORDER BY departure_date LIMIT 1"
            );
            $statement->execute(['tour_id' => $filteredTours[$i]['id']]);
            $departure = $statement->fetch(PDO::FETCH_ASSOC);

            $filteredTours[$i]['departure_date'] = $departure['departure_date'] ?? null;
            $filteredTours[$i]['price'] = $departure['price'] ?? null;
        }

        return $filteredTours;
    }

    public function getFilterOptions(): array
    {
        $db = Database::connection();
        return [
            'locations' => $db->query('SELECT DISTINCT location FROM tour WHERE location <> \'\' ORDER BY location')->fetchAll(PDO::FETCH_COLUMN),
            'categories' => $db->query('SELECT id, category_name FROM category ORDER BY category_name')->fetchAll(PDO::FETCH_ASSOC),
        ];
    }

}

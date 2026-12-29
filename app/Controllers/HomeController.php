<?php

class HomeController
{
    public function index()
    {
        // Lấy tất cả dữ liệu tour từ Model
        $tourModel = new Tour();
        $tours = $tourModel->getAllTours();

        $searchQuery = trim($_GET['q'] ?? '');
        if ($searchQuery !== '') {
            $tours = array_filter($tours, function ($tour) use ($searchQuery) {
                return stripos($tour['tour_name'], $searchQuery) !== false
                    || stripos($tour['location'], $searchQuery) !== false;
            });
            $tours = array_values($tours);
        }

        // Ba dữ liệu đầu dùng cho mục địa điểm
        $featuredLocations = array_slice($tours, 0, 3);

        // Gửi danh sách tour sang trang chủ
        $featuredTours = array_slice($tours, 3, 3);

        // Gửi dữ liệu sang giao diện trang chủ
        render('home/index', [
            'title' => 'Trang chủ',
            'activePage' => 'home',
            'searchQuery' => $searchQuery,
            'slides' => array_slice($tours, 0, 3),
            'featuredLocations' => $featuredLocations,
            'featuredTours' => $featuredTours,
        ]);
    }

    public function locations()
    {
        $tourModel = new Tour();
        $tours = $tourModel->getAllTours();

        render('locations/index', [
            'title' => 'Địa điểm du lịch',
            'activePage' => 'locations',
            'featuredLocations' => $tours,
        ]);
    }
}

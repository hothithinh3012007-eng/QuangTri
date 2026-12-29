<?php

declare(strict_types=1);

class TourController
{
    public function index(): void
    {
        $tourModel = new Tour();
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'location' => trim((string) ($_GET['location'] ?? '')),
            'category' => trim((string) ($_GET['category'] ?? '')),
        ];
        $tours = $tourModel->getToursWithDeparture($filters);
        $options = $tourModel->getFilterOptions();

        render('tours/index', [
            'title' => 'Tour nổi bật',
            'activePage' => 'tours',
            'featuredTours' => $tours,
            'tourFilters' => $filters,
            'tourFilterOptions' => $options,
        ]);
    }

    public function show(int $id): void
    {
        $tourModel = new Tour();
        $tour = $tourModel->getById($id);
        if (!$tour) {
            http_response_code(404);
            render('errors/404', ['title' => 'Không tìm thấy tour']);
            return;
        }

        render('tours/show', [
            'title' => $tour['tour_name'],
            'activePage' => 'tours',
            'tour' => $tour,
            'departures' => $tourModel->getDepartures($id),
            'itinerary' => $tourModel->getItinerary($id),
        ]);
    }

}

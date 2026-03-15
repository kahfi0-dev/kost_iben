<?php

namespace App\Http\Controllers;

use App\Interface\BoardingHouseRepositoryInterface;
use App\Interface\CategoryRepositoryInterface;
use App\Interface\CityRepositoryInterface;
use App\Repositories\BoardingHouseRepository;
use App\Repositories\CategoryRepository;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private CityRepositoryInterface $cityRepository;
    private CategoryRepositoryInterface $categoryRepository;
    private BoardingHouseRepositoryInterface $boardingHouseRepository;

    public function __construct(
        CityRepositoryInterface $cityRepository,
        CategoryRepositoryInterface $categoryRepository,
        BoardingHouseRepositoryInterface $boardingHouseRepository,
    ) {
        $this->cityRepository = $cityRepository;
        $this->categoryRepository = $categoryRepository;
        $this->boardingHouseRepository = $boardingHouseRepository;
    }

    public function index(Request $request)
    {
        $search = $request->search;
        $city = $request->city;
        $category = $request->category;

        $boardingHouses = $this->boardingHouseRepository->getAllBoardingHouses(
            $search,
            $city,
            $category,
        );
        $categories = $this->categoryRepository->getAllCategories();
        $recommendedBoardingHouse = $this->boardingHouseRepository->getRecommendedBoardingHouse();
        $cities = $this->cityRepository->getAllCities();
        $bestByRating = $this->boardingHouseRepository->getBestByRating(5);

        return view(
            'pages.home',
            compact(
                'categories',
                'recommendedBoardingHouse',
                'boardingHouses',
                'bestByRating',
                'cities',
            ),
        );
    }
}

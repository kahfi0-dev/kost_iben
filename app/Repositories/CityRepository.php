<?php

namespace App\Repositories;

use App\Interface\CityRepositoryInterface;
use App\Models\City;

class CityRepository implements CityRepositoryInterface
{
    public function getAllCities()
    {
        return City::withCount('boardingHouses')->get();
    }

    public function getCityBySlug($slug)
    {
        return City::withCount('boardingHouses')->where('slug', $slug)->first();
    }
}

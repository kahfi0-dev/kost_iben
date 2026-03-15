<?php

namespace App\Repositories;

use App\Interface\BoardingHouseRepositoryInterface;
use App\Models\BoardingHouse;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;

class BoardingHouseRepository implements BoardingHouseRepositoryInterface
{
    public function getAllBoardingHouses($search = null, $city = null, $category = null)
    {
        $query = BoardingHouse::query()
            ->with(['city', 'category'])
            ->when($search, function (Builder $query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->when($city, function (Builder $query) use ($city) {
                $query->whereHas('city', function (Builder $query) use ($city) {
                    $query->where('slug', $city);
                });
            })
            ->when($category, function (Builder $query) use ($category) {
                $query->whereHas('category', function (Builder $query) use ($category) {
                    $query->where('slug', $category);
                });
            })
            ->latest()
            ->get();
    }

    // Menampilkan 5 kost teratas
    public function getRecommendedBoardingHouse($limit = 5)
    {
        return BoardingHouse::query()
            ->with(['city', 'category', 'testimonials'])
            ->withCount(['transactions', 'testimonials'])
            ->withAvg('testimonials', 'rating')
            ->withSum('rooms', 'capacity')
            ->withCount([
                'rooms as available_rooms' => function ($query) {
                    $query->where('is_available', true);
                    // atau kalau pake status: ->where('is_booked', false);
                },
            ])
            ->orderBy('transactions_count', 'desc')
            ->take($limit)
            ->get();
    }

    // Menampilkan kost berdasarkan city yg dipilih
    public function getBoardingHouseByCitySlug($slug)
    {
        return BoardingHouse::query()
            ->with(['city', 'category'])
            ->whereHas('city', function (Builder $query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->latest()
            ->get();
    }

    // Menampilkan kost berdasarkan category yg dipilih
    public function getBoardingHouseByCategorySlug($slug)
    {
        return BoardingHouse::query()
            ->with(['city', 'category'])
            ->withSum('rooms', 'capacity')
            ->whereHas('category', function (Builder $query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->latest()
            ->get();
    }

    //detail kost
    public function getBoardingHouseBySlug($slug)
    {
        return BoardingHouse::query()
            ->with(['city', 'category', 'rooms.roomImages', 'testimonials'])
            ->withAvg('testimonials', 'rating')
            ->withSum('rooms', 'capacity')
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function getBestByRating($limit = 5)
    {
        return BoardingHouse::query()
            ->with(['city', 'category', 'testimonials'])
            ->withAvg('testimonials', 'rating')
            ->withCount('testimonials')
            ->withSum('rooms', 'capacity')
            ->orderByDesc('testimonials_avg_rating')
            ->take($limit)
            ->get();
    }

    public function getBoardingHouseRoomById($id)
    {
        return Room::find($id);
    }
}

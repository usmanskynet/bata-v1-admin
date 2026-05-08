<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerResource;
use App\Models\Banner;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BannerController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $banners = Banner::query()->latest()->get();

        return BannerResource::collection($banners)->additional([
            'success' => true,
            'message' => $banners->isEmpty()
                ? 'No banners found.'
                : 'Banners fetched successfully.',
        ]);
    }
}

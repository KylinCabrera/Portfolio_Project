<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\PortfolioAccessMiddleware;

Route::get('/', [PortfolioController::class, 'index'])->middleware(PortfolioAccessMiddleware::class);
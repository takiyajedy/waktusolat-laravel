<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WaktuSolatController;


Route::get('/', [WaktuSolatController::class, 'index'])->name('home');
Route::get('/api/prayer-times', [WaktuSolatController::class, 'getPrayerTimes'])->name('api.prayer-times');
Route::get('/api/zones', [WaktuSolatController::class, 'getZones'])->name('api.zones');

Route::get('/waktu-solat/gps', [WaktuSolatController::class, 'fromGps']);
Route::post('/api/visitor/track', [WaktuSolatController::class, 'trackVisitor'])->name('api.visitor.track');
Route::get('/api/visitor/count', [WaktuSolatController::class, 'getVisitorCount'])->name('api.visitor.count');
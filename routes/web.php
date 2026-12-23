<?php

use App\Http\Controllers\PublicSite\AnnouncementController;
use App\Http\Controllers\PublicSite\ContentPageController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\VirtualDeskController;
use App\Http\Controllers\VirtualDeskDocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/mesa-de-partes', [VirtualDeskController::class, 'create'])->name('public.virtual-desk.create');
Route::post('/mesa-de-partes', [VirtualDeskController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('public.virtual-desk.store');
Route::get('/mesa-de-partes/consultar', [VirtualDeskController::class, 'track'])->name('public.virtual-desk.track');
Route::post('/mesa-de-partes/consultar', [VirtualDeskController::class, 'lookup'])
    ->middleware('throttle:20,1')
    ->name('public.virtual-desk.lookup');
Route::get('/admin-jesal/mesa-de-partes/{deskRequest}/documento', [VirtualDeskDocumentController::class, 'download'])
    ->middleware('auth')
    ->name('admin.virtual-desk.documents.download');
Route::get('/paginas/{slug}', ContentPageController::class)->name('public.pages.show');
Route::get('/novedades/{slug}', AnnouncementController::class)->name('public.announcements.show');

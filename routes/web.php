<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;   // هي عشان لارفل يعرف وين الكنترول
use App\Http\Controllers\PropertyResourceController;


Route::resource('properties-resource', PropertyResourceController::class);

Route::get('/test', function () {
    return 'test ok';
});

Route::get('/', function () {
    return view('welcome');
});

//crud

// عرض كل العقارات
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');

// صفحة إضافة عقار
Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');

// حفظ العقار
Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');

// عرض عقار واحد (اختياري)
Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');

// صفحة تعديل
Route::get('/properties/{id}/edit', [PropertyController::class, 'edit'])->name('properties.edit');

// تحديث العقار
Route::put('/properties/{id}', [PropertyController::class, 'update'])->name('properties.update');

// حذف عقار
Route::delete('/properties/{id}', [PropertyController::class, 'destroy'])->name('properties.destroy');

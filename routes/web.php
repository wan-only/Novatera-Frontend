<?php

use App\Http\Controllers\admin\IPSettingsController;
use App\Http\Controllers\admin\JamKuliahController;
use App\Http\Controllers\admin\JenjangpendidikanController;
use App\Http\Controllers\admin\KelasController;
use App\Http\Controllers\admin\MatakuliahController;
use App\Http\Controllers\admin\ProgramstudiController;
use App\Http\Controllers\admin\RuangController;
use App\Http\Controllers\admin\SemesterController;
use App\Http\Controllers\admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('pages.home');
});

Route::get('/adminsite/jam-kuliah',[JamKuliahController::class,'viewJamKuliah']);
Route::get('/adminsite/matakuliah',[MatakuliahController::class,'viewMataKuliah']);
Route::get('/adminsite/jenjangpendidikan',[JenjangpendidikanController::class,'viewJenjangPendidikan']);
Route::get('/adminsite/programstudi',[ProgramstudiController::class,'viewProgramStudi']);
Route::get('/adminsite/kelas',[KelasController::class,'viewKelas']);
Route::get('/adminsite/user',[UserController::class,'viewUser']);
Route::get('/adminsite/semester',[SemesterController::class,'viewSemester']);
Route::get('/adminsite/ruang',[RuangController::class,'viewRuang']);
Route::get('/adminsite/ipsetting',[IPSettingsController::class,'viewIPSemesterSettings']);

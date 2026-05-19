<?php

use Illuminate\Support\Facades\Route;
use App\Models\Attendance;
use App\Http\Controllers\AttendanceController;

Route::get('/admin/attendance',
[AttendanceController::class, 'index']); 

Route::post('/clock-in', function (Illuminate\Http\Request $request) {
    Attendance::create([
        'user_id' => $request->user_id,
        'clock_in' => now()
    ]);
    return redirect('/admin/attendance');
});

Route::post('/clock-out', function (Illuminate\Http\Request $request) {
    
    $attendance = Attendance::where('user_id', $request->user_id)
    ->whereNull('clock_out')
    ->latest()
    ->first();
    
    $attendance->update([
        'clock_out' => now()
    ]);
    return redirect('/admin/attendance');
});

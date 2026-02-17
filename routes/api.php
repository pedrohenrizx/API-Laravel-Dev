Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink']);
    Route::post('/update', [AuthController::class, 'update']); // Endpoint para atualização de usuário
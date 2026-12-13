<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\FeedbackRequest;
use App\Models\Feedback;

class FeedbackController
{
    public function store(FeedbackRequest $request)
    {
        $feedback = Feedback::create($request->validated());

        return response()->json([
            'message' => 'Спасибо за ваше сообщение! Мы свяжемся с вами.',
            'data' => $feedback,
        ], 201);
    }
}
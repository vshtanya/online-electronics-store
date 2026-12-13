<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedbackRequest;
use App\Models\Feedback;

class FeedbackPageController
{
    public function create()
    {
        return view('pages.feedback');
    }

    public function store(FeedbackRequest $request)
    {
        Feedback::create($request->validated());

        return redirect('/pages/feedback')->with('success', 'Спасибо! Ваше сообщение отправлено.');
    }
}
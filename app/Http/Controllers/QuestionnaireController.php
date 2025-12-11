<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RecommendationService;

class QuestionnaireController extends Controller
{
    protected $recommendationService;

    public function __construct(RecommendationService $service)
    {
        $this->recommendationService = $service;
    }

    public function showForm()
    {
        // Tampilkan view kuesioner
        return view('questionnaire.index');
    }

    public function process(Request $request)
    {
        // 1. Ambil data jawaban user dari form
        // Asumsi input name="tech_score", name="art_score", dst.
        $userVector = [
            'tech' => $request->input('tech_score'),
            'art'  => $request->input('art_score'),
            'social' => $request->input('social_score'),
            'data' => $request->input('data_score'),
            'biz'  => $request->input('biz_score'),
        ];

        // 2. Panggil Service AI
        $recommendations = $this->recommendationService->getRecommendations($userVector);

        // 3. Tampilkan hasil
        return view('questionnaire.result', compact('recommendations'));
    }
}

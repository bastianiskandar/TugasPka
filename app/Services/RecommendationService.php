<?php

namespace App\Services;

use App\Models\Career;

class RecommendationService
{
    /**
     * Algoritma Utama: Menggabungkan Cosine Similarity & SAW
     * * @param array $userVector [nilai_tech, nilai_art, nilai_social, ...]
     * @return Collection
     */
    public function getRecommendations(array $userVector)
    {
        $careers = Career::all();
        $results = [];

        foreach ($careers as $career) {
            // Ambil vektor karir dari database (decode JSON)
            $careerVector = json_decode($career->vector_scores, true);

            // 1. Hitung Cosine Similarity (Kecocokan Pola)
            $similarity = $this->cosineSimilarity($userVector, $careerVector);

            // 2. Terapkan SAW (Pembobotan Sederhana)
            // Misalnya kita memberikan bobot 100% pada hasil similarity
            // Anda bisa menambah kriteria lain disini (misal gaji)
            $finalScore = $similarity * 100;

            $results[] = [
                'career' => $career,
                'score' => round($finalScore, 2)
            ];
        }

        // Urutkan dari score tertinggi (Rekomendasi terbaik)
        usort($results, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return $results;
    }

    /**
     * Rumus Matematika Cosine Similarity
     */
    private function cosineSimilarity($vecA, $vecB)
    {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        foreach ($vecA as $key => $value) {
            $valB = $vecB[$key] ?? 0; // Pastikan key match
            $dotProduct += $value * $valB;
            $normA += pow($value, 2);
            $normB += pow($valB, 2);
        }

        if ($normA == 0 || $normB == 0) return 0;

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}

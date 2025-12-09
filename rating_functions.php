<?php
// Simple rating functions to avoid path issues
// Include this file in any page that needs rating functionality

if (!function_exists('getProductRating')) {
    function getProductRating($productId)
    {
        $sql = "SELECT 
                    AVG(rating) as avg_rating,
                    COUNT(*) as total_reviews,
                    SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
                    SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
                    SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
                    SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
                    SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
                FROM reviews 
                WHERE product_id = $productId AND status = 'approved'";

        $result = executeSingleResult($sql);

        if (!$result || $result['total_reviews'] == 0) {
            return [
                'avg_rating' => 0,
                'total_reviews' => 0,
                'five_star' => 0,
                'four_star' => 0,
                'three_star' => 0,
                'two_star' => 0,
                'one_star' => 0,
                'rating_text' => 'Chưa có đánh giá'
            ];
        }

        // Ensure values are not null before using round()
        $avgRating = (is_numeric($result['avg_rating']) && $result['avg_rating'] !== null) ? round($result['avg_rating'], 1) : 0;
        $totalReviews = (is_numeric($result['total_reviews']) && $result['total_reviews'] !== null) ? (int)$result['total_reviews'] : 0;

        // Generate rating text
        if ($totalReviews == 0) {
            $ratingText = 'Chưa có đánh giá';
        } else {
            $ratingText = "($avgRating) - $totalReviews đánh giá";
        }

        return [
            'avg_rating' => $avgRating,
            'total_reviews' => $totalReviews,
            'five_star' => $result['five_star'],
            'four_star' => $result['four_star'],
            'three_star' => $result['three_star'],
            'two_star' => $result['two_star'],
            'one_star' => $result['one_star'],
            'rating_text' => $ratingText
        ];
    }
}

if (!function_exists('renderStarRatingCustom')) {
    function renderStarRatingCustom($rating, $options = [])
    {
        $defaults = [
            'show_text' => true,
            'size' => '12px',
            'color' => '#ffc107',
            'empty_color' => '#ddd',
            'text_color' => '#666',
            'text_size' => '12px'
        ];

        $options = array_merge($defaults, $options);

        // Ensure rating is numeric and valid
        $rating = is_numeric($rating) ? (float)$rating : 0;

        $html = '<div class="stars">';
        for ($i = 1; $i <= 5; $i++) {
            $starClass = $i <= $rating ? 'fa-star' : 'fa-star-o';
            $color = $i <= $rating ? $options['color'] : $options['empty_color'];
            $html .= "<i class=\"fa $starClass\" style=\"font-size: {$options['size']}; color: $color;\"></i>";
        }
        $html .= '</div>';

        if ($options['show_text']) {
            if ($rating > 0) {
                $html .= "<span class=\"rating-text\" style=\"color: {$options['text_color']}; font-size: {$options['text_size']};\">($rating)</span>";
            } else {
                $html .= "<span class=\"rating-text\" style=\"color: {$options['text_color']}; font-size: {$options['text_size']};\">Chưa có đánh giá</span>";
            }
        }

        return $html;
    }
}

if (!function_exists('displayProductRating')) {
    function displayProductRating($productId, $options = [])
    {
        $rating = getProductRating($productId);

        // If no reviews, show empty stars with "Chưa có đánh giá"
        if ($rating['total_reviews'] == 0) {
            $options['show_text'] = true;
            return renderStarRatingCustom(0, $options);
        }

        return renderStarRatingCustom($rating['avg_rating'], $options);
    }
}

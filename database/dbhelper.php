<?php
require_once(__DIR__ . '/config.php');

function execute($sql, $params = [])
{
	//save data into table
	// open connection to database
	$con = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
	mysqli_set_charset($con, 'UTF8');

	if (empty($params)) {
		//insert, update, delete without parameters (old way)
		$result = mysqli_query($con, $sql);
	} else {
		// Use prepared statements
		$stmt = mysqli_prepare($con, $sql);
		if ($stmt) {
			// Determine parameter types
			$types = '';
			foreach ($params as $param) {
				if (is_int($param)) {
					$types .= 'i';
				} elseif (is_float($param)) {
					$types .= 'd';
				} else {
					$types .= 's';
				}
			}

			mysqli_stmt_bind_param($stmt, $types, ...$params);
			$result = mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);
		} else {
			$result = false;
		}
	}

	//close connection
	mysqli_close($con);
	return $result;
}

function executeResult($sql, $params = [])
{
	//save data into table
	// open connection to database
	$con = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
	mysqli_set_charset($con, 'UTF8');

	if (empty($params)) {
		//select without parameters (old way)
		$result = mysqli_query($con, $sql);
		$data = [];
		while ($row = mysqli_fetch_array($result, 1)) {
			$data[] = $row;
		}
	} else {
		// Use prepared statements
		$stmt = mysqli_prepare($con, $sql);
		$data = [];

		if ($stmt) {
			// Determine parameter types
			$types = '';
			foreach ($params as $param) {
				if (is_int($param)) {
					$types .= 'i';
				} elseif (is_float($param)) {
					$types .= 'd';
				} else {
					$types .= 's';
				}
			}

			mysqli_stmt_bind_param($stmt, $types, ...$params);
			mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);

			while ($row = mysqli_fetch_array($result, 1)) {
				$data[] = $row;
			}

			mysqli_stmt_close($stmt);
		}
	}

	mysqli_close($con);
	return $data;
}

function executeSingleResult($sql, $params = [])
{
	//save data into table
	// open connection to database
	$con = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
	mysqli_set_charset($con, 'UTF8');

	if (empty($params)) {
		//select without parameters (old way)
		$result = mysqli_query($con, $sql);
		$row = mysqli_fetch_array($result, 1);
	} else {
		// Use prepared statements
		$stmt = mysqli_prepare($con, $sql);
		$row = null;

		if ($stmt) {
			// Determine parameter types
			$types = '';
			foreach ($params as $param) {
				if (is_int($param)) {
					$types .= 'i';
				} elseif (is_float($param)) {
					$types .= 'd';
				} else {
					$types .= 's';
				}
			}

			mysqli_stmt_bind_param($stmt, $types, ...$params);
			mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);
			$row = mysqli_fetch_array($result, 1);
			mysqli_stmt_close($stmt);
		}
	}

	//close connection
	mysqli_close($con);

	return $row;
}

// Function to get product rating statistics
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

	if (!$result) {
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

	$avgRating = is_numeric($result['avg_rating']) ? round($result['avg_rating'], 1) : 0;
	$totalReviews = $result['total_reviews'];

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

// Function to render star rating HTML
function renderStarRating($rating, $showText = true, $size = '12px')
{
	$html = '<div class="stars">';
	for ($i = 1; $i <= 5; $i++) {
		$starClass = $i <= $rating ? 'fa-star' : 'fa-star-o';
		$html .= "<i class=\"fa $starClass\" style=\"font-size: $size; color: #ffc107;\"></i>";
	}
	$html .= '</div>';

	if ($showText) {
		$html .= "<span class=\"rating-text\">($rating)</span>";
	}

	return $html;
}

// Function to render star rating with custom styling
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

	$html = '<div class="stars">';
	for ($i = 1; $i <= 5; $i++) {
		$starClass = $i <= $rating ? 'fa-star' : 'fa-star-o';
		$color = $i <= $rating ? $options['color'] : $options['empty_color'];
		$html .= "<i class=\"fa $starClass\" style=\"font-size: {$options['size']}; color: $color;\"></i>";
	}
	$html .= '</div>';

	if ($options['show_text']) {
		$html .= "<span class=\"rating-text\" style=\"color: {$options['text_color']}; font-size: {$options['text_size']};\">($rating)</span>";
	}

	return $html;
}

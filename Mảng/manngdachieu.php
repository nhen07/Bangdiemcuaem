<?php
$course = array(
'Frontend' => array(
    'title' => 'Khóa học lập trình Frontend Online', 
    'fee' => 1000000
),
'PHP - MySQL' => array(
    'title' => 'Khóa học lập trình PHP Online', 
    'fee' => 1200000
)
);
foreach($course as $key => $value) {
    echo "{$key}<br>";
    echo "---{$value['title']}<br>";
    echo "---{$value['fee']}<br>";
}
?>
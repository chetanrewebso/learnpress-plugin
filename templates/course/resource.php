<?php
/**
 * Template for displaying the curriculum of a course
 */
// template variable $curriculum
learn_press_prevent_access_directly();
global $course;
//echo "<pre>";
//print_r($course);
//echo "</pre>";

$course_resourses = get_post_meta($course->id,"_pods_resourses",true);

//echo "<pre>";
//print_r($course_resourses);
//echo "</pre>";

echo "<ul>";
foreach($course_resourses as $course_resourse)
{
    $tmpPost = get_postdata($course_resourse);
    //print_r($tmpPost);
    echo "<li>".$tmpPost['Title'];
    echo "<p>".$tmpPost['Content']."</p>";
    echo "</li>";
}
echo "</ul>";

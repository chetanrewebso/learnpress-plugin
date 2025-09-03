<!--
<button class="button" id="learn_press_retake_course" data-id="<?php the_ID();?>"><?php _e( "Retake this course", 'learn_press' );?></button>
-->
<?php
/**
 * Template for displaying the enroll button of a course
 */
learn_press_prevent_access_directly();

global $course;
$course_status = learn_press_get_user_course_status();
// only show enroll button if user had not enrolled

if ( ( '' == $course_status && $course->is_require_enrollment() ) ) {
    if ( !learn_press_is_free_course() )
    { 
        $courseid=get_the_ID();
        $courseName=get_the_title();
        $userid=get_current_user_id();
        $CoursePrice= get_post_meta($courseid,"_lpr_course_price");
        
        //echo "<pre>";
        //print_r($CoursePrice);
        //echo "</pre>";
        $CoursePrice=$CoursePrice[0];
        //exit;
        
        $current_user = wp_get_current_user();
        $UserName=$current_user->user_login;
        $UserEmail=$current_user->user_email;
        $UserFirstName=$current_user->user_firstname;
        $UserLastName=$current_user->user_lastname;
        
        if(is_user_logged_in ())
        {
            $paymentForm='
	        <form id="learn_press_payment_form1" name="learn_press_payment_form1" method="post" action="/wp-content/plugins/wp-payeezy-pay/registerpayment.php">
	            <input type="hidden" value="USD" name="x_currency_code">  
	            <input type="hidden" value="'.$courseid.'" id="x_courseid" name="x_courseid">
	            <input type="hidden" value="'.$userid.'" id="x_userid" name="x_userid">
	            <input type="hidden" value="'.$courseName.'" id="x_invoice_num" name="x_invoice_num">
	        	<input type="hidden" name="action" value="learnpress_take_course" />
	        	<input type="hidden" name="course_id" value="'.$courseid.'" />
	            <input type="hidden" id="x_course_name" name="x_course_name" value="'.$courseName.'">
	            <input type="hidden" id="x_userid" name="x_userid" value="'.$userid.'">
	            <input type="hidden" value="'.$CoursePrice.'" id="x_amount2" name="x_amount2">
	            
	            <input type="hidden" id="x_first_name" name="x_first_name" value="'.$UserFirstName.'">
	            <input type="hidden" id="x_last_name" name="x_last_name" value="'.$UserLastName.'">
	            <input type="hidden" id="x_email" name="x_email" value="'.$UserEmail.'">
                <input type="hidden" id="enrolltype" name="enrolltype" value="retake">
                <input type="hidden" id="x_callmode" name="x_callmode" value="retake" />
	        	<input type="submit" name="Submit" value="Retake this course" class="btn take-course thim-enroll-course-button1" />
	        </form>';
	}
	else
	{
		$paymentForm="<a href='/account/?action=register' class='btn take-course thim-enroll-course-button1'>Register Now</a>";
	}
	echo $paymentForm;
                    
    }
    else
    {
        do_action( 'learn_press_before_course_enroll_button' );
	   ?>
	   <button class="btn take-course thim-enroll-course-button" data-course-id="<?php the_ID(); ?>" data-text="<?php esc_attr_e( 'Retake this course', 'eduma' ); ?>" data-loading-text="<?php esc_attr_e('Processing', 'eduma'); ?>"><?php esc_html_e( 'Take this course', 'eduma' ); ?></button>
	   <?php do_action( 'learn_press_after_course_enroll_button' ); ?>

<?php } 
}
?>
<?php

/**

 * @file

 */



add_action( 'learn_press_user_finished_course', 'learn_press_user_finished_course_send_email', 999, 2 );



function learn_press_user_finished_course_send_email( $course_id = null, $user_id = null ) {

	$course_id = learn_press_get_course_id( $course_id );

	if ( !$user_id ) $user_id = get_current_user_id();

	$user = get_user_by( 'id', $user_id );

	if ( empty( $user->ID ) || !$course_id ) return false;

	$mail_to = $user->user_email;



	$assessment = get_post_meta( $course_id, '_lpr_course_final', true );

	if ( 'yes' == $assessment ) {

		$quiz_id       = learn_press_get_final_quiz( $course_id );

		$quiz_result   = learn_press_get_quiz_result( $user_id, $quiz_id );

		$course_result = $quiz_result['mark_percent'] * 100;

	} else {

		$course_result = 100;

	}

	$args = apply_filters(

		'learn_press_vars_passed_course',

		array(

			'user_name'     => !empty( $user->display_name ) ? $user->display_name : $user->user_nicename,

			'course_name'   => get_the_title( $course_id ),

			'course_link'   => get_permalink( $course_id ),

			'course_result' => sprintf( __( '%d%% of total', 'learn_press' ), intval( $course_result ) )

		)

	);

	learn_press_send_mail(

		$mail_to,

		'passed_course',

		$args

	);
    
    // create a new cURL resource
    $ch = curl_init();
    
    // set URL and other appropriate options
    curl_setopt($ch, CURLOPT_URL, "https://floridatrainingcenter.org/showcertificatePDF.php?courseid=$course_id&userid=$user_id");
    
    curl_setopt($ch, CURLOPT_HEADER, 0);
    
    // grab URL and pass it to the browser
    curl_exec($ch);
    
    // close cURL resource, and free up system resources
    curl_close($ch);    
    
    
    //mail($mail_to,"test email","course_complate status");

}





function learn_press_get_current_user_id() {

	$user = learn_press_get_current_user();

	return $user->id;

}



/**

 * Get current user

 * @return LPR_User

 */

function learn_press_get_current_user() {

	$user_id      = get_current_user_id();

	$current_user = false;

	if ( $user_id ) {

		$current_user = learn_press_get_user( $user_id );

	} else {

		$current_user = LP_User_Guest::instance();

	}

	return $current_user;

}



function learn_press_get_user( $user_id ) {

	return LP_User::get_user( $user_id );

}



/**

 * Get all prerequisite courses that user need to pass before take a course

 *

 * @param bool $user_id

 * @param      $course_id -=90a4

 *

 * @return array|bool

 */

function learn_press_user_prerequisite_courses( $user_id = false, $course_id ) {

	if ( !$user_id ) {

		$user    = learn_press_get_current_user();

		$user_id = $user->ID;

	}

	$prerequisite = (array) get_post_meta( $course_id, '_lpr_course_prerequisite', true );

	$courses      = false;

	if ( $prerequisite ) {



		$course_completed = get_user_meta( $user_id, '_lpr_course_completed', true );

		foreach ( $prerequisite as $course ) {

			if ( $course && $course_completed ) {

				if ( !array_key_exists( $course, $course_completed ) ) {

					if ( !$courses ) $courses = array();

					$courses[] = $course;

				}

			}

		}

	}

	return $courses;

}

/*

function learn_press_before_take_course_prerequisite( $can_take, $user_id, $course_id ) {

	return false == learn_press_user_prerequisite_courses( $user_id, $course_id );

}

*/

//add_filter( 'learn_press_before_take_course', 'learn_press_before_take_course_prerequisite', 5, 3 );





function learn_press_send_user_email_order( $status, $order_id ) {



	$status = strtolower( $status );

	if ( 'completed' == $status ) {

		$order        = new LPR_Order( $order_id );

		$mail_to      = $order->get_user( 'email' );

		$instructors  = array();

		$course_title = '';



		$transaction_object = $order->get_items();

		$items              = $transaction_object->products;

		$item               = array_shift( $items );



		$course = get_post( $item['id'] );



		$course_title = get_the_title( $item['id'] );



		$instructor                   = LPR_User::instance( $course->post_author );

		$instructors[$instructor->ID] = $instructor->data->display_name;



		learn_press_send_mail(

			$mail_to,

			'enrolled_course',

			apply_filters(

				'learn_press_vars_enrolled_course',

				array(

					'user_name'   => $order->get_user( 'display_name' ),

					'course_name' => $course_title,

					'course_link' => get_permalink( $item['id'] )

				),

				$course,

				$instructor

			)

		);

	}

}



add_action( 'learn_press_update_order_status', 'learn_press_send_user_email_order', 5, 2 );



function learn_press_user_is_used_hint( $user_id = null, $question_id, $quiz_id = null ) {

	$return = false;

	if( !$quiz_id ){

		$quiz_id = get_post_meta( $question_id,'_lpr_quiz', true );

	}



	$quizzes = (array)get_user_meta( $user_id, '_lpr_quiz_question_hint', true );

	if ( isset( $quizzes[$quiz_id] ) && isset( $quizzes[$quiz_id][$question_id] ) ) {

		$return = true;

	}

	return $return;

}



function learn_press_get_user_quiz_questions_( $quiz_id, $user_id = null ){

	if( !$user_id ){

		$user_id = learn_press_get_current_user_id();

	}

	$quiz_questions = get_user_meta( $user_id, '', true );

	if( !empty( $quiz_questions[ $quiz_id ] ) && sizeof( $quiz_questions[ $quiz_id ] ) ){

		$questions = $quiz_questions[ $quiz_id ];

	}else{

		$questions = learn_press_get_quiz_questions( $quiz_id );

	}

	return apply_filters( 'learn_press_user_quiz_questions', $questions, $quiz_id, $user_id );

}
//[foobar]

function user_profile_license_info_func( $atts )
{
    global $wp,$current_user;
    if(is_user_logged_in())
    {
        
        $user_ID = get_current_user_id();
        
        if(isset($_POST['UpdateLic']))
        {
            $myUserId=$_POST['user_id'];
            $mylicense_state=$_POST['license_state'];
            $mylicense_number=$_POST['license_number'];
            
            $billing_address_1=$_POST['billing_address_1'];
            $billing_city=$_POST['billing_city'];
            $billing_postcode=$_POST['billing_postcode'];
            $billing_state=$_POST['billing_state'];
            $billing_country=$_POST['billing_country'];
            
            
            
            update_user_meta($myUserId,"license_state",$mylicense_state);
            update_user_meta($myUserId,"license_number",$mylicense_number);
            
            update_user_meta($myUserId,"billing_address_1",$billing_address_1);
            update_user_meta($myUserId,"billing_city",$billing_city);
            update_user_meta($myUserId,"billing_postcode",$billing_postcode);
            update_user_meta($myUserId,"billing_state",$billing_state);
            update_user_meta($myUserId,"billing_country",$billing_country);            
        }
        
        
        $UserData=get_user_meta($user_ID);
        
        //echo "<pre>";
        //print_r($UserData);
        //echo "</pre>";
        
        $userName=$UserData['first_name'][0]. " ".$UserData['last_name'][0];
        $LicState=$UserData['license_state'][0];
        $LicNo=$UserData['license_number'][0];
        $billing_address_1=$UserData['billing_address_1'][0];
        $billing_city=$UserData['billing_city'][0];
        $billing_postcode=$UserData['billing_postcode'][0];
        $billing_state=$UserData['billing_state'][0];
        
        
        
        $formString.="<div class='panel-row-style-thim-bg-overlay panel-row-style'>";  
        $formString.="<table width='75%'>";
        $formString.="<tr>";
        $formString.="<th colspan='2' style='background: #E8F2E6;'>Update user license information :</th>";
        $formString.="</tr>";
        $formString.="<form name='userLicInfo' method='post'>";
        $formString.="<input type='hidden' name='user_id' value='$user_ID'>";
        $formString.="<tr>";
        $formString.="<td>User:</td>";
        $formString.="<td><input type='text' disabled name='username' value='$userName'></td>";
        $formString.="</tr>";
        $formString.="<tr>";
        $formString.="<td>License State:</td>";
        $formString.="<td><input type='text' name='license_state' value='$LicState'></td>";
        $formString.="</tr>";
        $formString.="<tr>";
        $formString.="<td>License Number:</td>";
        $formString.="<td><input type='text' name='license_number' value='$LicNo'></td>";
        $formString.="</tr>";
        $formString.="<tr>";
        $formString.="<td>Address</td>";
        $formString.="<td>";
        $formString.="<input type='text' name='billing_address_1' id='billing_address_1' class='input' value='$billing_address_1' />";
        $formString.="</td>";
        $formString.="</tr>";
        $formString.="<tr>";
        $formString.=" <td>City</td>";
        $formString.="<td>";
        $formString.="<input type='text' name='billing_city' id='billing_city' class='input' value='$billing_city'/>";
        $formString.="</td>";
        $formString.="</tr>";
        $formString.="<tr>";
        $formString.="<td>Post Code</td>";
        $formString.="<td>";
        $formString.="<input type='text' name='billing_postcode' id='billing_postcode' class='input' value='$billing_postcode' />";
        $formString.="</td>";
        $formString.="</tr>";        
        $formString.="<tr>";
        $formString.="<td>State</td>";
        $formString.="<td>";
        $formString.="<input type='text' name='billing_state' id='billing_state' class='input' value='$billing_state' />";
        $formString.="</td>";
        $formString.="</tr>";    
        $formString.="<tr><td>Coutnry</td>";
        $formString.="<td>";
        $formString.='<select id="billing_country" name="billing_country" title="Country" class="input" style="margin-bottom: 10px;font-size: 18px;color:gray;width:100%;height:25px;">
                    <option selected="selected" value="">Select a country</option>
                    <option value="AX">Aland Islands</option>
                    <option value="AF">Afghanistan</option>
                    <option value="AL">Albania</option>
                    <option value="DZ">Algeria</option>
                    <option value="AD">Andorra</option>
                    <option value="AO">Angola</option>
                    <option value="AI">Anguilla</option>
                    <option value="AQ">Antarctica</option>
                    <option value="AG">Antigua and Barbuda</option>
                    <option value="AR">Argentina</option>
                    <option value="AM">Armenia</option>
                    <option value="AW">Aruba</option>
                    <option value="AU">Australia</option>
                    <option value="AT">Austria</option>
                    <option value="AZ">Azerbaijan</option>
                    <option value="BS">Bahamas</option>
                    <option value="BH">Bahrain</option>
                    <option value="BD">Bangladesh</option>
                    <option value="BB">Barbados</option>
                    <option value="BY">Belarus</option>
                    <option value="PW">Belau</option>
                    <option value="BE">Belgium</option>
                    <option value="BZ">Belize</option>
                    <option value="BJ">Benin</option>
                    <option value="BM">Bermuda</option>
                    <option value="BT">Bhutan</option>
                    <option value="BO">Bolivia</option>
                    <option value="BQ">Bonaire, Saint Eustatius and Saba</option>
                    <option value="BA">Bosnia and Herzegovina</option>
                    <option value="BW">Botswana</option>
                    <option value="BV">Bouvet Island</option>
                    <option value="BR">Brazil</option>
                    <option value="IO">British Indian Ocean Territory</option>
                    <option value="VG">British Virgin Islands</option>
                    <option value="BN">Brunei</option>
                    <option value="BG">Bulgaria</option>
                    <option value="BF">Burkina Faso</option>
                    <option value="BI">Burundi</option>
                    <option value="KH">Cambodia</option>
                    <option value="CM">Cameroon</option>
                    <option value="CA">Canada</option>
                    <option value="CV">Cape Verde</option>
                    <option value="KY">Cayman Islands</option>
                    <option value="CF">Central African Republic</option>
                    <option value="TD">Chad</option>
                    <option value="CL">Chile</option>
                    <option value="CN">China</option>
                    <option value="CX">Christmas Island</option>
                    <option value="CC">Cocos (Keeling) Islands</option>
                    <option value="CO">Colombia</option>
                    <option value="KM">Comoros</option>
                    <option value="CG">Congo (Brazzaville)</option>
                    <option value="CD">Congo (Kinshasa)</option>
                    <option value="CK">Cook Islands</option>
                    <option value="CR">Costa Rica</option>
                    <option value="HR">Croatia</option>
                    <option value="CU">Cuba</option>
                    <option value="CW">CuraÇao</option>
                    <option value="CY">Cyprus</option>
                    <option value="CZ">Czech Republic</option>
                    <option value="DK">Denmark</option>
                    <option value="DJ">Djibouti</option>
                    <option value="DM">Dominica</option>
                    <option value="DO">Dominican Republic</option>
                    <option value="EC">Ecuador</option>
                    <option value="EG">Egypt</option>
                    <option value="SV">El Salvador</option>
                    <option value="GQ">Equatorial Guinea</option>
                    <option value="ER">Eritrea</option>
                    <option value="EE">Estonia</option>
                    <option value="ET">Ethiopia</option>
                    <option value="FK">Falkland Islands</option>
                    <option value="FO">Faroe Islands</option>
                    <option value="FJ">Fiji</option>
                    <option value="FI">Finland</option>
                    <option value="FR">France</option>
                    <option value="GF">French Guiana</option>
                    <option value="PF">French Polynesia</option>
                    <option value="TF">French Southern Territories</option>
                    <option value="GA">Gabon</option>
                    <option value="GM">Gambia</option>
                    <option value="GE">Georgia</option>
                    <option value="DE">Germany</option>
                    <option value="GH">Ghana</option>
                    <option value="GI">Gibraltar</option>
                    <option value="GR">Greece</option>
                    <option value="GL">Greenland</option>
                    <option value="GD">Grenada</option>
                    <option value="GP">Guadeloupe</option>
                    <option value="GT">Guatemala</option>
                    <option value="GG">Guernsey</option>
                    <option value="GN">Guinea</option>
                    <option value="GW">Guinea-Bissau</option>
                    <option value="GY">Guyana</option>
                    <option value="HT">Haiti</option>
                    <option value="HM">Heard Island and McDonald Islands</option>
                    <option value="HN">Honduras</option>
                    <option value="HK">Hong Kong</option>
                    <option value="HU">Hungary</option>
                    <option value="IS">Iceland</option>
                    <option value="IN">India</option>
                    <option value="ID">Indonesia</option>
                    <option value="IR">Iran</option>
                    <option value="IQ">Iraq</option>
                    <option value="IM">Isle of Man</option>
                    <option value="IL">Israel</option>
                    <option value="IT">Italy</option>
                    <option value="CI">Ivory Coast</option>
                    <option value="JM">Jamaica</option>
                    <option value="JP">Japan</option>
                    <option value="JE">Jersey</option>
                    <option value="JO">Jordan</option>
                    <option value="KZ">Kazakhstan</option>
                    <option value="KE">Kenya</option>
                    <option value="KI">Kiribati</option>
                    <option value="KW">Kuwait</option>
                    <option value="KG">Kyrgyzstan</option>
                    <option value="LA">Laos</option>
                    <option value="LV">Latvia</option>
                    <option value="LB">Lebanon</option>
                    <option value="LS">Lesotho</option>
                    <option value="LR">Liberia</option>
                    <option value="LY">Libya</option>
                    <option value="LI">Liechtenstein</option>
                    <option value="LT">Lithuania</option>
                    <option value="LU">Luxembourg</option>
                    <option value="MO">Macao S.A.R., China</option>
                    <option value="MK">Macedonia</option>
                    <option value="MG">Madagascar</option>
                    <option value="MW">Malawi</option>
                    <option value="MY">Malaysia</option>
                    <option value="MV">Maldives</option>
                    <option value="ML">Mali</option>
                    <option value="MT">Malta</option>
                    <option value="MH">Marshall Islands</option>
                    <option value="MQ">Martinique</option>
                    <option value="MR">Mauritania</option>
                    <option value="MU">Mauritius</option>
                    <option value="YT">Mayotte</option>
                    <option value="MX">Mexico</option>
                    <option value="FM">Micronesia</option>
                    <option value="MD">Moldova</option>
                    <option value="MC">Monaco</option>
                    <option value="MN">Mongolia</option>
                    <option value="ME">Montenegro</option>
                    <option value="MS">Montserrat</option>
                    <option value="MA">Morocco</option>
                    <option value="MZ">Mozambique</option>
                    <option value="MM">Myanmar</option>
                    <option value="NA">Namibia</option>
                    <option value="NR">Nauru</option>
                    <option value="NP">Nepal</option>
                    <option value="NL">Netherlands</option>
                    <option value="AN">Netherlands Antilles</option>
                    <option value="NC">New Caledonia</option>
                    <option value="NZ">New Zealand</option>
                    <option value="NI">Nicaragua</option>
                    <option value="NE">Niger</option>
                    <option value="NG">Nigeria</option>
                    <option value="NU">Niue</option>
                    <option value="NF">Norfolk Island</option>
                    <option value="KP">North Korea</option>
                    <option value="NO">Norway</option>
                    <option value="OM">Oman</option>
                    <option value="PK">Pakistan</option>
                    <option value="PS">Palestinian Territory</option>
                    <option value="PA">Panama</option>
                    <option value="PG">Papua New Guinea</option>
                    <option value="PY">Paraguay</option>
                    <option value="PE">Peru</option>
                    <option value="PH">Philippines</option>
                    <option value="PN">Pitcairn</option>
                    <option value="PL">Poland</option>
                    <option value="PT">Portugal</option>
                    <option value="QA">Qatar</option>
                    <option value="IE">Republic of Ireland</option>
                    <option value="RE">Reunion</option>
                    <option value="RO">Romania</option>
                    <option value="RU">Russia</option>
                    <option value="RW">Rwanda</option>
                    <option value="ST">São Tomé and Príncipe</option>
                    <option value="BL">Saint Barthélemy</option>
                    <option value="SH">Saint Helena</option>
                    <option value="KN">Saint Kitts and Nevis</option>
                    <option value="LC">Saint Lucia</option>
                    <option value="SX">Saint Martin (Dutch part)</option>
                    <option value="MF">Saint Martin (French part)</option>
                    <option value="PM">Saint Pierre and Miquelon</option>
                    <option value="VC">Saint Vincent and the Grenadines</option>
                    <option value="SM">San Marino</option>
                    <option value="SA">Saudi Arabia</option>
                    <option value="SN">Senegal</option>
                    <option value="RS">Serbia</option>
                    <option value="SC">Seychelles</option>
                    <option value="SL">Sierra Leone</option>
                    <option value="SG">Singapore</option>
                    <option value="SK">Slovakia</option>
                    <option value="SI">Slovenia</option>
                    <option value="SB">Solomon Islands</option>
                    <option value="SO">Somalia</option>
                    <option value="ZA">South Africa</option>
                    <option value="GS">South Georgia/Sandwich Islands</option>
                    <option value="KR">South Korea</option>
                    <option value="SS">South Sudan</option>
                    <option value="ES">Spain</option>
                    <option value="LK">Sri Lanka</option>
                    <option value="SD">Sudan</option>
                    <option value="SR">Suriname</option>
                    <option value="SJ">Svalbard and Jan Mayen</option>
                    <option value="SZ">Swaziland</option>
                    <option value="SE">Sweden</option>
                    <option value="CH">Switzerland</option>
                    <option value="SY">Syria</option>
                    <option value="TW">Taiwan</option>
                    <option value="TJ">Tajikistan</option>
                    <option value="TZ">Tanzania</option>
                    <option value="TH">Thailand</option>
                    <option value="TL">Timor-Leste</option>
                    <option value="TG">Togo</option>
                    <option value="TK">Tokelau</option>
                    <option value="TO">Tonga</option>
                    <option value="TT">Trinidad and Tobago</option>
                    <option value="TN">Tunisia</option>
                    <option value="TR">Turkey</option>
                    <option value="TM">Turkmenistan</option>
                    <option value="TC">Turks and Caicos Islands</option>
                    <option value="TV">Tuvalu</option>
                    <option value="UG">Uganda</option>
                    <option value="UA">Ukraine</option>
                    <option value="AE">United Arab Emirates</option>
                    <option value="GB">United Kingdom (UK)</option>
                    <option value="US" selected>United States (US)</option>
                    <option value="UY">Uruguay</option>
                    <option value="UZ">Uzbekistan</option>
                    <option value="VU">Vanuatu</option>
                    <option value="VA">Vatican</option>
                    <option value="VE">Venezuela</option>
                    <option value="VN">Vietnam</option>
                    <option value="WF">Wallis and Futuna</option>
                    <option value="EH">Western Sahara</option>
                    <option value="WS">Western Samoa</option>
                    <option value="YE">Yemen</option>
                    <option value="ZM">Zambia</option>
                    <option value="ZW">Zimbabwe</option>
                </select>';
        $formString.="</td>";
        $formString.="</tr>";         
        $formString.="<tr>";
        $formString.="<td></td>";
        $formString.="<td><input class='btn' type='submit' name='UpdateLic' value='Update  License Info'></td>";
        $formString.="</tr>";
        $formString.="</form>";
        $formString.="</table>";
        $formString.="</div>";
    }
    
    echo $formString;
}

add_shortcode( 'user_profile_license_info', 'user_profile_license_info_func' );
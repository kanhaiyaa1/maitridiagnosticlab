@extends('maitridiagnosticlab/layout')
@section('breadcrumbs','request-a-call-back=Request a Call Back')


@section('title','Request a Call Back - Maitri Diagnostic Lab, Ambala')
@section('meta_title','Request a Call Back - Maitri Diagnostic Lab, Ambala')
@section('meta_description','Request a call back from Maitri Diagnostic Lab in Ambala. Leave your details and our team will get in touch to help with test bookings and pricing.')
@section('meta_keywords','request a call back, Maitri Diagnostic Lab, diagnostic lab Ambala')



@section('main')

<div class="main foo" data-colorset="foo">
<!--    >> START ========================= CONTENT AREA ========================  -->

<!--   START >> ========================= MAIN COLUMN ========================  -->

<section class="vc_row wpb_row vc_row-fluid skincolored_section no_padding full_height vertical_center" style="min-height: 608px;">
	<div class="container" style="padding-top: 58px;">
		<div class="row">
            <div class="wpb_column vc_column_container col-sm-12">
                <div class="wpb_wrapper">
<div class="vc_empty_space" style="height: 128px">
	<span class="vc_empty_space_inner"></span></div>
<div class="section_header subtitle_bottom   fancy text-center">

    <h1 style="text-align: center;">REQUEST A CALL BACK</h1>


        <p>If you’d like to find out more about our Pathology Services at Maitri Diagnostic Lab, or wish to book an appointment, you can request a call back from us. Just fill in our quick enquiry form below.</p>
</div><div class="vc_row wpb_row vc_inner vc_row-fluid folded_section separator_top separator_bottom">            <div class="wpb_column vc_column_container col-sm-12 dark_section transparent_film boxed_plus same_height_col sep_triangular_downhill_top sep_triangular_downhill_bottom" style="border-color: rgba(0, 0, 0, 0); height: auto; min-height: 409px; margin-bottom: 80px;"><div class="separator_top" style="border-left-width: 1086px;"><div></div></div>
                <div class="wpb_wrapper">
<div class="vc_empty_space" style="height: 32px"><span class="vc_empty_space_inner"></span></div>
<div role="form" lang="en-US" dir="ltr">
<div class="screen-reader-response"></div>



<form action="{{route('contact-submit')}}" method="post" >@csrf


<div class="row">
    
<div class="col-sm-12">
    
    
<div class="col-sm-6">
    <label>Your Name<b>*</b><br>
        <span class="wpcf7-form-control-wrap your-name">
            <input required type="text" name="name" value="" size="40" class="wpcf7-form-control wpcf7-form-control form-control wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Your Name">
        </span>
    </label>
</div>

<div class="col-sm-6">
    <label>Phone Number<b>*</b><br>
        <span class="wpcf7-form-control-wrap tel-2466">
            <input required type="tel" name="phone" value="" size="40" class="wpcf7-form-control wpcf7-form-control form-control wpcf7-tel wpcf7-validates-as-required wpcf7-validates-as-tel" aria-required="true" aria-invalid="false" placeholder="Phone Number">
        </span>
    </label>
</div>

<div class="col-sm-12">
    
    <label>Additional Message<b>*</b><br>
        <span class="wpcf7-form-control-wrap your-message">
            <textarea required name="message" cols="40" rows="10" class="wpcf7-form-control wpcf7-form-control wpcf7-form-control form-control" aria-invalid="false" placeholder="Describe the nature of your enquiry*"></textarea>
        </span>
    </label>
    
    <br>
    
    <input type="submit" value="Send" class="wpcf7-form-control wpcf7-submit btn btn-primary"><span class="ajax-loader"></span>
</div>

</div>

<div class="wpcf7-response-output wpcf7-display-none"></div></div></form><div class="vc_empty_space" style="height: 32px"><span class="vc_empty_space_inner"></span></div>

                </div>
            </div>
<div class="separator_bottom" style="border-left-width: 1086px;"><div></div></div></div>
                </div>
            </div>
		</div>
	</div>
</div></section>


      
      <div id="new_comment">
      <div class="container">        <div class="new_comment">
                    </div>
      </div>      </div>

    
<!--    << END ========================= MAIN COLUMN ========================  -->

<!--    << END ========================= CONTENT AREA ========================  -->
</div>




@endsection
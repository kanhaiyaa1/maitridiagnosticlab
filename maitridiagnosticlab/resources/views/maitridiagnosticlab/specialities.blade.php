@extends('maitridiagnosticlab/layout')
@section('breadcrumbs','specialities=Specialities')


@section('title','Histopathology and Bone Marrow Specialist lab in Ambala - Maitri')
@section('meta_title','Histopathology and Bone Marrow Specialist lab in Ambala - Maitri')
@section('meta_description','Histopathology - deals with microscopic evaluation of tissues by trained and experienced pathologists for definitive diagnosis of disease and A bone marrow aspiration is part of a bone marrow test that takes a sample of your solid bone tissue.')
@section('meta_keywords','Histopathology and Bone Marrow Specialist lab in Ambala - Maitri')



@section('main')




<div class="head_panel">
    <div style="background-image: url({{asset('maitridiagnosticlab/wp-content/uploads/2015/10/Histopathology2.jpg')}}); height: 112px;" class="full_width_photo   ">


      <div class="hgroup">

        <div class="title diagonal-bgcolor-trans   ">
          <div class="container">
            <h1>Specialities</h1>
          </div>
        </div>

        <div class="subtitle body-bg_section   ">
          <div class="container">   
            <p></p>
          </div>
        </div>

      </div>


    </div>
</div>


<div class="brand-colors"> </div>



<div class="main foo" data-colorset="foo">
<!--    >> START ========================= CONTENT AREA ========================  -->

<!--   START >> ========================= MAIN COLUMN ========================  -->
<section class="vc_row wpb_row vc_row-fluid no_padding vbottom histopatalogyrow">
	<div class="container">
		<div class="row">
            <div style="background-image: url({{asset('maitridiagnosticlab/wp-content/uploads/2017/01/Our-Specialities-Bone-Marrrow.jpg')}}); height: auto; min-height: 419px;" class="wpb_column vc_column_container col-sm-6 vc_hidden-xs secondary_section boxed_plus same_height_col bg_vcenter">
                <div class="wpb_wrapper">

                </div>
            </div>
            <div class="wpb_column vc_column_container col-sm-6 boxed_plus same_height_col" style="height: auto; min-height: 419px;">
                <div class="wpb_wrapper">
<div class="vc_empty_space" style="height: 128px"><span class="vc_empty_space_inner"></span></div>
<div class="section_header subtitle_bottom   vc_custom_1484035090583 fancy text-left">

    <h3>HISTOPATHOLOGY</h3>


        <p></p>
</div>
	<div class="wpb_text_column wpb_content_element ">
		<div class="wpb_wrapper">
			<p>It deals with microscopic evaluation of tissues by trained and experienced pathologists for definitive diagnosis of disease.</p>

		</div>
	</div>
<div class="plethora_button wpb_content_element   text-left ">
    <a href="{{route('services.histopathology')}}" class=" btn btn-secondary  " title="histopathology" target=" _blank">        
        View Service
    </a>
</div><div class="vc_empty_space" style="height: 64px"><span class="vc_empty_space_inner"></span></div>

                </div>
            </div>
		</div>
	</div>
</section>


<section class="vc_row wpb_row vc_row-fluid no_padding bonemarrow">
	<div class="container">
		<div class="row">
            <div class="wpb_column vc_column_container col-sm-6 vc_hidden-xs boxed_plus same_height_col" style="height: auto; min-height: 521px;">
                <div class="wpb_wrapper">
<div class="vc_empty_space" style="height: 128px"><span class="vc_empty_space_inner"></span></div>
<div class="section_header subtitle_bottom   vc_custom_1484035125282 fancy text-right">

    <h3 class="neutralize_links">BONE MARROW</h3>


        <p></p>
</div>
	<div class="wpb_text_column wpb_content_element ">
		<div class="wpb_wrapper">
			<p style="text-align: right;">A bone marrow aspiration is part of a bone marrow test that takes a sample of your solid bone tissue.This test looks for abnormalities in your blood cells and signs of any diseases.You can request anesthesia or a sedative before the aspiration, and manage any pain afterward with over-the-counter medications.</p>

		</div>
	</div>
<div class="plethora_button wpb_content_element   text-right ">
    <a href="{{route('bone-marrow')}}" class=" btn btn-secondary  " title="Bone  Marrow" target=" _blank">

        
        View Service
        

    </a>
</div><div class="vc_empty_space" style="height: 64px"><span class="vc_empty_space_inner"></span></div>

                </div>
            </div>
            <div style="background-image: url({{asset('maitridiagnosticlab/wp-content/uploads/2017/01/Our-Specialities-Bone-Marrrow.jpg')}}); height: auto; min-height: 521px;" class="wpb_column vc_column_container col-sm-6 same_height_col bg_vcenter">
                <div class="wpb_wrapper">

                </div>
            </div>
		</div>
	</div>
</section>
      
      <div id="new_comment">
      <div class="container">        <div class="new_comment">
                    </div>
      </div>      </div>

    
<!--    << END ========================= MAIN COLUMN ========================  -->

<!--    << END ========================= CONTENT AREA ========================  -->
</div>






@endsection
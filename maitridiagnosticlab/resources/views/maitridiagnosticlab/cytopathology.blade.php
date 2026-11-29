@extends('maitridiagnosticlab/layout')
@section('breadcrumbs','services=Services;services.cytopathology=Cytopathology')


@section('title','Cytopathology Laboratory Tests | Maitri Diagnostic Lab')
@section('meta_description','Cytopathology laboratory tests in Ambala for cell-based disease diagnosis. Expert pathologists at Maitri provide accurate cytological evaluations and reports.')
@section('og_image', asset('maitridiagnosticlab/wp-content/uploads/2015/10/Cytopathology.jpg'))



@section('main')



<div class="head_panel">
    <div style="background-image: url({{asset('maitridiagnosticlab/wp-content/uploads/2017/01/cytopathology.jpg')}}); height: 132px;" class="full_width_photo   ">


      <div class="hgroup">

        <div class="title diagonal-bgcolor-trans   ">
          <div class="container">
            <h1>CYTOPATHOLOGY</h1>
          </div>
        </div>

        <div class="subtitle body-bg_section   ">
          <div class="container">   
            <p>(FNAC, fluid cytology, cervical/PAP smears)</p>
          </div>
        </div>

      </div>


    </div>
</div>


<div class="brand-colors"> </div>


<div class="main foo" data-colorset="foo">
<!--    >> START ========================= CONTENT AREA ========================  -->
<section class="sidebar_on padding_top_half"><div class="container"><div class="row">
<!--   START >> ========================= MAIN COLUMN ========================  -->
<div class="col-sm-8 col-md-8 main_col ">
<section class="vc_row wpb_row vc_row-fluid">
    <div class="row">
            <div class="wpb_column vc_column_container col-sm-12 margin_bottom_grid">
                <div class="wpb_wrapper">

  <div class="wpb_text_column wpb_content_element ">
    <div class="wpb_wrapper">
      <ul>
<li>The speciality of cytopathology involves microscopic evaluation of small quantities of cells obtained though a minor procedure to give a diagnosis.</li>
<li>FNAC procedures are done by our pathologists themselves. The pathologists can also perform bed-side FNAC of debilitated hospitalized patients on request.</li>
<li>FNAC slides (when procedure performed by clinicians) are also accepted for evaluation.</li>
<li>All kinds of body fluids are accepted for microscopic evaluation.</li>
<li>Conventional cervical cytology (PAP) smears are accepted for evaluation.</li>
<li>Slides are also accepted for second opinion</li>
<li>The cytology reports are provided to the patients/clinicians on the same day (for samples submitted between 8AM and 5 PM).</li>
<li>When cancer is diagnosed, the report is communicated telephonically to the treating consultant immediately.</li>
</ul>

    </div>
  </div>

                </div>
            </div>
    </div>
</section>


      
      <div id="new_comment">
              <div class="new_comment">
                    </div>
            </div>

    </div>




@include('maitridiagnosticlab/sidebar')




</div></div></section>
<!--    << END ========================= CONTENT AREA ========================  -->
</div>









@endsection
@extends('maitridiagnosticlab/layout')
@section('breadcrumbs','services=Services;services.immunohistochemistry=Immunohistochemistry')


@section('title','Immunohistochemistry Laboratory Tests | Maitri Diagnostic Lab')
@section('meta_description','Immunohistochemistry laboratory tests in Ambala for tumor diagnosis and tissue analysis. Advanced IHC testing by expert pathologists at Maitri Diagnostic Lab.')
@section('og_image', asset('maitridiagnosticlab/wp-content/uploads/2015/10/IHC.jpg'))



@section('main')

<div class="head_panel">
    <div style="background-image: url({{asset('maitridiagnosticlab/wp-content/uploads/2015/10/Immunofluore-chemistery-revised.jpg')}}); height: 113px;" class="full_width_photo   ">


      <div class="hgroup">

        <div class="title diagonal-bgcolor-trans   ">
          <div class="container">
            <h1>Immunohistochemistry</h1>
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
<section class="sidebar_on padding_top_half"><div class="container"><div class="row">
<!--   START >> ========================= MAIN COLUMN ========================  -->
<div class="col-sm-8 col-md-8 main_col ">
<section class="vc_row wpb_row vc_row-fluid IMMUNOHISTOCHEMISTRY_page_content">
    <div class="row">
            <div class="wpb_column vc_column_container col-sm-12 margin_bottom_grid">
                <div class="wpb_wrapper">

  <div class="wpb_text_column wpb_content_element ">
    <div class="wpb_wrapper">
      <ul>
<li>Immunohistochemistry is now an indispensable tool in modern oncopathology practise for diagnosis and confirmation of exact cancer type before effective and targeted treatment can be instituted.</li>
<li>A comprehensive panel of immunohistochemical markers are available with us for cancer diagnosis.</li>
<li>We also offer hormone receptor status evaluation (estrogen, progesterone &amp; Her2neu receptors) in breast cancer patients (tissues/blocks accepted)</li>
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
<!--    << END ========================= MAIN COLUMN ========================  -->







@include('maitridiagnosticlab/sidebar')








</div>
</div>
</section>
<!--    << END ========================= CONTENT AREA ========================  -->
</div>


@endsection